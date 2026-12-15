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

        $user = User::firstOrNew(['email' => 'user@gmail.com']);
        $user->name = 'User Snaptic';
        $user->password = Hash::make('123456789');
        if (Schema::hasColumn('users', 'role')) $user->role = 'user';
        if (Schema::hasColumn('users', 'is_admin')) $user->is_admin = false;
        $user->save();

        $admin = User::firstOrNew(['email' => 'admin@gmail.com']);
        $admin->name = 'Admin Snaptic';
        $admin->password = Hash::make('123456789');
        if (Schema::hasColumn('users', 'role')) $admin->role = 'admin';
        if (Schema::hasColumn('users', 'is_admin')) $admin->is_admin = true;
        $admin->save();

        $this->call(FrameSeeder::class);
    }
}