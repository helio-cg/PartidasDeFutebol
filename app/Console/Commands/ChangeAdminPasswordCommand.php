<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ChangeAdminPasswordCommand extends Command
{
    protected $signature = 'admin:password
                            {--email= : E-mail do administrador}
                            {--password= : Nova senha (mínimo 8 caracteres)}';

    protected $description = 'Altera a senha de um administrador';

    public function handle(): int
    {
        $email = strtolower(trim((string) ($this->option('email') ?: $this->ask('E-mail do administrador'))));

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error('Administrador não encontrado: '.$email);

            return self::FAILURE;
        }

        $passwordOption = $this->option('password');
        $password = $passwordOption ?: $this->secret('Nova senha (mínimo 8 caracteres)');

        if ($passwordOption === null) {
            $confirmation = $this->secret('Confirme a nova senha');

            if ($password !== $confirmation) {
                $this->error('As senhas não conferem.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make(['password' => $password], [
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user->password = $password;
        $user->remember_token = Str::random(60);
        $user->save();

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $this->info('Senha atualizada para: '.$user->email);
        $this->line('Sessões ativas deste administrador foram encerradas.');

        return self::SUCCESS;
    }
}
