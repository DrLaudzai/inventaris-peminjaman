<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat permission
        $permissions = [
            'lihat dashboard',
            'kelola barang',
            'pinjam barang',
            'kelola user',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'web',
            ]);
        }

        // Buat role
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $pegawai = Role::firstOrCreate(['name' => 'pegawai', 'guard_name' => 'web']);

        // Assign permission ke role
        $admin->syncPermissions($permissions);
        $pegawai->syncPermissions(['pinjam barang']);

        // Buat user admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Demo',
                'password' => bcrypt('admin123'),
            ]
        );
        $adminUser->assignRole('admin');

        // Buat user pegawai
        $pegawaiUser = User::firstOrCreate(
            ['email' => 'pegawai@example.com'],
            [
                'name' => 'Pegawai Demo',
                'password' => bcrypt('pegawai123'),
            ]
        );
        $pegawaiUser->assignRole('pegawai');

        Permission::firstOrCreate(['name' => 'akses pulse']);
        $admin->givePermissionTo('akses pulse');

    }
}
