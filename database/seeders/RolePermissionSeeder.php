<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create([
            'name' => 'Pegawai',
            'guard_name' => 'web',
        ]);

        $permission = Permission::create([
            'name' => 'view items',
            'guard_name' => 'web',
        ]);

        $role->givePermissionTo($permission);
    }
}
