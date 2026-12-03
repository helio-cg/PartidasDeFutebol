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
        ]);

        $setting = PaymentSetting::current();
        $token = trim((string) $request->input('access_token')) ?: $setting->access_token;
        $publicKey = trim((string) $request->input('public_key')) ?: $setting->public_key;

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
            $response = Http::withToken((string) $token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/users/me');
        } catch (ConnectionException) {
            return back()->withInput()->with('payment_test', [
                'ok' => false,
                'message' => 'Não foi possível conectar ao Mercado Pago. Verifique sua internet e tente novamente.',
            ]);
        }

        if ($response->successful()) {
            $accountEmail = $response->json('email');
            $account = $accountEmail
                ?? $response->json('nickname')
                ?? $response->json('first_name')
                ?? 'conta Mercado Pago';

            if ($token === $setting->access_token) {
                $attributes = ['last_verified_at' => now()];

                if (filled($accountEmail) && filter_var($accountEmail, FILTER_VALIDATE_EMAIL)) {
                    $attributes['account_email'] = $accountEmail;
                }

                $setting->forceFill($attributes)->save();
            }

            return back()->withInput()->with('payment_test', [
                'ok' => true,
                'message' => 'Credenciais válidas. Conta conectada: '.$account.'.',
            ]);
        }

        $message = match ($response->status()) {
            401 => 'Access Token inválido ou expirado. Confira e tente novamente.',
            403 => 'A credencial foi reconhecida, mas não tem permissão. Verifique se você colou o Access Token (e não a Public Key) e se a aplicação tem acesso à API de pagamentos.',
            default => 'O Mercado Pago recusou as credenciais (HTTP '.$response->status().').',
        };

        return back()->withInput()->with('payment_test', [
            'ok' => false,
            'message' => $message,
        ]);
    }
}
