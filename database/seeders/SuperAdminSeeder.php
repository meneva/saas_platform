<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saas.localhost'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // CHANGE THIS before shipping
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
