<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddTreatmentSeeder extends Seeder
{
    public function run(): void
    {
        $treatments = [
            ['Facial Detox', 180000],
            ['Brightening Facial', 220000],
            ['Deep Cleansing', 200000],
            ['Pore Minimizer', 210000],
            ['Blackhead Removal', 160000],
            ['Hydrating Facial', 230000],
            ['Glow Skin Treatment', 250000],
            ['Skin Repair Therapy', 300000],
            ['Anti Aging Premium', 350000],
            ['Collagen Booster', 320000],
            ['Laser Facial', 400000],
            ['Microdermabrasion', 280000],
            ['Skin Rejuvenation', 310000],
            ['Sun Damage Repair', 270000],
            ['Oily Skin Control', 190000],
            ['Sensitive Skin Care', 175000],
            ['Vitamin Infusion', 260000],
        ];

        $startCode = 4; // karena sudah TR001-TR003

        foreach ($treatments as $i => $t) {

            DB::table('treatments')->insert([
                'category_id' => rand(1, 6),
                'treatment_code' => 'TR' . str_pad($startCode + $i, 3, '0', STR_PAD_LEFT),
                'treatment_name' => $t[0],
                'price' => $t[1],
                'description' => $t[0] . ' treatment klinik',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}