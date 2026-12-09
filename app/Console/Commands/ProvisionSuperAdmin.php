<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ProvisionSuperAdmin extends Command
{
    protected $signature = 'rentspace:provision-super-admin {email} {name}';
    protected $description = 'Provision the first Super Admin from a securely entered password.';
    public function handle(): int
    {
        if (User::where('role', 'SUPER_ADMIN')->exists()) {
            $this->error('A Super Admin already exists.');
            return self::FAILURE;
        }
        $password = $this->secret('Password (minimum 12 characters)');
        if (strlen((string)$password) < 12) {
            $this->error('Password must be at least 12 characters.');
            return self::FAILURE;
        }
        User::create(['email' => $this->argument('email'), 'name' => $this->argument('name'), 'password' => Hash::make($password), 'role' => 'SUPER_ADMIN', 'status' => 'active']);
        $this->info('Super Admin provisioned. Sign in and complete mandatory TOTP enrollment.');
        return self::SUCCESS;
    }
}
