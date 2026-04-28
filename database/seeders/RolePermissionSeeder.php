<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // -------------------------
        // Permissions
        // -------------------------
        $permissions = [
            // Roles
            'View Roles',
            'Add Roles',
            'Edit Roles',
            'Delete Roles',

            // Users
            'View Users',
            'Add Users',
            'Edit Users',
            'Delete Users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // -------------------------
        // Role
        // -------------------------
        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);

        // Give all permissions
        $superAdmin->syncPermissions(Permission::all());

        // -------------------------
        // Create Super Admin User
        // -------------------------
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('123456') // change later
            ]
        );

        // Assign Role
        $user->assignRole($superAdmin);
    }
}