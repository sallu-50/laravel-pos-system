<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Product Management Permissions
        Permission::create(['name' => 'view_products']);
        Permission::create(['name' => 'create_products']);
        Permission::create(['name' => 'edit_products']);
        Permission::create(['name' => 'delete_products']);
        Permission::create(['name' => 'view_categories']);
        Permission::create(['name' => 'create_categories']);
        Permission::create(['name' => 'edit_categories']);
        Permission::create(['name' => 'delete_categories']);
        Permission::create(['name' => 'view_brands']);
        Permission::create(['name' => 'create_brands']);
        Permission::create(['name' => 'edit_brands']);
        Permission::create(['name' => 'delete_brands']);
        Permission::create(['name' => 'view_units']);
        Permission::create(['name' => 'create_units']);
        Permission::create(['name' => 'edit_units']);
        Permission::create(['name' => 'delete_units']);

        // Purchase Management Permissions
        Permission::create(['name' => 'view_purchases']);
        Permission::create(['name' => 'create_purchases']);
        Permission::create(['name' => 'edit_purchases']);
        Permission::create(['name' => 'delete_purchases']);
        Permission::create(['name' => 'view_suppliers']);
        Permission::create(['name' => 'create_suppliers']);
        Permission::create(['name' => 'edit_suppliers']);
        Permission::create(['name' => 'delete_suppliers']);

        // Sales Management Permissions
        Permission::create(['name' => 'view_sales']);
        Permission::create(['name' => 'create_sales']);
        Permission::create(['name' => 'edit_sales']);
        Permission::create(['name' => 'delete_sales']);
        Permission::create(['name' => 'view_customers']);
        Permission::create(['name' => 'create_customers']);
        Permission::create(['name' => 'edit_customers']);
        Permission::create(['name' => 'delete_customers']);
        Permission::create(['name' => 'access_pos_screen']);

        // Reports Permissions
        Permission::create(['name' => 'view_sales_report']);
        Permission::create(['name' => 'view_purchase_report']);
        Permission::create(['name' => 'view_profit_loss_report']);

        // Settings Permissions
        Permission::create(['name' => 'manage_settings']);

        // User Management Permissions
        Permission::create(['name' => 'manage_users']);
        Permission::create(['name' => 'manage_roles']);
        Permission::create(['name' => 'manage_permissions']);

        // Assign permissions to roles
        $adminRole = Role::where('name', 'Admin')->first();
        $managerRole = Role::where('name', 'Manager')->first();
        $cashierRole = Role::where('name', 'Cashier')->first();

        // Admin gets all permissions
        $adminRole->givePermissionTo(Permission::all());

        // Manager permissions
        $managerRole->givePermissionTo([
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_categories', 'create_categories', 'edit_categories', 'delete_categories',
            'view_brands', 'create_brands', 'edit_brands', 'delete_brands',
            'view_units', 'create_units', 'edit_units', 'delete_units',
            'view_purchases', 'create_purchases', 'edit_purchases', 'delete_purchases',
            'view_suppliers', 'create_suppliers', 'edit_suppliers', 'delete_suppliers',
            'view_sales', 'create_sales', 'edit_sales', 'delete_sales',
            'view_customers', 'create_customers', 'edit_customers', 'delete_customers',
            'access_pos_screen',
            'view_sales_report', 'view_purchase_report', 'view_profit_loss_report',
            'manage_settings',
        ]);

        // Cashier permissions
        $cashierRole->givePermissionTo([
            'view_products',
            'access_pos_screen',
            'create_sales',
            'view_sales',
            'view_customers',
            'create_customers',
            'edit_customers',
        ]);
    }
}