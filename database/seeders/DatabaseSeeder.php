<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@gmail.com'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('123456789'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('123456789'),
                'role' => 'admin',
            ]
        );

        $this->call([
            FrameSeeder::class,
        ]);
    }
}