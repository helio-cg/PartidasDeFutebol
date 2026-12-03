<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_create_command_creates_a_user(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Novo Admin',
            '--email' => 'novo-admin@example.com',
            '--password' => 'senha-segura-123',
        ])->assertExitCode(0);

        $user = User::where('email', 'novo-admin@example.com')->firstOrFail();

        $this->assertSame('Novo Admin', $user->name);
        $this->assertTrue(Hash::check('senha-segura-123', $user->password));
    }

    public function test_admin_create_command_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        $this->artisan('admin:create', [
            '--name' => 'Outro Admin',
            '--email' => 'admin@example.com',
            '--password' => 'senha-segura-123',
        ])->assertExitCode(1);

        $this->assertSame(1, User::where('email', 'admin@example.com')->count());
    }

    public function test_admin_create_command_rejects_short_password(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Admin Curto',
            '--email' => 'curto@example.com',
            '--password' => '123',
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'curto@example.com']);
    }

    public function test_admin_password_command_changes_the_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('senha-antiga-123'),
        ]);

        $this->artisan('admin:password', [
            '--email' => 'admin@example.com',
            '--password' => 'senha-nova-456',
        ])->assertExitCode(0);

        $this->assertTrue(Hash::check('senha-nova-456', $user->fresh()->password));
        $this->assertFalse(Hash::check('senha-antiga-123', $user->fresh()->password));
    }

    public function test_admin_password_command_rejects_unknown_email(): void
    {
        $this->artisan('admin:password', [
            '--email' => 'nao-existe@example.com',
            '--password' => 'senha-nova-456',
        ])->assertExitCode(1);
    }
}
