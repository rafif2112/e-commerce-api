<?php

namespace Database\Seeders;

use App\Models\role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = role::where('name', 'admin')->first();
        $customerRole = role::where('name', 'customer')->first();

        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'role_id' => $adminRole?->id,
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'role_id' => $customerRole?->id,
                'name' => 'Customer User',
                'password' => Hash::make('admin123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer2@gmail.com'],
            [
                'role_id' => $customerRole?->id,
                'name' => 'Customer User 2',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}