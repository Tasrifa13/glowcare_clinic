<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionDetailSeeder extends Seeder
{
    public function run(): void
    {
        // reset tabel
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('transaction_details')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $transactions = DB::table('transactions')
            ->pluck('id')
            ->toArray();

        $treatments = DB::table('treatments')->get();

        $data = [];

        /*
        |--------------------------------------------------------------------------
        | TARGET TOTAL DETAIL = 15000
        |--------------------------------------------------------------------------
        */

        $targetDetail  = 15000;
        $currentDetail = 0;

        while ($currentDetail < $targetDetail) {

            foreach ($transactions as $transactionId) {

                $treatment = $treatments->random();
                $qty       = rand(1, 3);
                $price     = $treatment->price;

                $data[] = [
                    'transaction_id' => $transactionId,
                    'treatment_id'   => $treatment->id,
                    'qty'            => $qty,
                    'price'          => $price,
                    'subtotal'       => $qty * $price,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];

                $currentDetail++;

                if (count($data) >= 1000) {
                    DB::table('transaction_details')->insert($data);
                    $data = [];
                }

                if ($currentDetail >= $targetDetail) {
                    break;
                }
            }
        }

        // sisa insert
        if (!empty($data)) {
            DB::table('transaction_details')->insert($data);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE transactions.total & grand_total supaya sinkron dengan detail
        |--------------------------------------------------------------------------
        */

        $this->command->info('Menyinkronkan total di tabel transactions...');

        $transactionTotals = DB::table('transaction_details')
            ->select('transaction_id', DB::raw('SUM(subtotal) as total_subtotal'))
            ->groupBy('transaction_id')
            ->get();

        foreach ($transactionTotals as $row) {

            // ambil discount yang sudah ada (biarkan tidak berubah)
            $trx = DB::table('transactions')
                ->where('id', $row->transaction_id)
                ->first();

            if (!$trx) continue;

            $total      = $row->total_subtotal;
            $discount   = $trx->discount;
            $grandTotal = $total - $discount;

            // pastikan grand_total tidak negatif
            if ($grandTotal < 0) {
                $discount   = 0;
                $grandTotal = $total;
            }

            DB::table('transactions')
                ->where('id', $row->transaction_id)
                ->update([
                    'total'       => $total,
                    'discount'    => $discount,
                    'grand_total' => $grandTotal,
                    'updated_at'  => now(),
                ]);
        }

        $this->command->info('Sinkronisasi selesai.');
    }
}