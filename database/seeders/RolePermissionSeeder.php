<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;  
class RolePermissionSeeder extends Seeder
{
    private $permissions = [
        'dashboard' => [
            'view',
        ],

        'user' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'resident' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report-category' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report-status' => [
            'view',
            'create',
            'edit',
            'delete'
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Buat semua permission
        foreach ($this->permissions as $group => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$group}-{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Buat role admin dan beri semua permission
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);
        $admin->syncPermissions(Permission::all());

        // Buat role resident dan beri permission terbatas
        $resident = Role::firstOrCreate([
            'name' => 'resident',
            'guard_name' => 'web'
        ]);
        $resident->syncPermissions([
            'report-category-view',
            'report-view',
            'report-create',
            'report-edit',
            'report-delete',
            'report-status-view',
        ]);
    }
}
