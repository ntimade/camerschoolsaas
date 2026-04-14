<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Crée un compte super administrateur pour la connexion via /admin/login (email + mot de passe).
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@school-saas.local'],
            [
                'name' => 'Super Admin',
                'login' => 'superadmin',
                'establishment_code' => 'SUPER',
                'organization_id' => null,
                'email' => 'admin@school-saas.local',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_blocked' => false,
            ]
        );
    }
}
