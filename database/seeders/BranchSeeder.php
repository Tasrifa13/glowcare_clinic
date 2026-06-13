<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('branches')->insert([
            [
                'branch_code' => 'BR001',
                'branch_name' => 'GlowCare Makassar',
                'address' => 'Jl. Urip Sumoharjo, Makassar',
                'phone' => '081234567890',
                'city' => 'Makassar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'branch_code' => 'BR002',
                'branch_name' => 'GlowCare Palu',
                'address' => 'Jl. Sudirman, Palu',
                'phone' => '081234567891',
                'city' => 'Palu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'branch_code' => 'BR003',
                'branch_name' => 'GlowCare Bali',
                'address' => 'Jl. Sunset Road, Bali',
                'phone' => '081234567892',
                'city' => 'Bali',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'branch_code' => 'BR004',
                'branch_name' => 'GlowCare Bandung',
                'address' => 'Jl. Dago, Bandung',
                'phone' => '081234567893',
                'city' => 'Bandung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'branch_code' => 'BR005',
                'branch_name' => 'GlowCare Jakarta',
                'address' => 'Jl. Sudirman, Jakarta',
                'phone' => '081234567894',
                'city' => 'Jakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}