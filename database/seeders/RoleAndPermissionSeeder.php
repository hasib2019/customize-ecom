<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Seed the application's roles and permissions.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'landing-page.view',
            'landing-page.create',
            'landing-page.update',
            'landing-page.delete',
            'product.view',
            'product.create',
            'product.update',
            'product.delete',
            'category.manage',
            'brand.manage',
            'color.manage',
            'size.manage',
            'attribute.manage',
            'supplier.manage',
            'inventory.manage',
            'user.view',
            'user.create',
            'user.update',
            'user.delete',
            'role.manage',
            'pos.access',
            'report.view',
            'setting.manage',
            'courier.manage',
            'order.view',
            'order.create',
            'order.update',
            'order.cancel',
            'coupon.manage',
            'invoice.view',
            'invoice.generate',
            'delivery.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $rolePermissions = [
            'Super Admin' => $permissions,
            'Admin' => [
                'landing-page.view',
                'landing-page.create',
                'landing-page.update',
                'product.view',
                'product.create',
                'product.update',
                'category.manage',
                'brand.manage',
                'color.manage',
                'size.manage',
                'attribute.manage',
                'supplier.manage',
                'inventory.manage',
                'user.view',
                'user.create',
                'user.update',
                'pos.access',
                'report.view',
                'setting.manage',
                'courier.manage',
                'order.view',
                'order.create',
                'order.update',
                'coupon.manage',
                'invoice.view',
                'invoice.generate',
                'delivery.manage',
            ],
            'Manager' => [
                'landing-page.view',
                'product.view',
                'product.create',
                'product.update',
                'category.manage',
                'brand.manage',
                'color.manage',
                'size.manage',
                'attribute.manage',
                'supplier.manage',
                'inventory.manage',
                'report.view',
                'order.view',
                'order.update',
                'coupon.manage',
                'invoice.view',
                'delivery.manage',
            ],
            'POS Operator' => [
                'pos.access',
                'product.view',
                'order.view',
                'order.create',
                'invoice.view',
                'invoice.generate',
            ],
            'Courier' => [
                'order.view',
                'delivery.manage',
                'invoice.view',
            ],
            'Customer' => [
                'order.view',
                'invoice.view',
            ],
        ];

        foreach ($rolePermissions as $roleName => $assignedPermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($assignedPermissions);
        }
    }
}
