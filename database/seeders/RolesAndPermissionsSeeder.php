<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache roles dan permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Permissions menggunakan firstOrCreate
        Permission::firstOrCreate(['name' => 'view dashboard']);
        Permission::firstOrCreate(['name' => 'view masked data']);
        Permission::firstOrCreate(['name' => 'view unmasked data']);
        Permission::firstOrCreate(['name' => 'request unmasked data']);
        Permission::firstOrCreate(['name' => 'manage access requests']);
        Permission::firstOrCreate(['name' => 'manage operators']);
        Permission::firstOrCreate(['name' => 'manage everything']);

        // Buat Roles menggunakan firstOrCreate dan berikan permissions
        $makroRole = Role::firstOrCreate(['name' => 'Makro']);
        $makroRole->syncPermissions(['view dashboard']); // Gunakan syncPermissions agar lebih aman

        $mikroRole = Role::firstOrCreate(['name' => 'Mikro']);
        $mikroRole->syncPermissions(['view dashboard', 'view masked data', 'request unmasked data']);

        $operatorRole = Role::firstOrCreate(['name' => 'Operator Pusdatik']);
        $operatorRole->syncPermissions(['view dashboard', 'view unmasked data', 'manage access requests']);

        $pimpinanRole = Role::firstOrCreate(['name' => 'Pimpinan Operator Pusdatik']);
        $pimpinanRole->syncPermissions(['view dashboard', 'view unmasked data', 'manage access requests', 'manage operators']);
        
        $superadminRole = Role::firstOrCreate(['name' => 'Superadmin']);

        // Kita bisa membuat user contoh jika mereka belum ada
        User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        )->assignRole($superadminRole);

        User::firstOrCreate(
            ['email' => 'pimpinan@example.com'],
            ['name' => 'Pimpinan Pusdatik', 'password' => bcrypt('password')]
        )->assignRole($pimpinanRole);

        User::firstOrCreate(
            ['email' => 'operator@example.com'],
            ['name' => 'Operator Pusdatik', 'password' => bcrypt('password')]
        )->assignRole($operatorRole);
        
        User::firstOrCreate(
            ['email' => 'mikro@example.com'],
            ['name' => 'User Mikro', 'password' => bcrypt('password')]
        )->assignRole($mikroRole);

        User::firstOrCreate(
            ['email' => 'makro@example.com'],
            ['name' => 'User Makro', 'password' => bcrypt('password')]
        )->assignRole($makroRole);
    }
}