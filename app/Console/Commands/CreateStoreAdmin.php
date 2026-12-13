<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateStoreAdmin extends Command
{
    protected $signature = 'shop:admin';

    protected $description = 'Crea una cuenta nueva con acceso al panel de administración';

    public function handle(): int
    {
        $name = $this->ask('Nombre');
        $email = Str::lower(trim((string) $this->ask('Correo electrónico')));
        $password = $this->secret('Contraseña');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254', 'unique:users'],
            'password' => ['required', Password::min(12)->max(72)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = new User($validator->validated());
        $user->is_admin = true;
        $user->save();
        $this->info('Cuenta creada. Inicia sesión en /admin.');

        return self::SUCCESS;
    }
}
