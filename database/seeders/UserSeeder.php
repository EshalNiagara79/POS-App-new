<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'phone'             => '08123456789',
            'role'              => 'admin',
            'is_active'         => true,
            'avatar'            => null,
        ]);

                          // Manager User
        User::create([
            'name'              => 'Manager User',
            'email'             => 'manager@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'phone'             => '08234567890',
            'role'              => 'manager',
            'is_active'         => true,
            'avatar'            => null,
        ]);

                          // Cashier Users
        User::create([
            'name'              => 'Cashier One',
            'email'             => 'cashier1@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'phone'             => '08345678901',
            'role'              => 'cashier',
            'is_active'         => true,
            'avatar'            => null,
        ]);

        User::create([
            'name'              => 'Cashier Two',
            'email'             => 'cashier2@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'phone'             => '08456789012',
            'role'              => 'cashier',
            'is_active'         => true,
            'avatar'            => null,
        ]);

                          // Staff Users
        User::create([
            'name'              => 'Staff One',
            'email'             => 'staff1@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'phone'             => '08567890123',
            'role'              => 'staff',
            'is_active'         => true,
            'avatar'            => null,
        ]);

        User::create([
            'name'              => 'Staff Two',
            'email'             => 'staff2@example.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'phone'             => '08678901234',
            'role'              => 'staff',
            'is_active'         => true,
            'avatar'            => null,
        ]);
    }
}
