<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Reset
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('transaction_details')->truncate();
        DB::table('transactions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Ambil semua customer beserta kotanya
        $customers = DB::table('customers')->select('id', 'city')->get();

        // Ambil semua branch beserta kotanya
        $branches = DB::table('branches')->select('id', 'city')->get();

        // Buat mapping kota → branch_id
        $branchByCity = [];
        foreach ($branches as $branch) {
            $branchByCity[$branch->city] = $branch->id;
        }

        $rows = [];

        /*
        |--------------------------------------------------------------------------
        | 1. Setiap customer mendapat minimal 1 transaksi
        |    branch_id = cabang di kota yang sama dengan customer
        |--------------------------------------------------------------------------
        */
        foreach ($customers as $customer) {

            $branchId = $branchByCity[$customer->city] ?? $branches->random()->id;

            $total    = rand(150000, 800000);
            $discount = rand(0, (int)($total * 0.1)); // max diskon 10%
            
            $rows[] = [
                'customer_id'    => $customer->id,
                'branch_id'      => $branchId,
                'transaction_date' => $faker->dateTimeBetween('2024-01-01', '2025-01-31'),
                'total'          => $total,
                'discount'       => $discount,
                'grand_total'    => $total - $discount,
                'payment_method' => $faker->randomElement(['cash', 'transfer', 'ewallet']),
                'payment_status' => 'paid',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Tambah transaksi random sampai total 8000
        |    tetap pakai kota customer yang sama dengan branch
        |--------------------------------------------------------------------------
        */
        $remaining = 8000 - count($customers);

        for ($i = 0; $i < $remaining; $i++) {

            $customer = $customers->random();
            $branchId = $branchByCity[$customer->city] ?? $branches->random()->id;

            $total    = rand(150000, 800000);
            $discount = rand(0, (int)($total * 0.1));

            $rows[] = [
                'customer_id'    => $customer->id,
                'branch_id'      => $branchId,
                'transaction_date' => $faker->dateTimeBetween('2024-01-01', '2025-01-31'),
                'total'          => $total,
                'discount'       => $discount,
                'grand_total'    => $total - $discount,
                'payment_method' => $faker->randomElement(['cash', 'transfer', 'ewallet']),
                'payment_status' => 'paid',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Sort by tanggal supaya ID = urutan tanggal
        |--------------------------------------------------------------------------
        */
        usort($rows, fn($a, $b) => $a['transaction_date'] <=> $b['transaction_date']);

        /*
        |--------------------------------------------------------------------------
        | 4. Insert dengan transaction_code berurutan
        |--------------------------------------------------------------------------
        */
        foreach ($rows as $i => $row) {
            DB::table('transactions')->insert([
                'transaction_code' => 'TRX' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'customer_id'      => $row['customer_id'],
                'branch_id'        => $row['branch_id'],
                'transaction_date' => $row['transaction_date'],
                'total'            => $row['total'],
                'discount'         => $row['discount'],
                'grand_total'      => $row['grand_total'],
                'payment_method'   => $row['payment_method'],
                'payment_status'   => $row['payment_status'],
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        $this->command->info('TransactionSeeder selesai: 8000 transaksi, branch sesuai kota customer.');
    }
}