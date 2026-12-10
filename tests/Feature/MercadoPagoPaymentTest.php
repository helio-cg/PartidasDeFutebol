<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\PaymentSetting;
use App\Services\MatchRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class MercadoPagoPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_creation_error_is_stored_for_the_admin(): void
    {
        $this->configureMercadoPago();
        $invoice = $this->makeInvoice('Jogador Erro Credencial', 25);

        Http::fake([
            'api.mercadopago.com/v1/payments' => Http::response([
                'message' => 'Unauthorized use of live credentials',
                'error' => 'unauthorized',
                'status' => 401,
                'cause' => [
                    ['code' => 7, 'description' => 'Unauthorized use of live credentials'],
                ],
            ], 401),
        ]);

        $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]))
            ->assertStatus(422);

        $setting = PaymentSetting::current();

        $this->assertStringContainsString('Unauthorized use of live credentials', $setting->last_error);
        $this->assertNotNull($setting->last_error_at);
    }

    public function test_public_pix_endpoint_falls_back_to_manual_pix(): void
    {
        config([
            'pix.key' => 'pix@partidas.test',
            'pix.merchant_name' => 'Partidas de Futebol',
            'pix.merchant_city' => 'Sao Paulo',
        ]);

        PaymentSetting::current()->forceFill(['access_token' => null, 'is_active' => false])->save();

        $invoice = $this->makeInvoice('Jogador Manual', 30);

        $response = $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]));

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'provider' => 'manual',
                'status' => 'pending',
            ]);

        $this->assertNotEmpty($response->json('copy_paste'));

        $invoice->refresh();
        $this->assertSame('manual', $invoice->payment_provider);
        $this->assertSame($response->json('copy_paste'), $invoice->pix_copy_paste);
    }

    public function test_public_pix_endpoint_rejects_withdrawn_player(): void
    {
        config(['pix.key' => 'pix@partidas.test']);

        $invoice = $this->makeInvoice('Jogador Desistente', 25);
        $invoice->registration->update(['status' => RegistrationStatus::Withdrawn]);

        $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]))
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
                'message' => 'O jogador foi marcado como desistente. Fale com a organização.',
            ]);
    }

    public function test_public_pix_endpoint_creates_mercado_pago_payment(): void
    {
        Http::fake([
            'api.mercadopago.com/v1/payments' => Http::response([
                'id' => 123456789,
                'status' => 'pending',
                'date_of_expiration' => now()->addHour()->toIso8601String(),
                'point_of_interaction' => [
                    'transaction_data' => [
                        'qr_code' => '00020101021243650016com.mercadopago...6304ABCD',
                        'qr_code_base64' => 'ZmFrZS1xci1jb2Rl',
                    ],
                ],
            ], 201),
        ]);

        URL::forceScheme('https');
        URL::forceRootUrl('https://partidas.test');

        $this->configureMercadoPago();
        $invoice = $this->makeInvoice('Jogador Mercado Pago', 40, Team::Away);

        $response = $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]));

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'provider' => 'mercadopago',
                'status' => 'pending',
            ]);

        $this->assertStringStartsWith('data:image/jpeg;base64,', $response->json('qr_code_data_uri'));

        $invoice->refresh();
        $this->assertSame('mercadopago', $invoice->payment_provider);
        $this->assertSame('123456789', $invoice->payment_id);
        $this->assertSame('pending', $invoice->payment_status);
        $this->assertNotNull($invoice->payment_expires_at);

        Http::assertSent(function ($request) use ($invoice) {
            $data = $request->data();

            return $request->url() === 'https://api.mercadopago.com/v1/payments'
                && ($data['external_reference'] ?? null) === 'invoice:'.$invoice->id
                && ($data['payment_method_id'] ?? null) === 'pix'
                && ($data['notification_url'] ?? null) === route('webhooks.mercadopago')
                && (float) ($data['transaction_amount'] ?? 0) === 40.0
                && ($data['payer']['email'] ?? null) === 'conta@example.com';
        });
    }

    public function test_mercado_pago_payment_resolves_and_stores_the_account_email(): void
    {
        Http::fake([
            'api.mercadopago.com/users/me' => Http::response(['email' => 'conta@example.com'], 200),
            'api.mercadopago.com/v1/payments' => Http::response([
                'id' => 333444555,
                'status' => 'pending',
                'point_of_interaction' => [
                    'transaction_data' => [
                        'qr_code' => '00020101021243650016com.mercadopago...6304ABCD',
                        'qr_code_base64' => 'ZmFrZS1xci1jb2Rl',
                    ],
                ],
            ], 201),
        ]);

        $this->configureMercadoPago(accountEmail: null);
        $invoice = $this->makeInvoice('Jogador Sem Email', 40);

        $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]))
            ->assertOk()
            ->assertJson(['ok' => true, 'provider' => 'mercadopago']);

        $this->assertSame('conta@example.com', PaymentSetting::current()->account_email);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/users/me'));
    }

    public function test_public_pix_endpoint_rechecks_payment_status_at_mercado_pago(): void
    {
        $this->configureMercadoPago();
        $invoice = $this->makeInvoice('Jogador Verificação', 25);

        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => '777888',
            'payment_status' => 'pending',
        ])->save();

        Http::fake([
            'api.mercadopago.com/v1/payments/777888' => Http::response([
                'id' => 777888,
                'status' => 'approved',
                'transaction_amount' => 25.0,
                'external_reference' => 'invoice:'.$invoice->id,
            ], 200),
        ]);

        $this->postJson(route('public.invoices.pix', [$invoice->match->public_id, $invoice->id]))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'provider' => 'mercadopago',
                'status' => 'paid',
            ]);

        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
        $this->assertNotNull($invoice->fresh()->paid_at);
    }

    public function test_approved_webhook_marks_invoice_as_paid(): void
    {
        $this->configureMercadoPago();
        $invoice = $this->makeInvoice('Jogador Webhook', 25);

        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => '987654',
            'payment_status' => 'pending',
        ])->save();

        Http::fake([
            'api.mercadopago.com/v1/payments/987654' => Http::response([
                'id' => 987654,
                'status' => 'approved',
                'transaction_amount' => 25.0,
                'external_reference' => 'invoice:'.$invoice->id,
            ], 200),
        ]);

        $this->post(route('webhooks.mercadopago'), [
            'type' => 'payment',
            'data' => ['id' => '987654'],
        ])->assertOk();

        $invoice->refresh();

        $this->assertSame(InvoiceStatus::Paid, $invoice->status);
        $this->assertSame('approved', $invoice->payment_status);
        $this->assertNotNull($invoice->paid_at);
    }

    public function test_webhook_with_valid_signature_marks_invoice_as_paid(): void
    {
        $this->configureMercadoPago();
        PaymentSetting::current()->forceFill(['webhook_secret' => 'webhook-secret'])->save();

        $invoice = $this->makeInvoice('Jogador Assinatura', 15);
        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => '555444',
            'payment_status' => 'pending',
        ])->save();

        Http::fake([
            'api.mercadopago.com/v1/payments/555444' => Http::response([
                'id' => 555444,
                'status' => 'approved',
                'transaction_amount' => 15.0,
                'external_reference' => 'invoice:'.$invoice->id,
            ], 200),
        ]);

        $timestamp = '1700000000';
        $requestId = 'request-123';
        $dataId = '555444';
        $signature = hash_hmac('sha256', "id:{$dataId};request-id:{$requestId};ts:{$timestamp};", 'webhook-secret');

        $this->withHeaders([
            'x-signature' => "ts={$timestamp},v1={$signature}",
            'x-request-id' => $requestId,
        ])->post(route('webhooks.mercadopago'), [
            'type' => 'payment',
            'data' => ['id' => $dataId],
        ])->assertOk();

        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
    }

    public function test_webhook_with_invalid_signature_is_rejected(): void
    {
        $this->configureMercadoPago();
        PaymentSetting::current()->forceFill(['webhook_secret' => 'webhook-secret'])->save();

        $invoice = $this->makeInvoice('Jogador Assinatura Inválida', 20);

        $this->withHeaders([
            'x-signature' => 'ts=1700000000,v1=invalida',
            'x-request-id' => 'request-123',
        ])->post(route('webhooks.mercadopago'), [
            'type' => 'payment',
            'data' => ['id' => '123'],
        ])->assertStatus(401);

        $this->assertSame(InvoiceStatus::Pending, $invoice->fresh()->status);
    }

    public function test_webhook_with_amount_mismatch_does_not_mark_as_paid(): void
    {
        $this->configureMercadoPago();
        $invoice = $this->makeInvoice('Jogador Valor Errado', 25);

        $invoice->forceFill([
            'payment_provider' => 'mercadopago',
            'payment_id' => '111222',
            'payment_status' => 'pending',
        ])->save();

        Http::fake([
            'api.mercadopago.com/v1/payments/111222' => Http::response([
                'id' => 111222,
                'status' => 'approved',
                'transaction_amount' => 99.0,
                'external_reference' => 'invoice:'.$invoice->id,
            ], 200),
        ]);

        $this->post(route('webhooks.mercadopago'), [
            'type' => 'payment',
            'data' => ['id' => '111222'],
        ])->assertOk();

        $this->assertSame(InvoiceStatus::Pending, $invoice->fresh()->status);
        $this->assertNull($invoice->fresh()->paid_at);
    }

    private function configureMercadoPago(?string $accountEmail = 'conta@example.com'): void
    {
        PaymentSetting::current()->forceFill([
            'access_token' => 'TEST-access-token',
            'public_key' => 'TEST-public-key',
            'webhook_secret' => null,
            'account_email' => $accountEmail,
            'is_active' => true,
        ])->save();
    }

    private function makeInvoice(string $name, int $fee, Team $team = Team::Home): Invoice
    {
        $match = FootballMatch::factory()->create(['registration_fee' => $fee]);

        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => $name,
            'team' => $team,
        ]);

        return Invoice::where('registration_id', $registration->id)->firstOrFail();
    }
}
