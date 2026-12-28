<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@huzeyfatech.com'],
            [
                'name' => 'Huzeyfa Admin',
                'email' => 'admin@huzeyfatech.com',
                'phone' => '+251900000000',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Assign admin role
        $admin->assignRole('admin');
    }
}
