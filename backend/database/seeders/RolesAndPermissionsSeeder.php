<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Define Permissions ────────────────────────────────────
        $permissions = [
            // Dashboard
            'view.dashboard',

            // Products
            'view.products',
            'create.products',
            'edit.products',
            'delete.products',
            'manage.inventory',

            // Categories
            'view.categories',
            'create.categories',
            'edit.categories',
            'delete.categories',

            // Orders
            'view.orders',
            'edit.orders',
            'delete.orders',
            'manage.order-status',

            // Customers
            'view.customers',
            'edit.customers',
            'delete.customers',
            'toggle.customer-status',

            // Payments
            'view.payments',
            'verify.payments',

            // Reports
            'view.reports',

            // Reviews
            'view.reviews',
            'moderate.reviews',
            'delete.reviews',

            // Settings
            'view.settings',
            'edit.settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // ── Define Roles ──────────────────────────────────────────

        // Super Admin - full access
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Store Manager - manage products, inventory, orders, customers
        $manager = Role::create(['name' => 'manager', 'guard_name' => 'web']);
        $manager->givePermissionTo([
            'view.dashboard',
            'view.products', 'create.products', 'edit.products', 'manage.inventory',
            'view.categories',
            'view.orders', 'edit.orders', 'manage.order-status',
            'view.customers',
            'view.payments',
        ]);

        // Customer Support - view orders, customers, limited editing
        $support = Role::create(['name' => 'support', 'guard_name' => 'web']);
        $support->givePermissionTo([
            'view.dashboard',
            'view.products',
            'view.categories',
            'view.orders', 'edit.orders', 'manage.order-status',
            'view.customers',
            'view.reviews', 'moderate.reviews',
        ]);

        // Customer - default user role (no admin permissions)
        Role::create(['name' => 'customer', 'guard_name' => 'web']);
    }
}
