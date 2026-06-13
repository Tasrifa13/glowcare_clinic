<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $data = [];

        for ($i = 1; $i <= 3000; $i++) {
            $data[] = [
                'customer_code' => 'CST' . str_pad($i, 4, '0', STR_PAD_LEFT),

                'customer_name' => $faker->name,

                'gender' => $faker->randomElement(['Male', 'Female']),

                'birth_date' => $faker->date(),

                // FIX: lebih aman daripada rand besar (hindari overflow)
                'phone' => '08' . $faker->numerify('##########'),

                'email' => $faker->unique()->safeEmail,

                'address' => $faker->address,

                'city' => $faker->randomElement([
                    'Palu',
                    'Makassar',
                    'Jakarta',
                    'Bandung',
                    'Bali'
                ]),

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // FIX: batch insert (lebih cepat & tidak berat)
        DB::table('customers')->insert($data);
    }
}