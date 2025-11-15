<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Prompt permissions
            'view prompts',
            'create prompts',
            'edit prompts',
            'delete prompts',
            'publish prompts',

            // Folder permissions
            'manage folders',

            // AI optimization permissions
            'use ai optimizer',

            // Analytics permissions
            'view analytics',
            'export analytics',

            // Admin permissions
            'access admin panel',
            'manage users',
            'manage roles',
            'view system logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Admin role - all permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Moderator role - content moderation
        $moderatorRole = Role::create(['name' => 'moderator']);
        $moderatorRole->givePermissionTo([
            'view prompts',
            'create prompts',
            'edit prompts',
            'delete prompts',
            'publish prompts',
            'manage folders',
            'use ai optimizer',
            'view analytics',
            'access admin panel',
        ]);

        // User role - regular user
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'view prompts',
            'create prompts',
            'edit prompts',
            'delete prompts',
            'manage folders',
            'use ai optimizer',
            'view analytics',
        ]);

        // Guest role - limited access
        $guestRole = Role::create(['name' => 'guest']);
        $guestRole->givePermissionTo([
            'view prompts',
        ]);
    }
}
