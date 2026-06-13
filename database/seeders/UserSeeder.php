<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([

            // ======================
            // 1 SUPER ADMIN
            // ======================
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'branch_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ======================
            // 5 ADMIN CABANG
            // ======================
            [
                'name' => 'Admin Makassar',
                'email' => 'admin.mks@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'branch_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin Palu',
                'email' => 'admin.palu@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'branch_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin Bali',
                'email' => 'admin.bali@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'branch_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin Bandung',
                'email' => 'admin.bd@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'branch_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin Jakarta',
                'email' => 'admin.jkt@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'branch_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ======================
            // 5 KASIR CABANG
            // ======================
            [
                'name' => 'Kasir Makassar',
                'email' => 'kasir.mks@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kasir Palu',
                'email' => 'kasir.palu@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kasir Bali',
                'email' => 'kasir.bali@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kasir Bandung',
                'email' => 'kasir.bd@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kasir Jakarta',
                'email' => 'kasir.jkt@clinic.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}