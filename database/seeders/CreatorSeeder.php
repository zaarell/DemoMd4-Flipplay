<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        //Membuat akun creator melalui seeder
        User::updateOrCreate(
            ['email' => 'creator@flipplay.com'],
            [
                'name' => 'FlipPlay Creator',
                'password' => Hash::make('creator123'),
                'role' => 'creator',
            ]
        );
    }
}
