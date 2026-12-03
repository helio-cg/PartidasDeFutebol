<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\PublicInvoicePixController;
use App\Http\Controllers\PublicMatchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicMatchController::class, 'index'])->name('home');

Route::get('/partida/{partida:public_id}', [PublicMatchController::class, 'show'])
    ->name('public.matches.show');

Route::post('/partida/{partida:public_id}', [PublicMatchController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('public.matches.store');

Route::post('/partida/{partida:public_id}/invoice/{invoice}/pix', PublicInvoicePixController::class)
    ->middleware('throttle:30,1')
    ->name('public.invoices.pix');

Route::post('/webhooks/mercadopago', MercadoPagoWebhookController::class)
    ->name('webhooks.mercadopago');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AdminSessionController::class, 'create'])->name('login');
        Route::post('login', [AdminSessionController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('logout', [AdminSessionController::class, 'destroy'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::patch('matches/{footballMatch}/toggle', [MatchController::class, 'toggle'])
            ->name('matches.toggle');

        Route::patch('matches/{footballMatch}/current', [MatchController::class, 'setCurrent'])
            ->name('matches.current');

        Route::resource('matches', MatchController::class)
            ->parameters(['matches' => 'footballMatch']);

        Route::resource('registrations', RegistrationController::class)
            ->only(['index', 'show', 'update']);

        Route::resource('invoices', InvoiceController::class)
            ->only(['index', 'update']);

        Route::get('pagamento', [PaymentSettingController::class, 'edit'])->name('payments.edit');
        Route::post('pagamento', [PaymentSettingController::class, 'update'])->name('payments.update');
        Route::post('pagamento/testar', [PaymentSettingController::class, 'test'])
            ->middleware('throttle:10,1')
            ->name('payments.test');
    });
});
