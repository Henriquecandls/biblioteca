<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userPassword = config('services.seed_users.user_password');
        $adminPassword = config('services.seed_users.admin_password');

        if (! is_string($userPassword) || $userPassword === ''
            || ! is_string($adminPassword) || $adminPassword === '') {
            throw new RuntimeException(
                'Set SEED_USER_PASSWORD and SEED_ADMIN_PASSWORD before running UserSeeder.'
            );
        }

        // Utilizador normal
        DB::table('users')->insert([
            'name' => 'Utilizador',
            'email' => 'utilizador@biblioteca.pt',
            'password' => Hash::make($userPassword),
            'admin' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Administrador
        DB::table('users')->insert([
            'name' => 'Administrador',
            'email' => 'admin@biblioteca.pt',
            'password' => Hash::make($adminPassword),
            'admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
