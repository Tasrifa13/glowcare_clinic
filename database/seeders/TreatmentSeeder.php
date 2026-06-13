<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TreatmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('treatments')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::table('treatments')->insert([
            // ================= FACIAL (category_id = 1)
            [
                'category_id' => 1,
                'treatment_code' => 'TR001',
                'treatment_name' => 'Basic Facial',
                'price' => 150000,
                'description' => 'Perawatan facial dasar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'treatment_code' => 'TR002',
                'treatment_name' => 'Deep Cleansing Facial',
                'price' => 180000,
                'description' => 'Pembersihan wajah mendalam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'treatment_code' => 'TR003',
                'treatment_name' => 'Gold Facial',
                'price' => 250000,
                'description' => 'Facial dengan perawatan emas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'treatment_code' => 'TR004',
                'treatment_name' => 'Hydrating Facial',
                'price' => 200000,
                'description' => 'Menjaga kelembapan kulit',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================= ACNE CARE (category_id = 2)
            [
                'category_id' => 2,
                'treatment_code' => 'TR005',
                'treatment_name' => 'Acne Treatment Basic',
                'price' => 200000,
                'description' => 'Perawatan jerawat ringan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'treatment_code' => 'TR006',
                'treatment_name' => 'Acne Intensive Care',
                'price' => 300000,
                'description' => 'Perawatan jerawat berat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'treatment_code' => 'TR007',
                'treatment_name' => 'Acne Scar Treatment',
                'price' => 350000,
                'description' => 'Menghilangkan bekas jerawat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'treatment_code' => 'TR008',
                'treatment_name' => 'Oil Control Therapy',
                'price' => 220000,
                'description' => 'Mengontrol minyak berlebih',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================= WHITENING (category_id = 3)
            [
                'category_id' => 3,
                'treatment_code' => 'TR009',
                'treatment_name' => 'Whitening Basic',
                'price' => 250000,
                'description' => 'Mencerahkan kulit dasar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'treatment_code' => 'TR010',
                'treatment_name' => 'Advanced Whitening',
                'price' => 350000,
                'description' => 'Pencerahan kulit intensif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'treatment_code' => 'TR011',
                'treatment_name' => 'Glowing Skin Treatment',
                'price' => 400000,
                'description' => 'Membuat kulit glowing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'treatment_code' => 'TR012',
                'treatment_name' => 'Brightening Peel',
                'price' => 300000,
                'description' => 'Peeling pencerah wajah',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================= ANTI AGING (category_id = 4)
            [
                'category_id' => 4,
                'treatment_code' => 'TR013',
                'treatment_name' => 'Anti Aging Basic',
                'price' => 300000,
                'description' => 'Perawatan anti penuaan dasar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'treatment_code' => 'TR014',
                'treatment_name' => 'Collagen Therapy',
                'price' => 450000,
                'description' => 'Merangsang kolagen kulit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'treatment_code' => 'TR015',
                'treatment_name' => 'Wrinkle Reduction',
                'price' => 500000,
                'description' => 'Mengurangi kerutan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'treatment_code' => 'TR016',
                'treatment_name' => 'Skin Firming Therapy',
                'price' => 420000,
                'description' => 'Mengencangkan kulit',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================= PEELING (category_id = 5)
            [
                'category_id' => 5,
                'treatment_code' => 'TR017',
                'treatment_name' => 'Light Peeling',
                'price' => 200000,
                'description' => 'Peeling ringan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'treatment_code' => 'TR018',
                'treatment_name' => 'Medium Peeling',
                'price' => 300000,
                'description' => 'Peeling tingkat sedang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'treatment_code' => 'TR019',
                'treatment_name' => 'Deep Peeling',
                'price' => 450000,
                'description' => 'Peeling mendalam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'treatment_code' => 'TR020',
                'treatment_name' => 'Chemical Peel Premium',
                'price' => 600000,
                'description' => 'Peeling chemical premium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}