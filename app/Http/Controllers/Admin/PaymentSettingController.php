<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PaymentSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.payments.edit', [
            'setting' => PaymentSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'access_token' => ['nullable', 'string', 'max:512'],
            'public_key' => ['nullable', 'string', 'max:512'],
            'webhook_secret' => ['nullable', 'string', 'max:512'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $setting = PaymentSetting::current();

        if (filled($data['access_token'] ?? null)) {
            $setting->access_token = trim($data['access_token']);
            $setting->last_verified_at = null;
        }

        if (filled($data['public_key'] ?? null)) {
            $setting->public_key = trim($data['public_key']);
        }

        if (filled($data['webhook_secret'] ?? null)) {
            $setting->webhook_secret = trim($data['webhook_secret']);
        }

        $setting->is_active = $request->boolean('is_active');
        $setting->save();

        return back()->with('status', 'Configurações de pagamento salvas.');
    }

    public function test(Request $request): RedirectResponse
    {
        $request->validate([
            'access_token' => ['nullable', 'string', 'max:512'],
            'public_key' => ['nullable', 'string', 'max:512'],
            'webhook_secret' => ['nullable', 'string', 'max:512'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $setting = PaymentSetting::current();
        $tokenInput = trim((string) $request->input('access_token'));
        $publicKeyInput = trim((string) $request->input('public_key'));
        $token = $tokenInput ?: $setting->access_token;
        $publicKey = $publicKeyInput ?: $setting->public_key;

        if (filled($token) && filled($publicKey) && $token === $publicKey) {
            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => 'O Access Token e a Public Key estão iguais. Use o Access Token no campo Access Token.',
            ]);
        }

        if (blank($token)) {
            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => 'Informe o Access Token do Mercado Pago para testar.',
            ]);
        }

        try {
            $accountResponse = Http::withToken((string) $token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/users/me');

            $paymentsResponse = Http::withToken((string) $token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/v1/payments/search', ['limit' => 1]);
        } catch (ConnectionException) {
            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => 'Não foi possível conectar ao Mercado Pago. Verifique sua internet e tente novamente.',
            ]);
        }

        if ($accountResponse->failed()) {
            $message = match ($accountResponse->status()) {
                401 => 'Access Token inválido ou expirado. Confira e tente novamente.',
                403 => 'A credencial foi reconhecida, mas não tem permissão para acessar a conta.',
                default => 'O Mercado Pago recusou a conta (HTTP '.$accountResponse->status().').',
            };

            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => $message,
            ]);
        }

        if ($paymentsResponse->failed()) {
            $detail = $paymentsResponse->json('message')
                ?? $paymentsResponse->json('cause.0.description')
                ?? 'HTTP '.$paymentsResponse->status();

            $message = match ($paymentsResponse->status()) {
                401 => 'A credencial acessa a conta, mas não foi autorizada a usar a API de pagamentos: '.$detail
                    .' Verifique se o Access Token é o de produção da aplicação correta e se as credenciais de produção estão ativadas no Mercado Pago.',
                403 => 'A credencial acessa a conta, mas não tem permissão para a API de pagamentos: '.$detail,
                default => 'A API de pagamentos do Mercado Pago retornou HTTP '.$paymentsResponse->status().': '.$detail,
            };

            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => $message,
            ]);
        }

        $accountEmail = $accountResponse->json('email');
        $account = $accountEmail
            ?? $accountResponse->json('nickname')
            ?? $accountResponse->json('first_name')
            ?? 'conta Mercado Pago';

        $attributes = [
            'is_active' => $request->boolean('is_active'),
            'last_verified_at' => now(),
            'last_error' => null,
            'last_error_at' => null,
        ];

        if (filled($tokenInput)) {
            $attributes['access_token'] = $tokenInput;
        }

        if (filled($publicKeyInput)) {
            $attributes['public_key'] = $publicKeyInput;
        }

        $webhookSecret = trim((string) $request->input('webhook_secret'));
        if (filled($webhookSecret)) {
            $attributes['webhook_secret'] = $webhookSecret;
        }

        if (filled($accountEmail) && filter_var($accountEmail, FILTER_VALIDATE_EMAIL)) {
            $attributes['account_email'] = $accountEmail;
        }

        $setting->forceFill($attributes)->save();

        return back()->withInput()->with('payment_test', [
            'ok' => true,
            'message' => 'Credenciais válidas, com acesso à API de pagamentos, e salvas. Conta conectada: '.$account.'.',
        ]);
    }
}
