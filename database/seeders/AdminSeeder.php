<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'manage users',
            'manage homestays',
            'manage bookings',
            'view reports',
            'manage settings',
            'faqs.view',
            'faqs.create',
            'faqs.edit',
            'faqs.delete',
            'testimonials.view',
            'testimonials.create',
            'testimonials.edit',
            'testimonials.delete',
            'blogs.view',
            'blogs.create',
            'blogs.edit',
            'blogs.delete',
            'services.view',
            'services.create',
            'services.edit',
            'services.delete'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);

        // Assign permissions to roles
        $adminRole->givePermissionTo($permissions);
        $managerRole->givePermissionTo(['manage homestays', 'manage bookings', 'view reports', 'faqs.view', 'faqs.create', 'faqs.edit', 'testimonials.view', 'testimonials.create', 'testimonials.edit']);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sahilandhotel.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );

        $admin->assignRole('admin');
    }
}