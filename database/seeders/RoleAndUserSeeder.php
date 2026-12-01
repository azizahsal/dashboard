<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert Roles dengan akses menu masing-masing
        $roles = [
            [
                'nama_role' => 'Administrator',
                'menu_access' => json_encode(['dashboard', 'sales', 'production', 'purchasing', 'inventory', 'finance', 'hr', 'settings']),
                'can_upload' => true,
                'can_manage_access' => true,
            ],
            [
                'nama_role' => 'Uploader',
                'menu_access' => json_encode(['dashboard', 'sales', 'production', 'purchasing', 'inventory', 'finance', 'hr']),
                'can_upload' => true,
                'can_manage_access' => false,
            ],
            [
                'nama_role' => 'BOD',
                'menu_access' => json_encode(['dashboard', 'sales', 'production', 'purchasing', 'inventory', 'finance', 'hr']),
                'can_upload' => false,
                'can_manage_access' => false,
            ],
            [
                'nama_role' => 'Finance',
                'menu_access' => json_encode(['dashboard', 'sales']),
                'can_upload' => false,
                'can_manage_access' => false,
            ],
            [
                'nama_role' => 'Marketing',
                'menu_access' => json_encode(['dashboard', 'sales']),
                'can_upload' => false,
                'can_manage_access' => false,
            ],
            [
                'nama_role' => 'PPIC',
                'menu_access' => json_encode(['dashboard', 'sales', 'production', 'purchasing', 'inventory', 'finance', 'hr']),
                'can_upload' => false,
                'can_manage_access' => false,
            ],
            [
                'nama_role' => 'Guest',
                'menu_access' => json_encode(['dashboard']),
                'can_upload' => false,
                'can_manage_access' => false,
            ],
        ];

        foreach ($roles as $role) {
            DB::table('tb_role')->insert([
                'nama_role' => $role['nama_role'],
                'menu_access' => $role['menu_access'],
                'can_upload' => $role['can_upload'],
                'can_manage_access' => $role['can_manage_access'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Insert Users dengan password sesuai role
        $users = [
            ['nama_user' => 'Admin', 'password' => 'DACdic01!', 'role_id' => 1],
            ['nama_user' => 'Uploader', 'password' => 'DACdic02!', 'role_id' => 2],
            ['nama_user' => 'BOD User', 'password' => 'DACdic03!', 'role_id' => 3],
            ['nama_user' => 'Finance User', 'password' => 'DACdic04!', 'role_id' => 4],
            ['nama_user' => 'Marketing User', 'password' => 'DACdic05!', 'role_id' => 5],
            ['nama_user' => 'PPIC User', 'password' => 'DACdic06!', 'role_id' => 6],
            ['nama_user' => 'Guest User', 'password' => 'DACdic07!', 'role_id' => 7],
        ];

        foreach ($users as $user) {
            DB::table('tb_user')->insert([
                'nama_user' => $user['nama_user'],
                'password' => Hash::make($user['password']),
                'role_id' => $user['role_id'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}