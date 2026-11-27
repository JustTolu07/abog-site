<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the first admin from ADMIN_EMAIL / ADMIN_PASSWORD so a fresh deploy is never locked out.
 * Safe to run on every deploy: an existing account keeps its (possibly changed) password.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('site.admin_email');
        $password = config('site.admin_password');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD are not set: no admin user was created. Run "php artisan make:admin email password".');

            return;
        }

        if (strlen($password) < 10) {
            $this->command?->error('ADMIN_PASSWORD must be at least 10 characters: no admin user was created.');

            return;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            (new User())->forceFill([
                'name' => config('site.admin_name'),
                'email' => $email,
                'password' => $password,
                'is_admin' => true,
            ])->save();
            $this->command?->info("Admin user {$email} created.");
        } elseif (! $user->is_admin) {
            $user->forceFill(['is_admin' => true])->save();
        }
    }
}
