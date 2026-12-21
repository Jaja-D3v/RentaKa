<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class EnsureSuperAdmin extends Command
{
    protected $signature = 'rentspace:ensure-super-admin';
    protected $description = 'Create the Super Admin from SUPER_ADMIN_* env vars only if that email does not exist yet. Never touches an existing account.';

    public function handle(): int
    {
        $email = trim((string) env('SUPER_ADMIN_EMAIL'));
        $password = (string) env('SUPER_ADMIN_INITIAL_PASSWORD');
        if ($email === '' || $password === '') {
            $this->line('Super Admin bootstrap skipped: SUPER_ADMIN_EMAIL or SUPER_ADMIN_INITIAL_PASSWORD not set.');
            return self::SUCCESS;
        }
        if (User::where('email', $email)->exists()) {
            $this->line('Super Admin bootstrap skipped: account already exists.');
            return self::SUCCESS;
        }
        $user = User::create([
            'name' => (string) env('SUPER_ADMIN_NAME', 'Super Admin'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'SUPER_ADMIN',
            'status' => 'active',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $this->info('Super Admin account created.');
        return self::SUCCESS;
    }
}
