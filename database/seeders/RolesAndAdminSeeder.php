<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $subAdminRole = Role::firstOrCreate(['name' => 'Sub Admin']);
        $contentManagerRole = Role::firstOrCreate(['name' => 'Content Manager']);

        // Create admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@schooldemo.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $adminUser->assignRole($adminRole);
    }
}
