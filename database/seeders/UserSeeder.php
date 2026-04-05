<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ahmed',
            'email' => 'ahmed1@example.com',
            'password' => bcrypt('12345678'),
        ]);

        User::create([
            'name' => 'Matar',
            'email' => 'matar1@example.com',
            'password' => bcrypt('12345678'),
        ]);

        User::create([
            'name' => 'Ali',
            'email' => 'ali1@example.com',
            'password' => bcrypt('12345678'),
        ]);
    }
}