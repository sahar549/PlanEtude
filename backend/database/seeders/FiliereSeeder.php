<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run()
    {
        // Assurez-vous d'avoir au moins un utilisateur
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Admin Test',
                'email' => 'admin@test.com',
                'password' => bcrypt('password'),
            ]);
        }

        $filieres = [
            [
                'code' => 'Aderhf',
                'nom' => 'DNI: Diplôme National d\'Ingénieur [FI: Formation d\'Ingénieurs]',
                'niveau' => 'Diplôme National d\'Ingénieur',
                'created_by' => $user->id,
            ],
            [
                'code' => 'AFHJEGE',
                'nom' => 'DNI: Diplôme National d\'Ingénieur [FI: Formation d\'Ingénieurs]',
                'niveau' => 'Diplôme National d\'Ingénieur',
                'created_by' => $user->id,
            ],
            [
                'code' => 'A3FFFFFF',
                'nom' => 'DNI: Diplôme National d\'Ingénieur [FI: Formation d\'Ingénieurs]',
                'niveau' => 'Diplôme National d\'Ingénieur',
                'created_by' => $user->id,
            ],
            [
                'code' => 'AFFFFCe',
                'nom' => 'DNI: Diplôme National d\'Ingénieur [FI: Formation d\'Ingénieurs]',
                'niveau' => 'Diplôme National d\'Ingénieur',
                'created_by' => $user->id,
            ],
        ];

        foreach ($filieres as $filiere) {
            Filiere::create($filiere);
        }
    }
}