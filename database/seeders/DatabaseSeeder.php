<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Superadmin
        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@pos.com',
            'password' => md5('password'),
            'role' => 'superadmin',
        ]);

        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => md5('password'),
            'role' => 'admin',
        ]);

        // Leader Kasir
        User::create([
            'name' => 'Leader Kasir',
            'email' => 'leader@pos.com',
            'password' => md5('password'),
            'role' => 'leader_kasir',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@pos.com',
            'password' => md5('password'),
            'role' => 'kasir',
        ]);

        // Manajer
        User::create([
            'name' => 'Manajer',
            'email' => 'manajer@pos.com',
            'password' => md5('password'),
            'role' => 'manajer',
        ]);
        
        // Ensure settings exist so login page doesn't break
        if (\App\Models\Setting::count() == 0) {
            \App\Models\Setting::create([
                'app_name' => 'POS System',
                'app_logo' => 'logo.png',
                'address' => '123 Main St',
                'phone' => '123-456-7890',
            ]);
        }
    }
}
