<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $perm1 = Permission::firstOrCreate(['name' => 'manage users', 'guard_name' => 'web']);
        $perm2 = Permission::firstOrCreate(['name' => 'manage clients', 'guard_name' => 'web']);
        $perm3 = Permission::firstOrCreate(['name' => 'manage projects', 'guard_name' => 'web']);
        $perm4 = Permission::firstOrCreate(['name' => 'manage tasks', 'guard_name' => 'web']);
        $perm5 = Permission::firstOrCreate(['name' => 'manage meetings', 'guard_name' => 'web']);
        $perm6 = Permission::firstOrCreate(['name' => 'view reports', 'guard_name' => 'web']);
        $perm7 = Permission::firstOrCreate(['name' => 'view dashboards', 'guard_name' => 'web']);
        $perm8 = Permission::firstOrCreate(['name' => 'approve ai recommendations', 'guard_name' => 'web']);

        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions([$perm1, $perm2, $perm3, $perm4, $perm5, $perm6, $perm7, $perm8]);

        $pm = Role::firstOrCreate(['name' => 'Project Manager', 'guard_name' => 'web']);
        $pm->syncPermissions([$perm2, $perm3, $perm4, $perm5, $perm6, $perm7, $perm8]);

        $tm = Role::firstOrCreate(['name' => 'Team Member', 'guard_name' => 'web']);
        $tm->syncPermissions([$perm4, $perm5, $perm7]);

        User::firstOrCreate(
            ['email' => 'admin@crm.test'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'is_active' => true,
                'timezone' => 'UTC',
            ]
        )->assignRole('Administrator');

        User::firstOrCreate(
            ['email' => 'pm@crm.test'],
            [
                'name' => 'Project Manager',
                'password' => bcrypt('password'),
                'is_active' => true,
                'timezone' => 'UTC',
            ]
        )->assignRole('Project Manager');

        User::firstOrCreate(
            ['email' => 'team@crm.test'],
            [
                'name' => 'Team Member',
                'password' => bcrypt('password'),
                'is_active' => true,
                'timezone' => 'UTC',
            ]
        )->assignRole('Team Member');
    }
}
