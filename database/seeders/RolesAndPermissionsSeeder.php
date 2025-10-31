<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Réinitialise les rôles et permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions de base
        $permissions = [
            'view menu',
            'edit menu',
            'delete menu',
            'manage orders',
            'view statistics',
            'handle complaints',
            'create promotions',
            'manage employees',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Rôles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $employee = Role::firstOrCreate(['name' => 'employee']);
        $etudiant = Role::firstOrCreate(['name' => 'etudiant']);
        $gerant = Role::firstOrCreate(['name' => 'gerant']);

        // Attribution des permissions aux rôles
        $admin->givePermissionTo(Permission::all());
        $employee->givePermissionTo([
            'view menu',
            'edit menu',
            'manage orders',
            'handle complaints',
            'view statistics',
        ]);
        $gerant->givePermissionTo([
            'view menu',
            'view statistics',
            'manage employees',
            'handle complaints',
        ]);
        $etudiant->givePermissionTo([
            'view menu',
        ]);
    }
}
