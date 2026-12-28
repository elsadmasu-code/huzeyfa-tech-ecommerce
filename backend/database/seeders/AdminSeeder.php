<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@huzeyfatech.com');
        $password = env('ADMIN_PASSWORD', 'Admin@12345');

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Huzeyfa Admin',
                'email' => $email,
                'phone' => '+251900000000',
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Assign admin role
        $admin->assignRole('admin');
    }
}
