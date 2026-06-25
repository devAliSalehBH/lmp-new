<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
        ]);

        $superAdmin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@lmp.com'],
            [
                'full_name' => 'Super Admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'super_admin',
                'status' => 'active'
            ]
        );
        
        $superAdmin->assignRole('super_admin');
    }
}
