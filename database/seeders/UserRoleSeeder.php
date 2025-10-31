<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Création d'un utilisateur admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@miammiam.com'],
            [
                'name' => 'Admin Miam',
                'password' => Hash::make('Admin1234'), // mot de passe sécurisé
            ]
        );
        $admin->assignRole('admin');

        // Création d'un employé
        $employee = User::firstOrCreate(
            ['email' => 'employe@miammiam.com'],
            [
                'name' => 'Employé Miam',
                'password' => Hash::make('Employe1234'),
            ]
        );
        $employee->assignRole('employee');

        // Création d’un étudiant
        $etudiant = User::firstOrCreate(
            ['email' => 'etudiant@miammiam.com'],
            [
                'name' => 'Etudiant Miam',
                'password' => Hash::make('Etudiant1234'),
            ]
        );
        $etudiant->assignRole('etudiant');
    }
}
