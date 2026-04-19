<?php
// database/seeders/AdminSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // POURQUOI Hash::make ?
        // On ne stocke JAMAIS un mot de passe en clair en base.
        // Hash::make utilise bcrypt — irréversible.
        // Même si quelqu'un vole ta base, il ne peut pas lire le mdp.
        User::updateOrCreate(
            ['email' => 'admin@parfumsn.com'],
            [
                'name'     => 'Admin ParfumSN',
                'email'    => 'admin@parfumsn.com',
                'password' => Hash::make('Admin@2025!'),
                // ⚠️ Change ce mot de passe en production
            ]
        );
    }
}