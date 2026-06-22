<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],
            ['name' => 'Manage Tenants', 'slug' => 'tenants.manage', 'module' => 'tenants'],
            ['name' => 'Manage Stores', 'slug' => 'stores.manage', 'module' => 'stores'],
            ['name' => 'Manage Devices', 'slug' => 'devices.manage', 'module' => 'devices'],
            ['name' => 'Manage Licenses', 'slug' => 'licenses.manage', 'module' => 'licenses'],
            ['name' => 'Manage Roles', 'slug' => 'roles.manage', 'module' => 'roles'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage', 'module' => 'permissions'],
            ['name' => 'Manage Users', 'slug' => 'users.manage', 'module' => 'users'],
            ['name' => 'Manage Categories', 'slug' => 'categories.manage', 'module' => 'categories'],
            ['name' => 'Manage Products', 'slug' => 'products.manage', 'module' => 'products'],
            ['name' => 'Manage Transactions', 'slug' => 'transactions.manage', 'module' => 'transactions'],
            ['name' => 'Manage Configurations', 'slug' => 'configurations.manage', 'module' => 'configurations'],
            ['name' => 'View Sync Logs', 'slug' => 'synclogs.view', 'module' => 'sync_logs'],
            ['name' => 'Manage Software Packages', 'slug' => 'software.manage', 'module' => 'software_packages'],
            ['name' => 'Manage Media Assets', 'slug' => 'media.manage', 'module' => 'media_assets'],
            ['name' => 'Manage Integrations', 'slug' => 'integrations.manage', 'module' => 'integrations'],
            ['name' => 'View Audit Logs', 'slug' => 'auditlogs.view', 'module' => 'audit_logs'],
            ['name' => 'View Reports', 'slug' => 'reports.view', 'module' => 'reports'],
            ['name' => 'Manage Stock Adjustments', 'slug' => 'stock.manage', 'module' => 'stock_adjustments'],
            ['name' => 'Manage Purchase Orders', 'slug' => 'purchases.manage', 'module' => 'purchase_orders'],
            ['name' => 'View Notifications', 'slug' => 'notifications.view', 'module' => 'notifications'],
            ['name' => 'Manage Customers', 'slug' => 'customers.manage', 'module' => 'customers'],
            ['name' => 'Use POS', 'slug' => 'pos.use', 'module' => 'pos'],
            ['name' => 'View Cashier Summary', 'slug' => 'reports.cashier', 'module' => 'reports'],
            ['name' => 'Process Refunds', 'slug' => 'refunds.manage', 'module' => 'refunds'],
            ['name' => 'Manage Suppliers', 'slug' => 'suppliers.manage', 'module' => 'suppliers'],
            ['name' => 'Manage Coupons', 'slug' => 'coupons.manage', 'module' => 'coupons'],
            ['name' => 'Manage Expenses', 'slug' => 'expenses.manage', 'module' => 'expenses'],
            ['name' => 'Manage Reconciliation', 'slug' => 'reconciliation.manage', 'module' => 'reconciliation'],
            ['name' => 'View Profit and Loss', 'slug' => 'reports.profitloss', 'module' => 'reports'],
            ['name' => 'Manage Loyalty', 'slug' => 'loyalty.manage', 'module' => 'loyalty'],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'module' => 'reports'],
            ['name' => 'Manage Device Tokens', 'slug' => 'devices.tokens', 'module' => 'devices'],
            ['name' => 'Process Partial Refunds', 'slug' => 'refunds.partial', 'module' => 'refunds'],
            ['name' => 'Run End Of Day', 'slug' => 'reconciliation.eod', 'module' => 'reconciliation'],
            ['name' => 'Manage Backups', 'slug' => 'backups.manage', 'module' => 'backups'],
            ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'module' => 'settings'],
            ['name' => 'Import Data', 'slug' => 'data.import', 'module' => 'imports'],
            ['name' => 'View API Docs', 'slug' => 'api.docs', 'module' => 'api_docs'],
            ['name' => 'Run Onboarding', 'slug' => 'onboarding.manage', 'module' => 'onboarding'],
        ];

        $permissionIdsBySlug = [];

        foreach ($permissions as $permission) {
            $record = Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'module' => $permission['module'],
                ]
            );

            $permissionIdsBySlug[$record->slug] = $record->id;
        }

        $superAdminRole = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Admin',
                'description' => 'System administrator with all permissions',
                'status' => 'active',
            ]
        );

        $managerRole = Role::updateOrCreate(
            ['slug' => 'manager'],
            [
                'name' => 'Manager',
                'description' => 'Operational manager role',
                'status' => 'active',
            ]
        );

        $cashierRole = Role::updateOrCreate(
            ['slug' => 'cashier'],
            [
                'name' => 'Cashier',
                'description' => 'POS operator role',
                'status' => 'active',
            ]
        );

        $superAdminRole->permissions()->sync(array_values($permissionIdsBySlug));

        $managerPermissionSlugs = [
            'dashboard.view',
            'stores.manage',
            'devices.manage',
            'categories.manage',
            'products.manage',
            'transactions.manage',
            'customers.manage',
            'suppliers.manage',
            'coupons.manage',
            'expenses.manage',
            'reconciliation.manage',
            'reports.view',
            'reports.cashier',
            'reports.profitloss',
            'reports.export',
            'notifications.view',
            'stock.manage',
            'purchases.manage',
            'refunds.manage',
            'refunds.partial',
            'pos.use',
            'settings.manage',
            'synclogs.view',
        ];

        $managerRole->permissions()->sync(
            collect($managerPermissionSlugs)
                ->map(fn ($slug) => $permissionIdsBySlug[$slug] ?? null)
                ->filter()
                ->values()
                ->all()
        );

        $cashierPermissionSlugs = [
            'dashboard.view',
            'pos.use',
            'customers.manage',
            'transactions.manage',
            'reports.cashier',
            'notifications.view',
            'refunds.manage',
            'refunds.partial',
        ];

        $cashierRole->permissions()->sync(
            collect($cashierPermissionSlugs)
                ->map(fn ($slug) => $permissionIdsBySlug[$slug] ?? null)
                ->filter()
                ->values()
                ->all()
        );
    }
}
