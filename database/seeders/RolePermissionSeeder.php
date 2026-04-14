<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // School management
            'manage-schools',
            'view-schools',

            // Class management
            'manage-classes',
            'view-classes',

            // Student management
            'manage-students',
            'view-students',

            // Teacher management
            'manage-teachers',
            'view-teachers',

            // Company management
            'manage-companies',
            'view-companies',

            // PKL Application
            'create-application',
            'review-application-school',
            'review-application-company',
            'view-applications',

            // Placement
            'manage-placements',
            'view-placements',

            // Attendance
            'check-in',
            'check-out',
            'verify-attendance',
            'view-attendances',

            // Journal
            'create-journal',
            'review-journal',
            'view-journals',

            // Assessment
            'create-assessment',
            'view-assessments',

            // Reports
            'view-reports',
            'export-reports',

            // Settings
            'manage-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $schoolAdmin = Role::firstOrCreate(['name' => 'school-admin']);
        $schoolAdmin->syncPermissions([
            'manage-schools',
            'view-schools',
            'manage-classes',
            'view-classes',
            'manage-students',
            'view-students',
            'manage-teachers',
            'view-teachers',
            'view-companies',
            'review-application-school',
            'view-applications',
            'manage-placements',
            'view-placements',
            'verify-attendance',
            'view-attendances',
            'review-journal',
            'view-journals',
            'view-assessments',
            'view-reports',
            'export-reports',
        ]);

        $teacher = Role::firstOrCreate(['name' => 'teacher']);
        $teacher->syncPermissions([
            'view-schools',
            'view-classes',
            'view-students',
            'view-companies',
            'review-application-school',
            'view-applications',
            'view-placements',
            'verify-attendance',
            'view-attendances',
            'review-journal',
            'view-journals',
            'create-assessment',
            'view-assessments',
            'view-reports',
        ]);

        $student = Role::firstOrCreate(['name' => 'student']);
        $student->syncPermissions([
            'view-companies',
            'create-application',
            'view-applications',
            'view-placements',
            'check-in',
            'check-out',
            'view-attendances',
            'create-journal',
            'view-journals',
            'view-assessments',
        ]);

        $companyAdmin = Role::firstOrCreate(['name' => 'company-admin']);
        $companyAdmin->syncPermissions([
            'manage-companies',
            'view-companies',
            'review-application-company',
            'view-applications',
            'manage-placements',
            'view-placements',
            'verify-attendance',
            'view-attendances',
            'view-journals',
            'create-assessment',
            'view-assessments',
            'view-reports',
        ]);

        $companyMentor = Role::firstOrCreate(['name' => 'company-mentor']);
        $companyMentor->syncPermissions([
            'view-companies',
            'view-applications',
            'view-placements',
            'verify-attendance',
            'view-attendances',
            'review-journal',
            'view-journals',
            'create-assessment',
            'view-assessments',
        ]);
    }
}
