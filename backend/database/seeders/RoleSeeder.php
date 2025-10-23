<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin',       'label' => 'Administrateur'],
            ['name' => 'responsable', 'label' => 'Enseignant'],
            ['name' => 'validateur',  'label' => 'Enseignant'],
            ['name' => 'chef departement',  'label' => 'Enseignant'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
