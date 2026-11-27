<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    protected $signature = 'make:admin {email} {password}';

    protected $description = 'Create an admin user, or reset the password of an existing one (min 10 characters)';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = (string) $this->argument('password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        if (strlen($password) < 10) {
            $this->error('Use a password of at least 10 characters.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first() ?? new User();
        $existed = $user->exists;

        // forceFill: is_admin is intentionally not mass-assignable. The 'hashed' cast hashes the password.
        $user->forceFill([
            'name' => $user->name ?: 'Administrator',
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ])->save();

        $this->info($existed ? 'Admin user updated.' : 'Admin user created.');

        return self::SUCCESS;
    }
}
