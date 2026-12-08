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
        // Create permissions
        $permissions = [
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            'sliders.view',
            'sliders.create',
            'sliders.edit',
            'sliders.delete',
            'rooms.view',
            'rooms.create',
            'rooms.edit',
            'rooms.delete',
            'bookings.view',
            'bookings.create',
            'bookings.edit',
            'bookings.delete',
            'pages.view',
            'pages.create',
            'pages.edit',
            'pages.delete',
            'guests.view',
            'guests.create',
            'guests.edit',
            'guests.delete',
            'reports.view',
            'settings.view',
            'settings.edit',
            'dashboard.view'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'Viewer']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        
        $editorRole->givePermissionTo([
            'sliders.view', 'sliders.create', 'sliders.edit', 'sliders.delete',
            'rooms.view', 'rooms.create', 'rooms.edit', 'rooms.delete',
            'bookings.view', 'bookings.create', 'bookings.edit', 'bookings.delete',
            'pages.view', 'pages.create', 'pages.edit', 'pages.delete',
            'guests.view', 'guests.create', 'guests.edit', 'guests.delete',
            'reports.view',
            'dashboard.view'
        ]);
        
        $viewerRole->givePermissionTo([
            'dashboard.view', 'sliders.view', 'rooms.view', 'bookings.view', 'pages.view', 'guests.view', 'reports.view'
        ]);

        // Assign admin role to first user if exists
        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasAnyRole()) {
            $firstUser->assignRole('Admin');
        }
    }
}