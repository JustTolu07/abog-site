<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin {email} {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = \App\Models\User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make($password),
                'is_admin' => true,
            ]
        );

        // If the user already existed but wasn't an admin, make them one and update password
        if (!$user->wasRecentlyCreated) {
            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($password),
                'is_admin' => true,
            ]);
            $this->info("Admin user updated successfully.");
        } else {
            $this->info("Admin user created successfully.");
        }
    }
}
