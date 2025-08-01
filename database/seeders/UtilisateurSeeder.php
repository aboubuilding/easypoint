<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        // Création manuelle d'un utilisateur admin
        Utilisateur::create([
            'nom' => 'Administrateur Principal',
            'email' => 'admin@easypoint.com',
            'password' => Hash::make('admin'), // mot de passe sécurisé
            'etat' => 1,
        ]);

        // Génération de 10 utilisateurs aléatoires avec le factory
        Utilisateur::factory()->count(10)->create();
    }
}
