<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
$adminRole = Role::firstOrCreate(['name' => 'admin']);
        $botanistRole = Role::firstOrCreate(['name' => 'botanist']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Create permissions
        Permission::firstOrCreate(['name' => 'manage plants']);
        Permission::firstOrCreate(['name' => 'manage care guides']);
        Permission::firstOrCreate(['name' => 'view reports']);
        Permission::firstOrCreate(['name' => 'manage orders']);
        Permission::firstOrCreate(['name' => 'place orders']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        $botanistRole->givePermissionTo(['manage care guides', 'view reports']);
        $customerRole->givePermissionTo(['place orders']);

        // Create or get admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@leafnode.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Create or get botanist user
        $botanist = User::firstOrCreate(
            ['email' => 'botanist@leafnode.com'],
            [
                'name' => 'Botanist Jane',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $botanist->assignRole('botanist');

        // Create or get customer user
        $customer = User::firstOrCreate(
            ['email' => 'customer@leafnode.com'],
            [
                'name' => 'Jane Doe',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $customer->assignRole('customer');
    }
}

