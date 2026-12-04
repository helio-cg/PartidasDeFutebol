<?php

namespace App\Console\Commands;

use App\Models\PaymentSetting;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class DiagnoseMercadoPagoCommand extends Command
{
    protected $signature = 'mercadopago:diagnose';

    protected $description = 'Verifica as credenciais e o acesso à API de pagamentos do Mercado Pago';

    public function handle(): int
    {
        $setting = PaymentSetting::current();

        $this->info('Diagnóstico do Mercado Pago');
        $this->line('Ambiente do app: '.app()->environment());
        $this->line('Credencial: '.($setting->environment() ?? 'não configurada'));
        $this->line('Conta: '.($setting->account_email ?? 'não identificada'));
        $this->line('Token: '.($setting->maskedAccessToken() ?? 'não configurado'));
        $this->line('Ativo: '.($setting->is_active ? 'sim' : 'não'));

        if (! $setting->hasAccessToken()) {
            $this->error('Nenhum Access Token cadastrado.');

            return self::FAILURE;
        }

        try {
            $account = Http::withToken((string) $setting->access_token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/users/me');

            $payments = Http::withToken((string) $setting->access_token)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.mercadopago.com/v1/payments/search', ['limit' => 1]);
        } catch (ConnectionException) {
            $this->error('Não foi possível conectar ao Mercado Pago.');

            return self::FAILURE;
        }

        $this->line('GET /users/me: HTTP '.$account->status());

        if ($account->failed()) {
            $this->error($account->json('message') ?? $account->body());
        } else {
            $this->line('Conta autenticada: '.($account->json('email') ?? $account->json('nickname') ?? 'sem e-mail'));
        }

        $this->line('GET /v1/payments/search: HTTP '.$payments->status());

        if ($payments->failed()) {
            $this->error($payments->json('message') ?? $payments->body());
        } else {
            $this->line('Leitura da API de pagamentos: OK');
        }

        if ($setting->last_error) {
            $this->newLine();
            $this->warn('Último erro ao criar PIX:');
            $this->line($setting->last_error);
            $this->line('Em: '.($setting->last_error_at?->translatedFormat('d/m/Y \à\s H:i') ?? 'data desconhecida'));
        }

        if ($account->failed() || $payments->failed()) {
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Credenciais com acesso à conta e à leitura de pagamentos.');
        $this->line('A criação do PIX ainda pode ser recusada pelo Mercado Pago (por exemplo, credencial live de teste/conta não habilitada).');
        $this->line('Se ocorrer, o erro exato fica salvo no campo "Último erro" da página Pagamento.');

        return self::SUCCESS;
    }
}
