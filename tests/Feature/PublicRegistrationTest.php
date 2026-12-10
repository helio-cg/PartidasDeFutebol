<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\Player;
use App\Models\Registration;
use App\Services\MatchRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_the_current_match(): void
    {
        FootballMatch::factory()->create([
            'home_team' => 'Time Atual',
            'away_team' => 'Visitante Atual',
            'is_current' => true,
        ]);

        FootballMatch::factory()->create([
            'home_team' => 'Outro Time',
            'away_team' => 'Outro Visitante',
            'is_current' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Time Atual')
            ->assertSee('Visitante Atual')
            ->assertDontSee('Outro Time');
    }

    public function test_home_shows_empty_state_when_there_is_no_match(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Nenhuma partida publicada');
    }

    public function test_public_page_displays_match_details(): void
    {
        $match = FootballMatch::factory()->create([
            'home_team' => 'Flamengo',
            'away_team' => 'Vasco',
            'location' => 'Arena Central',
            'registration_fee' => 25,
        ]);

        $this->get(route('public.matches.show', $match->public_id))
            ->assertOk()
            ->assertSee('Flamengo')
            ->assertSee('Vasco')
            ->assertSee('Arena Central')
            ->assertSee('25,00');
    }

    public function test_public_page_has_the_registration_modal_and_highlighted_cta(): void
    {
        $match = FootballMatch::factory()->create();

        $this->get(route('public.matches.show', $match->public_id))
            ->assertOk()
            ->assertSee('registration-dialog', false)
            ->assertSee('data-open-registration', false)
            ->assertSee('animate-glow', false);
    }

    public function test_successful_registration_renders_the_automatic_pix_button(): void
    {
        config(['pix.key' => 'pix@partidas.test']);

        $match = FootballMatch::factory()->create();

        $this->followingRedirects()
            ->post(route('public.matches.store', $match->public_id), [
                'name' => 'Jogador Auto Pix',
                'team' => Team::Home->value,
            ])
            ->assertOk()
            ->assertSee('data-auto-pix', false)
            ->assertSee('data-pix-url', false);
    }

    public function test_player_can_register_and_receives_individual_invoice(): void
    {
        $match = FootballMatch::factory()->create(['registration_fee' => 35]);

        $response = $this->post(route('public.matches.store', $match->public_id), [
            'name' => '  Maria Silva  ',
            'team' => Team::Away->value,
        ]);

        $response->assertRedirect(route('public.matches.show', $match->public_id));

        $player = Player::where('name', 'Maria Silva')->firstOrFail();
        $registration = Registration::where('match_id', $match->id)->where('player_id', $player->id)->firstOrFail();

        $this->assertSame(Team::Away, $registration->team);

        $invoice = Invoice::where('registration_id', $registration->id)->firstOrFail();

        $this->assertSame($player->id, $invoice->player_id);
        $this->assertSame($match->id, $invoice->match_id);
        $this->assertSame('35.00', $invoice->amount);
        $this->assertSame(InvoiceStatus::Pending, $invoice->status);
    }

    public function test_optional_email_is_stored_for_the_player(): void
    {
        $match = FootballMatch::factory()->create();

        $this->post(route('public.matches.store', $match->public_id), [
            'name' => 'Maria Silva',
            'email' => 'Maria@Example.com',
            'team' => Team::Home->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('players', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
        ]);
    }

    public function test_duplicate_registration_is_prevented(): void
    {
        $match = FootballMatch::factory()->create();

        $this->post(route('public.matches.store', $match->public_id), [
            'name' => 'João Pedro',
            'team' => Team::Home->value,
        ])->assertRedirect();

        $this->post(route('public.matches.store', $match->public_id), [
            'name' => 'joão pedro',
            'team' => Team::Away->value,
        ])->assertSessionHasErrors('name');

        $this->assertSame(1, Registration::where('match_id', $match->id)->count());
        $this->assertSame(1, Invoice::where('match_id', $match->id)->count());
    }

    public function test_cannot_register_in_closed_match(): void
    {
        $match = FootballMatch::factory()->closed()->create();

        $this->post(route('public.matches.store', $match->public_id), [
            'name' => 'Carlos',
            'team' => Team::Home->value,
        ])->assertSessionHasErrors('registration');

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_public_page_lists_players_per_team_with_pix_or_paid_status(): void
    {
        config([
            'pix.key' => 'pix@partidas.test',
            'pix.merchant_name' => 'Partidas de Futebol',
            'pix.merchant_city' => 'Sao Paulo',
        ]);

        $match = FootballMatch::factory()->create();
        $service = app(MatchRegistrationService::class);

        $pending = $service->register($match, ['name' => 'Jogador Pendente', 'team' => Team::Home]);
        $paid = $service->register($match, ['name' => 'Jogador Pago', 'team' => Team::Away]);

        Invoice::where('registration_id', $paid->id)->firstOrFail()->update(['status' => InvoiceStatus::Paid]);

        $response = $this->get(route('public.matches.show', $match->public_id));

        $response->assertOk()
            ->assertSee('Jogador Pendente')
            ->assertSee('Jogador Pago')
            ->assertSee('Fazer PIX')
            ->assertSee('Pago')
            ->assertSee('data-pix-url', false);

        $this->assertNotNull(Invoice::where('registration_id', $pending->id)->first());
    }

    public function test_public_page_marks_withdrawn_player_as_desistente(): void
    {
        config(['pix.key' => 'pix@partidas.test']);

        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Desistente',
            'team' => Team::Home,
        ]);

        $registration->update(['status' => RegistrationStatus::Withdrawn]);

        $this->get(route('public.matches.show', $match->public_id))
            ->assertOk()
            ->assertSee('Jogador Desistente')
            ->assertSee('Desistente')
            ->assertDontSee('Fazer PIX');
    }

    public function test_public_page_shows_refunded_invoice_status(): void
    {
        config(['pix.key' => 'pix@partidas.test']);

        $match = FootballMatch::factory()->create();
        $registration = app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Reembolsado',
            'team' => Team::Home,
        ]);

        Invoice::where('registration_id', $registration->id)
            ->firstOrFail()
            ->update(['status' => InvoiceStatus::Refunded]);

        $this->get(route('public.matches.show', $match->public_id))
            ->assertOk()
            ->assertSee('Reembolsado')
            ->assertDontSee('Fazer PIX');
    }

    public function test_pending_invoice_without_pix_key_shows_pending_label(): void
    {
        config(['pix.key' => null]);

        $match = FootballMatch::factory()->create();
        app(MatchRegistrationService::class)->register($match, [
            'name' => 'Jogador Sem Pix',
            'team' => Team::Home,
        ]);

        $this->get(route('public.matches.show', $match->public_id))
            ->assertOk()
            ->assertSee('Jogador Sem Pix')
            ->assertSee('Pendente')
            ->assertDontSee('Fazer PIX');
    }

    public function test_invoice_amount_does_not_change_when_match_fee_changes(): void
    {
        $match = FootballMatch::factory()->create(['registration_fee' => 20]);

        $this->post(route('public.matches.store', $match->public_id), [
            'name' => 'Rafael',
            'team' => Team::Home->value,
        ]);

        $match->update(['registration_fee' => 50]);

        $this->assertSame('20.00', Invoice::firstOrFail()->amount);
    }
}
