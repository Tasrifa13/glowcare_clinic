<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    $this->call([
        CategorySeeder::class,
        BranchSeeder::class,
        UserSeeder::class,
        CustomerSeeder::class,
        TreatmentSeeder::class,
        TransactionSeeder::class,
        TransactionDetailSeeder::class,
    ]);
    }
}