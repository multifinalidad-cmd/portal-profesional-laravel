<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin
                            {--name= : Nombre del administrador}
                            {--email= : Correo electrónico}
                            {--password= : Contraseña (mínimo 12 caracteres)}';

    protected $description = 'Crea una cuenta administradora sin credenciales por defecto';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nombre');
        $email = $this->option('email') ?: $this->ask('Correo electrónico');
        $password = $this->option('password') ?: $this->secret('Contraseña (mínimo 12 caracteres)');

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
                'password' => ['required', 'string', Password::min(12)],
            ],
            [
                'email.unique' => 'Ya existe una cuenta con ese correo.',
                'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->role = UserRole::Admin;
        $user->email_verified_at = now();
        $user->save();

        $this->info('Cuenta administradora creada: '.$user->email);
        $this->line('En el primer acceso se solicitará configurar la autenticación en dos pasos (MFA).');

        return self::SUCCESS;
    }
}
