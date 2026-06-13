<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['category_name' => 'Facial'],
            ['category_name' => 'Acne Care'],
            ['category_name' => 'Whitening'],
            ['category_name' => 'Anti Aging'],
            ['category_name' => 'Peeling Treatment'],
            ['category_name' => 'Skin Care'],
        ]);
    }
}