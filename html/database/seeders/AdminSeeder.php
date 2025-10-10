<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Orchid\Platform\Models\Role;
use Orchid\Platform\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = \Orchid\Support\Facades\Dashboard::getAllowAllPermission();

        // Создаем или получаем роль администратора
        $adminRole = Role::firstOrCreate([
            'slug' => 'admin',
        ], [
            'name' => 'Admin',
            'slug' => 'admin',
            'permissions' => $permissions,
        ]);

        $admin = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'permissions' => [
                'admin' => true,
            ],
        ]);

        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        $this->command->info('Администратор создан!');
        $this->command->info('Email: admin@example.com');
        $this->command->info('Password: password');
    }
}
