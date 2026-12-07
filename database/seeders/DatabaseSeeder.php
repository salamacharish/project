<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. MAIN ADMIN ACCOUNT
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',          // <-- Idinagdag
                'is_active' => true,        // <-- Idinagdag (1)
                'email_verified_at' => now(),
            ]
        );

        // 2. REGULAR USER ACCOUNT (Active)
        // Para i-test kung bawal siya makapasok sa User Management
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('User@12345'),
                'role' => 'student',        // <-- Regular user lang
                'is_active' => true,        // <-- Active
                'email_verified_at' => now(),
            ]
        );

        // 3. INACTIVE USER ACCOUNT
        // Para i-test kung haharangin siya ng 'IsActive' middleware kapag nag-login
        User::updateOrCreate(
            ['email' => 'inactive@example.com'],
            [
                'name' => 'Inactive User',
                'password' => Hash::make('Inactive@12345'),
                'role' => 'student',
                'is_active' => false,       // <-- Inactive (0)
                'email_verified_at' => now(),
            ]
        );

        // 4. SECOND  ACCOUNT
        User::updateOrCreate(
            ['email' => 'admin2@example.com'],
            [
                'name' => 'Second Admin',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}