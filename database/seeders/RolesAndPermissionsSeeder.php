<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds the role + permission matrix for back-office staff.
 *
 * Runs idempotently — re-seeding keeps existing role assignments intact and
 * only upserts missing roles / permissions.
 *
 * Permission keys group by capability:
 *   staff.*         — manage super admins + permissions
 *   orders.*        — view / action orders
 *   refunds.*       — refund approval
 *   audit.*         — view audit log
 *   analytics.*     — KPI dashboards (revenue is finance-only)
 *   products.*      — catalogue mgmt
 *   prescribers.*   — manage prescribers + redistribute workload
 *   customers.*     — customer mgmt
 *
 * Default roles:
 *   super-admin    — all permissions (including revenue)
 *   admin          — everything except revenue + staff mgmt
 *   finance        — revenue, refunds, analytics (no clinical actions)
 *   support        — orders read/update, customers, clinical analytics
 *                    (no revenue, no staff, no refunds approval)
 *   clinical-admin — prescriber mgmt, workload, clinical analytics
 *                    (no revenue, no refunds, no staff)
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /* ─── Permission catalogue ────────────────────────────────── */
        $permissions = [
            // Staff / roles
            'staff.view', 'staff.manage', 'roles.manage',

            // Orders
            'orders.view', 'orders.update', 'orders.reassign',

            // Refunds
            'refunds.view', 'refunds.approve',

            // Audit
            'audit.view',

            // Analytics — split so staff CAN see clinical but NOT revenue
            'analytics.clinical',
            'analytics.revenue',

            // Products / catalogue
            'products.view', 'products.manage',

            // Prescribers
            'prescribers.view', 'prescribers.manage', 'prescribers.workload',

            // Customers
            'customers.view', 'customers.manage',

            // Dispensaries
            'dispensaries.view', 'dispensaries.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'super_admin']);
        }

        /* ─── Role definitions ────────────────────────────────────── */
        $roleMap = [
            'super-admin' => $permissions, // all of them

            'admin' => array_values(array_diff($permissions, [
                'analytics.revenue',
                'staff.manage',
                'roles.manage',
            ])),

            'finance' => [
                'orders.view',
                'refunds.view', 'refunds.approve',
                'audit.view',
                'analytics.clinical', 'analytics.revenue',
                'customers.view',
            ],

            'support' => [
                'orders.view', 'orders.update',
                'customers.view', 'customers.manage',
                'audit.view',
                'analytics.clinical',
                'products.view',
            ],

            'clinical-admin' => [
                'prescribers.view', 'prescribers.manage', 'prescribers.workload',
                'orders.view', 'orders.reassign',
                'audit.view',
                'analytics.clinical',
            ],
        ];

        foreach ($roleMap as $name => $perms) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'super_admin']);
            $role->syncPermissions($perms);
        }

        /* ─── Promote the existing super admin (if any) ──────────── */
        DB::table('super_admins')->get()->each(function ($row) {
            $admin = \App\Models\SuperAdmin::find($row->id);
            if ($admin && !$admin->hasRole('super-admin')) {
                $admin->assignRole('super-admin');
            }
        });

        $this->command?->info(
            'Seeded ' . count($permissions) . ' permissions and ' . count($roleMap) . ' roles.'
        );
    }
}
