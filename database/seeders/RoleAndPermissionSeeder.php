<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $roles = [
            'super_admin',
            'admin',
            'organization_admin',
            'ld_manager',
            'node_manager',
            'instructor',
            'member'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Example Permissions (We will add more later)
        $permissions = [
            'manage_tenants',
            'manage_nodes',
            'manage_users',
            'manage_courses',
            'view_reports'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign Permissions to Roles (Example Setup)
        $superAdmin = Role::where('name', 'super_admin')->first();
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::where('name', 'admin')->first();
        $admin->givePermissionTo(Permission::all());

        $orgAdmin = Role::where('name', 'organization_admin')->first();
        $orgAdmin->givePermissionTo(['manage_nodes', 'manage_users', 'manage_courses', 'view_reports']);
        
        $ldManager = Role::where('name', 'ld_manager')->first();
        $ldManager->givePermissionTo(['manage_courses', 'view_reports']);

        $instructor = Role::where('name', 'instructor')->first();
        $instructor->givePermissionTo(['manage_courses']);
    }
}
