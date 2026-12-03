<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
                            {--name= : Nome do administrador}
                            {--email= : E-mail de login}
                            {--password= : Senha (mínimo 8 caracteres)}';

    protected $description = 'Cria um usuário administrador';

    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?: $this->ask('Nome do administrador')));
        $email = strtolower(trim((string) ($this->option('email') ?: $this->ask('E-mail de login'))));
        $passwordOption = $this->option('password');

        $password = $passwordOption ?: $this->secret('Senha (mínimo 8 caracteres)');

        if ($passwordOption === null) {
            $confirmation = $this->secret('Confirme a senha');

            if ($password !== $confirmation) {
                $this->error('As senhas não conferem.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info('Administrador criado: '.$user->email);

        return self::SUCCESS;
    }
}
