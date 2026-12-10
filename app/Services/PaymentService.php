<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Exceptions\PaymentException;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\PaymentSetting;
use App\Support\PixPayload;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PaymentService
{
    public function setting(): PaymentSetting
    {
        return PaymentSetting::current();
    }

    public function mercadoPagoActive(): bool
    {
        $setting = $this->setting();

        return $setting->is_active && $setting->hasAccessToken();
    }

    public function manualPixActive(): bool
    {
        return filled(config('pix.key'));
    }

    public function available(): bool
    {
        return $this->mercadoPagoActive() || $this->manualPixActive();
    }

    /**
     * Return the data the public page needs to show a PIX payment.
     *
     * @return array<string, mixed>
     *
     * @throws PaymentException
     */
    public function dataFor(Invoice $invoice, FootballMatch $match): array
    {
        $invoice->loadMissing(['player', 'registration']);

        if ($invoice->status === InvoiceStatus::Paid) {
            return [
                'status' => 'paid',
                'provider' => $invoice->payment_provider,
                'player' => $invoice->player->name,
                'amount' => $this->formattedAmount($invoice),
            ];
        }

        if ($invoice->registration?->status === RegistrationStatus::Withdrawn) {
            throw new PaymentException('O jogador foi marcado como desistente. Fale com a organização.');
        }

        if ($invoice->status !== InvoiceStatus::Pending) {
            throw new PaymentException('Esta invoice não está disponível para pagamento.');
        }

        if ($invoice->payment_provider === 'mercadopago' && filled($invoice->payment_id)) {
            $this->refreshMercadoPagoInvoice($invoice);

            if ($invoice->status === InvoiceStatus::Paid) {
                return [
                    'status' => 'paid',
                    'provider' => 'mercadopago',
                    'player' => $invoice->player->name,
                    'amount' => $this->formattedAmount($invoice),
                ];
            }
        }

        if ($invoice->payment_provider === 'manual' && filled($invoice->pix_copy_paste)) {
            return $this->manualData($invoice, persist: false);
        }

        if ($invoice->payment_provider === 'mercadopago' && filled($invoice->pix_copy_paste) && ! $this->paymentExpired($invoice)) {
            return $this->mercadoPagoData($invoice);
        }

        if ($this->mercadoPagoActive()) {
            try {
                return $this->createMercadoPagoPayment($invoice, $match);
            } catch (PaymentException $exception) {
                Log::warning('Mercado Pago PIX creation failed; trying manual PIX.', [
                    'invoice_id' => $invoice->id,
                    'error' => $exception->getMessage(),
                ]);

                if ($this->manualPixActive()) {
                    return $this->manualData(
                        $invoice,
                        persist: true,
                        notice: 'O PIX automático está indisponível agora. Use o código abaixo; a confirmação será manual.',
                    );
                }

                throw $exception;
            }
        }

        if ($this->manualPixActive()) {
            return $this->manualData($invoice, persist: true);
        }

        throw new PaymentException('Nenhum meio de pagamento está configurado. Fale com a organização.');
    }

    /**
     * @return array<string, mixed>
     *
     * @throws PaymentException
     */
    private function createMercadoPagoPayment(Invoice $invoice, FootballMatch $match): array
    {
        $setting = $this->setting();

        if (! $this->mercadoPagoActive()) {
            throw new PaymentException('O Mercado Pago não está ativo.');
        }

        $notificationUrl = route('webhooks.mercadopago');

        $payload = [
            'transaction_amount' => round((float) $invoice->amount, 2),
            'description' => Str::limit(
                'Inscrição '.$match->home_team.' x '.$match->away_team.' - '.$invoice->player->name,
                200,
            ),
            'payment_method_id' => 'pix',
            'external_reference' => 'invoice:'.$invoice->id,
            'payer' => [
                'email' => $this->payerEmail($invoice),
            ],
        ];

        if (str_starts_with($notificationUrl, 'https://')) {
            $payload['notification_url'] = $notificationUrl;
        }

        try {
            $response = Http::withToken((string) $setting->access_token)
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->withHeaders(['X-Idempotency-Key' => 'invoice-'.$invoice->id.'-'.now()->timestamp])
                ->post('https://api.mercadopago.com/v1/payments', $payload);
        } catch (ConnectionException) {
            $this->recordPaymentError($setting, 'Não foi possível conectar ao Mercado Pago (timeout ou conexão).');

            throw new PaymentException('Não foi possível conectar ao Mercado Pago agora.');
        }

        if ($response->failed()) {
            $errorDetail = $response->json('message')
                ?? $response->json('cause.0.description')
                ?? Str::limit($response->body(), 500);

            Log::warning('Mercado Pago payment creation failed.', [
                'invoice_id' => $invoice->id,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            $this->recordPaymentError($setting, 'HTTP '.$response->status().': '.$errorDetail);

            throw new PaymentException(
                $response->status() === 401 || $response->status() === 403
                    ? 'O Mercado Pago recusou as credenciais. Confira o Access Token na área administrativa.'
                    : 'O Mercado Pago não conseguiu gerar o PIX agora. Tente novamente.',
            );
        }

        $setting->forceFill(['last_error' => null, 'last_error_at' => null])->save();

        $data = $response->json();
        $paymentId = $data['id'] ?? null;
        $status = (string) ($data['status'] ?? 'pending');
        $transactionData = $data['point_of_interaction']['transaction_data'] ?? [];
        $copyPaste = $transactionData['qr_code'] ?? null;
        $qrCode = $transactionData['qr_code_base64'] ?? null;

        if (blank($paymentId)) {
            throw new PaymentException('O Mercado Pago não retornou o identificador do pagamento.');
        }

        $expiresAt = filled($data['date_of_expiration'] ?? null)
            ? Carbon::parse($data['date_of_expiration'])
            : null;

        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => (string) $paymentId,
            'payment_status' => $status,
            'pix_copy_paste' => $copyPaste,
            'pix_qr_code_base64' => $qrCode,
            'payment_expires_at' => $expiresAt,
        ]);

        if ($status === 'approved') {
            $invoice->status = InvoiceStatus::Paid;
            $invoice->paid_at = now();
        }

        $invoice->save();

        if ($invoice->status === InvoiceStatus::Paid) {
            return [
                'status' => 'paid',
                'provider' => 'mercadopago',
                'player' => $invoice->player->name,
                'amount' => $this->formattedAmount($invoice),
            ];
        }

        if (blank($copyPaste)) {
            throw new PaymentException('O Mercado Pago não retornou o código PIX. Tente novamente.');
        }

        return $this->mercadoPagoData($invoice);
    }

    /**
     * @return array<string, mixed>
     */
    private function manualData(Invoice $invoice, bool $persist, ?string $notice = null): array
    {
        $code = $invoice->pix_copy_paste;

        if (blank($code)) {
            $code = PixPayload::build(
                key: (string) config('pix.key'),
                merchantName: (string) config('pix.merchant_name'),
                merchantCity: (string) config('pix.merchant_city'),
                amount: $invoice->amount,
                txid: 'INV'.$invoice->id,
            );
        }

        if ($persist) {
            $invoice->forceFill([
                'payment_provider' => 'manual',
                'payment_id' => null,
                'payment_status' => 'pending',
                'pix_copy_paste' => $code,
                'pix_qr_code_base64' => null,
                'payment_expires_at' => null,
            ])->save();
        }

        return [
            'status' => 'pending',
            'provider' => 'manual',
            'player' => $invoice->player->name,
            'amount' => $this->formattedAmount($invoice),
            'copy_paste' => $code,
            'qr_code_data_uri' => null,
            'expires_at' => null,
            'notice' => $notice ?? 'Pagamento via PIX com confirmação manual pela organização.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mercadoPagoData(Invoice $invoice): array
    {
        return [
            'status' => $invoice->payment_status === 'approved' ? 'paid' : 'pending',
            'provider' => 'mercadopago',
            'player' => $invoice->player->name,
            'amount' => $this->formattedAmount($invoice),
            'copy_paste' => $invoice->pix_copy_paste,
            'qr_code_data_uri' => filled($invoice->pix_qr_code_base64)
                ? 'data:image/jpeg;base64,'.$invoice->pix_qr_code_base64
                : null,
            'expires_at' => $invoice->payment_expires_at?->toIso8601String(),
            'expires_at_label' => $invoice->payment_expires_at?->translatedFormat('d/m/Y \à\s H:i'),
            'notice' => 'Pagamento confirmado automaticamente pelo Mercado Pago.',
        ];
    }

    /**
     * Fetch a Mercado Pago payment and mark the matching invoice as paid.
     */
    public function confirmPaymentById(string $paymentId): ?Invoice
    {
        $setting = $this->setting();

        if (! $setting->hasAccessToken()) {
            throw new PaymentException('Access Token do Mercado Pago não configurado.');
        }

        $response = Http::withToken((string) $setting->access_token)
            ->acceptJson()
            ->timeout(20)
            ->get('https://api.mercadopago.com/v1/payments/'.$paymentId);

        if ($response->failed()) {
            Log::warning('Mercado Pago payment lookup failed.', [
                'payment_id' => $paymentId,
                'status' => $response->status(),
            ]);

            return null;
        }

        $payment = $response->json();
        $reference = $payment['external_reference'] ?? null;
        $invoice = null;

        if (is_string($reference) && preg_match('/^invoice:(\d+)$/', $reference, $matches)) {
            $invoice = Invoice::find((int) $matches[1]);
        }

        $invoice ??= Invoice::where('payment_id', (string) ($payment['id'] ?? $paymentId))->first();

        if (! $invoice) {
            Log::warning('Mercado Pago payment has no matching invoice.', [
                'payment_id' => $paymentId,
                'external_reference' => $reference,
            ]);

            return null;
        }

        $paidAmount = (float) ($payment['transaction_amount'] ?? 0);

        if (abs($paidAmount - (float) $invoice->amount) > 0.01) {
            Log::warning('Mercado Pago payment amount mismatch.', [
                'invoice_id' => $invoice->id,
                'paid_amount' => $paidAmount,
                'invoice_amount' => (float) $invoice->amount,
            ]);

            return null;
        }

        $status = (string) ($payment['status'] ?? 'pending');

        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => (string) ($payment['id'] ?? $paymentId),
            'payment_status' => $status,
        ]);

        if ($status === 'approved') {
            $invoice->status = InvoiceStatus::Paid;
            $invoice->paid_at = now();
        }

        $invoice->save();

        return $invoice;
    }

    private function refreshMercadoPagoInvoice(Invoice $invoice): void
    {
        try {
            $this->confirmPaymentById((string) $invoice->payment_id);
            $invoice->refresh();
        } catch (Throwable) {
            // Keep the stored payment data when the Mercado Pago API is unavailable.
        }
    }

    public function verifyWebhookSignature(Request $request, ?string $secret): bool
    {
        if (blank($secret)) {
            return true;
        }

        $signature = $request->header('x-signature');
        $requestId = $request->header('x-request-id');
        $dataId = $request->input('data.id') ?? $request->query('data.id');

        if (blank($signature) || blank($requestId) || blank($dataId)) {
            return false;
        }

        $parts = [];

        foreach (explode(',', $signature) as $part) {
            if (str_contains($part, '=')) {
                [$key, $value] = explode('=', $part, 2);
                $parts[trim($key)] = trim($value);
            }
        }

        $timestamp = $parts['ts'] ?? null;
        $hash = $parts['v1'] ?? null;

        if (blank($timestamp) || blank($hash)) {
            return false;
        }

        $manifest = 'id:'.$dataId.';request-id:'.$requestId.';ts:'.$timestamp.';';
        $expected = hash_hmac('sha256', $manifest, $secret);

        return hash_equals($expected, $hash);
    }

    private function recordPaymentError(PaymentSetting $setting, string $message): void
    {
        $setting->forceFill([
            'last_error' => Str::limit($message, 1000),
            'last_error_at' => now(),
        ])->save();
    }

    private function payerEmail(Invoice $invoice): string
    {
        $email = $invoice->player->email;

        if (filled($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }

        $setting = $this->setting();

        foreach ([$setting->account_email, config('pix.payer_email')] as $candidate) {
            if (filled($candidate) && filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
                return (string) $candidate;
            }
        }

        $accountEmail = $this->resolveAccountEmail($setting);

        if ($accountEmail) {
            return $accountEmail;
        }

        throw new PaymentException(
            'Nenhum e-mail válido para o pagador. Peça o e-mail ao jogador ou teste as credenciais do Mercado Pago.',
        );
    }

    private function resolveAccountEmail(PaymentSetting $setting): ?string
    {
        if (! $setting->hasAccessToken()) {
            return null;
        }

        try {
            $response = Http::withToken((string) $setting->access_token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/users/me');
        } catch (ConnectionException) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $email = $response->json('email');

        if (blank($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $setting->forceFill(['account_email' => $email])->save();

        return $email;
    }

    private function formattedAmount(Invoice $invoice): string
    {
        return 'R$ '.number_format((float) $invoice->amount, 2, ',', '.');
    }

    private function paymentExpired(Invoice $invoice): bool
    {
        return $invoice->payment_expires_at?->isPast() ?? false;
    }
}
