<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\User;
use App\Services\MatchRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.matches.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@partidas.test',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_can_create_a_match_with_public_identifier(): void
    {
        $this->actingAs(User::factory()->create());
        $previous = FootballMatch::factory()->create(['is_current' => true]);

        $response = $this->post(route('admin.matches.store'), [
            'home_team' => 'Grêmio',
            'away_team' => 'Internacional',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'location' => 'Estádio da Arena',
            'registration_fee' => 40,
            'is_open' => '1',
        ]);

        $match = FootballMatch::where('home_team', 'Grêmio')->firstOrFail();

        $response->assertRedirect(route('admin.matches.show', $match));

        $this->assertSame('Grêmio', $match->home_team);
        $this->assertNotEmpty($match->public_id);
        $this->assertTrue($match->is_open);
        $this->assertTrue($match->is_current);
        $this->assertFalse($previous->fresh()->is_current);
    }

    public function test_admin_can_publish_an_existing_match_as_current(): void
    {
        $this->actingAs(User::factory()->create());
        $current = FootballMatch::factory()->create(['is_current' => true]);
        $other = FootballMatch::factory()->create(['is_current' => false]);

        $this->patch(route('admin.matches.current', $other))->assertRedirect();

        $this->assertTrue($other->fresh()->is_current);
        $this->assertFalse($current->fresh()->is_current);
    }

    public function test_admin_can_toggle_registrations(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create(['is_open' => true]);

        $this->patch(route('admin.matches.toggle', $match))->assertRedirect();

        $this->assertFalse($match->fresh()->is_open);
    }

    public function test_changing_team_does_not_change_the_invoice(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create(['registration_fee' => 15]);
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Bruno Lima',
            'team' => Team::Home,
        ]);

        $invoiceBefore = Invoice::where('registration_id', $registration->id)->firstOrFail();

        $this->patch(route('admin.registrations.update', $registration), [
            'team' => Team::Away->value,
        ])->assertRedirect();

        $this->assertSame(Team::Away, $registration->fresh()->team);

        $invoiceAfter = Invoice::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame($invoiceBefore->amount, $invoiceAfter->amount);
        $this->assertSame($invoiceBefore->status, $invoiceAfter->status);
    }

    public function test_admin_can_update_player_name(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Carlos Nome Errado',
            'team' => Team::Home,
        ]);

        $this->patch(route('admin.registrations.update', $registration), [
            'name' => 'Carlos Nome Correto',
        ])->assertRedirect();

        $this->assertSame('Carlos Nome Correto', $registration->player->fresh()->name);
        $this->assertSame(Team::Home, $registration->fresh()->team);
    }

    public function test_admin_cannot_update_player_name_to_an_empty_value(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Marina Souza',
            'team' => Team::Away,
        ]);

        $this->patch(route('admin.registrations.update', $registration), [
            'name' => '',
        ])->assertSessionHasErrors('name');

        $this->assertSame('Marina Souza', $registration->player->fresh()->name);
    }

    public function test_admin_can_mark_a_player_as_withdrawn_and_reactivate(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Desistente',
            'team' => Team::Home,
        ]);

        $this->assertSame(RegistrationStatus::Active, $registration->status);

        $this->patch(route('admin.registrations.update', $registration), [
            'status' => RegistrationStatus::Withdrawn->value,
        ])->assertRedirect();

        $this->assertSame(RegistrationStatus::Withdrawn, $registration->fresh()->status);

        $this->patch(route('admin.registrations.update', $registration), [
            'status' => RegistrationStatus::Active->value,
        ])->assertRedirect();

        $this->assertSame(RegistrationStatus::Active, $registration->fresh()->status);
    }

    public function test_admin_cannot_set_an_unknown_player_status(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Status Inválido',
            'team' => Team::Home,
        ]);

        $this->patch(route('admin.registrations.update', $registration), [
            'status' => 'desistiu',
        ])->assertSessionHasErrors('status');

        $this->assertSame(RegistrationStatus::Active, $registration->fresh()->status);
    }

    public function test_admin_can_update_invoice_status(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Diego Alves',
            'team' => Team::Away,
        ]);

        $invoice = Invoice::where('registration_id', $registration->id)->firstOrFail();

        $this->patch(route('admin.invoices.update', $invoice), [
            'status' => InvoiceStatus::Paid->value,
        ])->assertRedirect();

        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
    }

    public function test_admin_can_refund_an_invoice(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Reembolsado',
            'team' => Team::Home,
        ]);

        $invoice = Invoice::where('registration_id', $registration->id)->firstOrFail();
        $invoice->update(['status' => InvoiceStatus::Paid]);

        $this->patch(route('admin.invoices.update', $invoice), [
            'status' => InvoiceStatus::Refunded->value,
        ])->assertRedirect();

        $this->assertSame(InvoiceStatus::Refunded, $invoice->fresh()->status);
    }

    public function test_admin_registration_page_shows_status_and_refund_option(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Página',
            'team' => Team::Home,
        ]);

        $registration->update(['status' => RegistrationStatus::Withdrawn]);

        $this->get(route('admin.registrations.show', $registration))
            ->assertOk()
            ->assertSee('Desistente')
            ->assertSee('Reembolsada');
    }

    public function test_admin_can_view_registrations_of_a_match(): void
    {
        $this->actingAs(User::factory()->create());
        $match = FootballMatch::factory()->create();
        app(MatchRegistrationService::class)->register($match, [
            'name' => 'Pedro Henrique',
            'team' => Team::Home,
        ]);

        $this->get(route('admin.matches.show', $match))
            ->assertOk()
            ->assertSee('Pedro Henrique');
    }
}
