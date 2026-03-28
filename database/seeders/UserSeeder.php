<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@platinum.com'],
            [
                'name'     => 'مسؤول النظام',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'active'   => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@platinum.com'],
            [
                'name'     => 'مستخدم عادي',
                'password' => Hash::make('password'),
                'role'     => 'user',
                'active'   => true,
            ]
        );

        $this->command->info('  Users seeded:');
        $this->command->info('  admin@platinum.com  /  password  (Admin)');
        $this->command->info('  user@platinum.com   /  password  (User)');
    }
}
