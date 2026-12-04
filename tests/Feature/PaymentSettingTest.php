<?php

namespace Tests\Feature;

use App\Models\PaymentSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_payment_settings(): void
    {
        $this->get(route('admin.payments.edit'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_payment_settings_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.payments.edit'))
            ->assertOk()
            ->assertSee('Mercado Pago')
            ->assertSee('Testar e salvar')
            ->assertSee(route('webhooks.mercadopago'));
    }

    public function test_admin_can_save_credentials_encrypted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.update'), [
            'access_token' => 'TEST-1234567890abcdef',
            'public_key' => 'TEST-pub-1234567890',
            'webhook_secret' => 'webhook-secret-123',
            'is_active' => '1',
        ])->assertRedirect();

        $setting = PaymentSetting::current();

        $this->assertSame('TEST-1234567890abcdef', $setting->access_token);
        $this->assertSame('TEST-pub-1234567890', $setting->public_key);
        $this->assertSame('webhook-secret-123', $setting->webhook_secret);
        $this->assertTrue($setting->is_active);

        $rawToken = DB::table('payment_settings')->value('access_token');
        $this->assertNotSame('TEST-1234567890abcdef', $rawToken);

        $rawSecret = DB::table('payment_settings')->value('webhook_secret');
        $this->assertNotSame('webhook-secret-123', $rawSecret);
    }

    public function test_blank_token_keeps_the_previous_value(): void
    {
        $setting = PaymentSetting::current();
        $setting->forceFill(['access_token' => 'TEST-saved-token'])->save();

        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.update'), [
            'access_token' => '',
            'public_key' => 'TEST-new-public-key',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertSame('TEST-saved-token', $setting->fresh()->access_token);
        $this->assertSame('TEST-new-public-key', $setting->fresh()->public_key);
    }

    public function test_valid_credentials_return_success(): void
    {
        Http::fake([
            'api.mercadopago.com/*' => Http::response(['email' => 'conta@teste.com'], 200),
        ]);

        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.test'), [
            'access_token' => 'TEST-valid-token',
        ])->assertRedirect();

        $result = session('payment_test');

        $this->assertTrue($result['ok']);
        $this->assertStringContainsString('conta@teste.com', $result['message']);

        $setting = PaymentSetting::current();
        $this->assertSame('TEST-valid-token', $setting->access_token);
        $this->assertSame('conta@teste.com', $setting->account_email);
        $this->assertNotNull($setting->last_verified_at);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/users/me')
            && $request->hasHeader('Authorization', 'Bearer TEST-valid-token'));
    }

    public function test_mercadopago_diagnose_command_runs(): void
    {
        PaymentSetting::current()->forceFill([
            'access_token' => 'TEST-diagnose-token',
            'is_active' => true,
        ])->save();

        Http::fake([
            'api.mercadopago.com/*' => Http::response(['email' => 'conta@teste.com'], 200),
        ]);

        $this->artisan('mercadopago:diagnose')->assertExitCode(0);
    }

    public function test_account_access_without_payments_permission_returns_error(): void
    {
        Http::fake([
            'api.mercadopago.com/users/me' => Http::response(['email' => 'conta@teste.com'], 200),
            'api.mercadopago.com/v1/payments/search*' => Http::response([
                'message' => 'Unauthorized use of live credentials',
                'error' => 'unauthorized',
                'status' => 401,
                'cause' => [
                    ['code' => 7, 'description' => 'Unauthorized use of live credentials'],
                ],
            ], 401),
        ]);

        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.test'), [
            'access_token' => 'TEST-live-credential-rejected',
        ])->assertRedirect();

        $result = session('payment_test');

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('pagamentos', $result['message']);
        $this->assertStringContainsString('live credentials', $result['message']);

        $setting = PaymentSetting::current();
        $this->assertNull($setting->access_token);
        $this->assertNull($setting->last_verified_at);
    }

    public function test_invalid_credentials_return_error(): void
    {
        Http::fake([
            'api.mercadopago.com/*' => Http::response(['message' => 'invalid_token'], 401),
        ]);

        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.test'), [
            'access_token' => 'TEST-invalid-token',
        ])->assertRedirect();

        $result = session('payment_test');

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('inválido', $result['message']);
    }

    public function test_saved_token_is_used_when_field_is_blank(): void
    {
        Http::fake([
            'api.mercadopago.com/*' => Http::response(['email' => 'conta@teste.com'], 200),
        ]);

        $setting = PaymentSetting::current();
        $setting->forceFill(['access_token' => 'TEST-saved-token'])->save();

        $this->actingAs(User::factory()->create());

        $this->post(route('admin.payments.test'), [
            'access_token' => '',
        ])->assertRedirect();

        $this->assertTrue(session('payment_test')['ok']);
        $this->assertNotNull($setting->fresh()->last_verified_at);

        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer TEST-saved-token'));
    }
}
