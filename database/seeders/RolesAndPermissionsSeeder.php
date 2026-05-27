<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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

        // ── Define all permissions ────────────────────────────────
        $permissions = [

            // Raw Materials
            'raw-materials.view',
            'raw-materials.create',
            'raw-materials.edit',
            'raw-materials.delete',

            // Suppliers
            'suppliers.view',
            'suppliers.create',
            'suppliers.edit',
            'suppliers.delete',

            // Batches
            'batches.view',
            'batches.create',
            'batches.edit',
            'batches.delete',
            'batches.transition-status',

            // Processing
            'processing.view',
            'processing.log',
            'processing.edit',

            // Nutritional Logs
            'nutritional.view',
            'nutritional.log',
            'nutritional.edit',

            // Quality Control
            'qc.view',
            'qc.inspect',
            'qc.approve',
            'qc.reject',

            // Storage & Inventory
            'inventory.view',
            'inventory.manage',

            // Distribution
            'distribution.view',
            'distribution.assign',
            'distribution.update-status',

            // Reports
            'reports.view',
            'reports.export',

            // User Management (Admin only)
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.assign-roles',

            // System Settings (Admin only)
            'settings.view',
            'settings.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Create roles and assign permissions ───────────────────

        // ADMIN — full access
        $admin = Role::firstOrCreate(['name' => UserRole::Admin->value]);
        $admin->syncPermissions($permissions); // gets everything

        // MANAGER — read everything, export reports, no user management
        $manager = Role::firstOrCreate(['name' => UserRole::Manager->value]);
        $manager->syncPermissions([
            'raw-materials.view',
            'suppliers.view',
            'batches.view',
            'processing.view',
            'nutritional.view',
            'qc.view',
            'inventory.view',
            'distribution.view',
            'reports.view',
            'reports.export',
        ]);

        // PROCESSING STAFF — intake + processing logs
        $processingStaff = Role::firstOrCreate(['name' => UserRole::ProcessingStaff->value]);
        $processingStaff->syncPermissions([
            'raw-materials.view',
            'raw-materials.create',
            'batches.view',
            'batches.create',
            'processing.view',
            'processing.log',
            'nutritional.view',
            'nutritional.log',
            'inventory.view',
        ]);

        // QC INSPECTOR — inspect and approve/reject only
        $qcInspector = Role::firstOrCreate(['name' => UserRole::QCInspector->value]);
        $qcInspector->syncPermissions([
            'batches.view',
            'batches.transition-status',
            'processing.view',
            'nutritional.view',
            'qc.view',
            'qc.inspect',
            'qc.approve',
            'qc.reject',
            'reports.view',
        ]);

        // DISTRIBUTOR — see their assigned batches, update delivery status
        $distributor = Role::firstOrCreate(['name' => UserRole::Distributor->value]);
        $distributor->syncPermissions([
            'batches.view',
            'distribution.view',
            'distribution.update-status',
        ]);
    }
}