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
            ['email' => 'user@snaptic.id'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@snaptic.id'],
            [
                'name' => 'Admin Snaptic',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );
    }
}