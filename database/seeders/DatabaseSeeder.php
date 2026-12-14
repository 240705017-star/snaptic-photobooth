<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('email', ['test@gmail.com', 'admin@snaptic.id'])->delete();

        $userData = [
            'name' => 'User Snaptic',
            'password' => Hash::make('123456789'),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $userData['role'] = 'user';
        }
        if (Schema::hasColumn('users', 'is_admin')) {
            $userData['is_admin'] = false;
        }
        User::updateOrCreate(['email' => 'user@gmail.com'], $userData);

        $adminData = [
            'name' => 'Admin Snaptic',
            'password' => Hash::make('123456789'),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $adminData['role'] = 'admin';
        }
        if (Schema::hasColumn('users', 'is_admin')) {
            $adminData['is_admin'] = true;
        }
        User::updateOrCreate(['email' => 'admin@gmail.com'], $adminData);
    }
}