<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed default admin and sample player accounts for testing.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sportfield.test'],
            [
                'name' => 'Admin SportField',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'player@sportfield.test'],
            [
                'name' => 'Pemain SportField',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PLAYER,
                'email_verified_at' => now(),
            ]
        );
    }
}
