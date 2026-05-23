<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create permissions
        $permissions = [
            'manage-products',
            'view-orders',
            'view-deliveries',
            'view-payments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Create roles
        $adminRole = Role::firstOrCreate(['name' => 'ADMIN']);
        Role::firstOrCreate(['name' => 'COMPTABLE']);
        Role::firstOrCreate(['name' => 'SUPERVISEUR']);
        Role::firstOrCreate(['name' => 'PREVENDEUR']);

        // 3. Assign all permissions to ADMIN
        $adminRole->syncPermissions($permissions);

        // 4. Create Test User and assign ADMIN role
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Ensure user has role
        $user->assignRole($adminRole);
    }
}

