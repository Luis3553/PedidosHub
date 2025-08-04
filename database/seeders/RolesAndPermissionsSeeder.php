<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create general permissions
        Permission::create(['name' => 'manage products']);
        Permission::create(['name' => 'manage categories']);
        Permission::create(['name' => 'manage invoices']);

        // Create specific permissions
        Permission::create(['name' => 'cancel orders']);
        Permission::create(['name' => 'invoice orders']);

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $user = Role::create(['name' => 'user']);

        $admin->givePermissionTo('manage products');
        $admin->givePermissionTo('manage categories');
        $admin->givePermissionTo('manage invoices');
        $admin->givePermissionTo('cancel orders');
        $admin->givePermissionTo('invoice orders');

        $user->givePermissionTo('cancel orders');
    }
}
