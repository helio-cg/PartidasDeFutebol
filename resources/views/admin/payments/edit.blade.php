@extends('layouts.admin')

@section('title', 'Pagamento')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-600">Configurações</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Pagamento</h1>
            <p class="mt-1 text-sm text-slate-500">Conecte o Mercado Pago para receber as inscrições.</p>
        </div>
    </div>

    @if (session('payment_test'))
        @php($test = session('payment_test'))
        <div class="mt-6 flex items-start gap-3 rounded-2xl border px-4 py-3 shadow-sm {{ $test['ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800' }}">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full {{ $test['ok'] ? 'bg-emerald-600' : 'bg-rose-600' }} text-white">
                @if ($test['ok'])
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.5"/></svg>
                @endif
            </span>
            <div>
                <p class="text-sm font-semibold">{{ $test['ok'] ? 'Credenciais válidas' : 'Não foi possível validar' }}</p>
                <p class="mt-0.5 text-xs">{{ $test['message'] }}</p>
            </div>
        </div>
    @endif

    @if ($setting->last_error)
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm sm:p-5">
            <div class="flex items-start gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.5"/><circle cx="12" cy="12" r="9"/></svg>
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-rose-900">Último erro do Mercado Pago</h2>
                    <p class="mt-1 break-words text-xs text-rose-800">{{ $setting->last_error }}</p>
                    @if ($setting->last_error_at)
                        <p class="mt-1 text-[11px] text-rose-500">{{ $setting->last_error_at->translatedFormat('d/m/Y \à\s H:i') }}</p>
                    @endif
                    @if (str_contains(strtolower($setting->last_error), 'live credentials'))
                        <p class="mt-2 rounded-lg bg-white/60 px-3 py-2 text-xs text-rose-700">
                            Isso normalmente indica credencial de teste/produção incompatível ou credenciais de produção não ativadas.
                            Confira em <strong>Mercado Pago → Suas integrações → Credenciais de produção</strong> e use o Access Token de produção da aplicação correta.
                            Para testes locais, use credenciais de teste e um usuário de teste.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('admin.payments.update') }}" class="rounded-2xl bg-white p-6 shadow-sm sm:p-7">
                @csrf

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-brand-600 text-sm font-bold text-white">MP</span>
                        <div>
                            <h2 class="font-semibold text-slate-900">Mercado Pago</h2>
                            <p class="text-xs text-slate-500">Use as credenciais da sua conta para validar a integração.</p>
                        </div>
                    </div>

                    @php($environment = $setting->environment())
                    @if ($environment)
                        <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $environment === 'Produção' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }}">
                            Credenciais de {{ strtolower($environment) }}
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200">
                            Não configurado
                        </span>
                    @endif
                </div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="access_token" class="block text-sm font-medium text-slate-700">Access Token</label>
                        <div class="mt-1.5 flex gap-2">
                            <input type="password" name="access_token" id="access_token" value="{{ old('access_token') }}"
                                   autocomplete="off" spellcheck="false"
                                   placeholder="{{ $setting->hasAccessToken() ? 'Token salvo — preencha para substituir' : 'Cole o Access Token' }}"
                                   class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 transition placeholder:font-sans placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('access_token') border-rose-400 @enderror">
                            <button type="button" id="toggle-token" class="shrink-0 rounded-xl border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                Mostrar
                            </button>
                        </div>
                        @error('access_token')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        @if ($setting->hasAccessToken())
                            <p class="mt-1.5 text-xs text-slate-500">Token atual: <span class="font-mono">{{ $setting->maskedAccessToken() }}</span>. Deixe em branco para manter.</p>
                        @else
                            <p class="mt-1.5 text-xs text-slate-400">Começa com <span class="font-mono">TEST-</span> (testes) ou <span class="font-mono">APP_USR-</span> (produção).</p>
                        @endif
                    </div>

                    <div>
                        <label for="public_key" class="block text-sm font-medium text-slate-700">Public Key</label>
                        <input type="text" name="public_key" id="public_key" value="{{ old('public_key', $setting->public_key) }}"
                               autocomplete="off" spellcheck="false"
                               placeholder="Cole a Public Key"
                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 transition placeholder:font-sans placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('public_key') border-rose-400 @enderror">
                        @error('public_key')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-400">Usada no checkout. É uma chave pública e pode ficar visível.</p>
                    </div>

                    <div>
                        <label for="webhook_secret" class="block text-sm font-medium text-slate-700">Webhook Secret <span class="font-normal text-slate-400">(opcional)</span></label>
                        <input type="password" name="webhook_secret" id="webhook_secret" value="{{ old('webhook_secret') }}"
                               autocomplete="off" spellcheck="false"
                               placeholder="{{ $setting->webhook_secret ? 'Segredo salvo — preencha para substituir' : 'Cole o segredo do webhook' }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 transition placeholder:font-sans placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('webhook_secret') border-rose-400 @enderror">
                        @error('webhook_secret')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-400">Se preencher, validamos a assinatura das notificações do Mercado Pago.</p>
                    </div>

                    <label class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $setting->is_active)) class="mt-0.5 size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span>
                            <span class="block text-sm font-medium text-slate-800">Mercado Pago ativo</span>
                            <span class="block text-xs text-slate-500">Quando desativado, as novas inscrições continuam usando o PIX manual.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:bg-brand-700">
                        Salvar configurações
                    </button>
                    <button type="submit" formaction="{{ route('admin.payments.test') }}" class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-4 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-100">
                        <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3 4 14h7l-1 7 9-11h-7l1-7Z"/></svg>
                        Testar e salvar
                    </button>
                    <p class="text-xs text-slate-400">O teste valida a conta, o acesso à API de pagamentos e salva as credenciais se estiver tudo certo.</p>
                </div>
            </form>
        </div>

        <aside class="space-y-4">
            <section class="rounded-2xl bg-white p-5 shadow-sm">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Status</h2>
                <div class="mt-2 flex items-center gap-2">
                    <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $setting->isConfigured() ? 'bg-brand-50 text-brand-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $setting->isConfigured() ? 'Configurado' : 'Não configurado' }}
                    </span>
                    @if ($setting->isConfigured())
                        <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $setting->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $setting->is_active ? 'Ativo' : 'Desativado' }}
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">
                            Aguardando credenciais
                        </span>
                    @endif
                </div>

                @if (app()->isProduction() && $setting->environment() === 'Teste')
                    <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                        Atenção: você está em produção usando credenciais de teste.
                    </p>
                @endif

                <dl class="mt-4 space-y-3 text-xs">
                    <div>
                        <dt class="font-medium text-slate-500">Ambiente</dt>
                        <dd class="mt-0.5 text-slate-800">{{ $setting->environment() ?? 'Não configurado' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">E-mail da conta</dt>
                        <dd class="mt-0.5 break-all text-slate-800">{{ $setting->account_email ?? 'Não identificado' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Última validação</dt>
                        <dd class="mt-0.5 text-slate-800">
                            {{ $setting->last_verified_at?->translatedFormat('d/m/Y \à\s H:i') ?? 'Ainda não validado' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Webhook</h2>
                <p class="mt-1 text-xs text-slate-500">URL que o Mercado Pago usa para avisar sobre pagamentos.</p>
                <div class="mt-2 flex gap-2">
                    <input id="webhook-url" type="text" readonly value="{{ route('webhooks.mercadopago') }}"
                           class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-[11px] text-slate-600">
                    <button type="button" id="copy-webhook" class="rounded-lg bg-ink px-3 py-2 text-xs font-semibold text-white transition hover:bg-ink-soft">Copiar</button>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Em produção precisa ser uma URL pública com HTTPS. Também enviamos essa URL automaticamente em cada cobrança.</p>
            </section>

            <section class="rounded-2xl bg-ink p-5 text-white shadow-sm">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-300">Como pegar as chaves</h2>
                <ol class="mt-3 space-y-2.5 text-xs text-slate-200">
                    <li class="flex gap-2"><span class="font-bold text-brand-300">1.</span> Entre no painel do Mercado Pago.</li>
                    <li class="flex gap-2"><span class="font-bold text-brand-300">2.</span> Abra <strong>Suas integrações</strong> e depois <strong>Credenciais</strong>.</li>
                    <li class="flex gap-2"><span class="font-bold text-brand-300">3.</span> Copie o <strong>Access Token</strong> e a <strong>Public Key</strong>.</li>
                    <li class="flex gap-2"><span class="font-bold text-brand-300">4.</span> Cole aqui e clique em <strong>Testar credenciais</strong>.</li>
                </ol>
                <p class="mt-4 border-t border-white/10 pt-3 text-[11px] text-slate-400">
                    As chaves ficam criptografadas no banco de dados e não aparecem para os jogadores.
                </p>
            </section>
        </aside>
    </div>

    <script>
        (() => {
            const input = document.getElementById('access_token');
            const toggle = document.getElementById('toggle-token');

            toggle?.addEventListener('click', () => {
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                toggle.textContent = showing ? 'Mostrar' : 'Ocultar';
            });

            const webhookUrl = document.getElementById('webhook-url');
            const copyWebhook = document.getElementById('copy-webhook');

            copyWebhook?.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(webhookUrl.value);
                    copyWebhook.textContent = 'Copiado!';
                } catch (error) {
                    webhookUrl.select();
                    document.execCommand('copy');
                    copyWebhook.textContent = 'Copiado!';
                }

                setTimeout(() => { copyWebhook.textContent = 'Copiar'; }, 2000);
            });
        })();
    </script>
@endsection
