<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'userdemo20@gmail.com'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('user12345'),
                'role' => 'user',
            ]
        );
    }
}
