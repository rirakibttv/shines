<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('app:create-admin-user')]
#[Description('Create or promote an administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Admin name');
        $email = mb_strtolower((string) $this->ask('Admin email'));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255']],
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 6 characters)');
        $passwordConfirmation = $this->secret('Confirm password');

        if (! is_string($password) || mb_strlen($password) < 6 || $password !== $passwordConfirmation) {
            $this->components->error('Passwords must match and contain at least 6 characters.');

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->forceFill(['password' => $password, 'is_admin' => true]);
        $user->save();

        $this->components->info("Administrator account ready for {$email}.");

        return self::SUCCESS;
    }
}
