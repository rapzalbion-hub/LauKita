<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-products',
            'manage-orders',
            'verify-payments',
            'send-wa-reminders',
            'manage-users',
            'browse-products',
            'place-orders',
            'upload-payment',
            'track-orders',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'manage-products',
            'manage-orders',
            'verify-payments',
            'send-wa-reminders',
            'manage-users',
            'browse-products',
            'place-orders',
            'upload-payment',
            'track-orders',
        ]);

        $user = Role::firstOrCreate(['name' => 'user']);
        $user->syncPermissions([
            'browse-products',
            'place-orders',
            'upload-payment',
            'track-orders',
        ]);

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
