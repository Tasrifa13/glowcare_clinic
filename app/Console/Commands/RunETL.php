<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RunETL extends Command
{
    protected $signature = 'etl:run';
    protected $description = 'Menjalankan proses ETL GlowCare Data Warehouse';

    public function handle()
    {
        $this->info('===================================');
        $this->info('GLOWCARE ETL PROCESS STARTED');
        $this->info('===================================');

            $this->info('Resetting DW tables...');

    DB::statement('SET FOREIGN_KEY_CHECKS=0');

    DB::table('dim_customers')->truncate();
    DB::table('dim_cabang')->truncate();   // atau dim_cabang sesuai punyamu
    DB::table('dim_treatments')->truncate(); // pastikan nama tabel benar
    DB::table('dim_waktu')->truncate();
    DB::table('fact_transaksi')->truncate();

    DB::statement('SET FOREIGN_KEY_CHECKS=1');

    $this->info('DW tables reset completed.');

        /*
        |----------------------------------------
        | EXTRACT
        |----------------------------------------
        */

        $this->info('Extracting data from OLTP database...');

        $transactions = DB::table('transactions')
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('customers', 'transactions.customer_id', '=', 'customers.id')
            ->join('branches', 'transactions.branch_id', '=', 'branches.id')
            ->join('treatments', 'transaction_details.treatment_id', '=', 'treatments.id')
            ->select(
                'transactions.id as transaction_id',
                'transactions.transaction_date',
                'transactions.payment_method',
                'transactions.payment_status',
                'transactions.discount',
                'transactions.grand_total',

                'customers.id as customer_id',
                'customers.customer_code',
                'customers.customer_name',
                'customers.gender',
                'customers.birth_date',
                'customers.city',

                'branches.id as branch_id',

                'treatments.id as treatment_id',
                'treatments.treatment_name',
                'treatments.price',

                'transaction_details.qty',
                'transaction_details.subtotal'
            )
            ->get();

        $this->info('Total extracted data: ' . $transactions->count());

        /*
        |----------------------------------------
        | DIM CUSTOMERS
        |----------------------------------------
        */

        $customers = DB::table('customers')->get();

        foreach ($customers as $customer) {

            DB::table('dim_customers')->insert([
                'id_customer'   => $customer->id,
                'kode_customer' => $customer->customer_code,
                'nama_customer' => $customer->customer_name,

                // FIX ENUM: Male/Female → L/P
                'jenis_kelamin' => ($customer->gender === 'Male') ? 'L' : 'P',

                'tanggal_lahir' => $customer->birth_date,
                'kota'          => $customer->city,

                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        $this->info('dim_customers loaded.');

        /*
        |----------------------------------------
        | DIM BRANCHES
        |----------------------------------------
        */


        foreach (DB::table('branches')->get() as $branch) {

        DB::table('dim_cabang')->insert([
            'id_cabang'   => $branch->id,
            'kode_cabang' => 'CB' . str_pad($branch->id, 3, '0', STR_PAD_LEFT),
            'nama_cabang' => $branch->branch_name,
            'kota'        => $branch->city,

            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        }

        $this->info('dim_cabang loaded.');

        /*
        |----------------------------------------
        | DIM TREATMENTS
        |----------------------------------------
        */

$treatments = DB::table('treatments')

    ->join(
        'categories',
        'treatments.category_id',
        '=',
        'categories.id'
    )

    ->select(
        'treatments.*',
        'categories.category_name as category_name'
    )

    ->get();

foreach ($treatments as $t) {
    
    DB::table('dim_treatments')->insert([
        'id_treatment'   => $t->id,
        'kode_treatment' => $t->treatment_code,
        'nama_treatment' => $t->treatment_name,
        'nama_kategori'  => $t->category_name,
        'harga'          => $t->price,
        'created_at'     => now(),
        'updated_at'     => now(),
    ]);
}

        $this->info('dim_treatments loaded.');

        /*
        |----------------------------------------
        | DIM TIMES
        |----------------------------------------
        */


        $dates = DB::table('transactions')
            ->select('transaction_date')
            ->distinct()
            ->get();

        foreach ($dates as $dateData) {

            $date = Carbon::parse($dateData->transaction_date);

            DB::table('dim_waktu')->insert([
                'tanggal'     => $date->format('Y-m-d'),
                'hari'        => $date->day,
                'nama_hari'   => $date->translatedFormat('l'),
                'bulan'       => $date->month,
                'nama_bulan'  => $date->translatedFormat('F'),
                'tahun'       => $date->year,

                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        $this->info('dim_waktu loaded.');

        /*
        |----------------------------------------
        | FACT TABLE
        |----------------------------------------
        */
$processedTransactions = [];

        foreach ($transactions as $data) {

    /*
    |--------------------------------------------------------------------------
    | DIM WAKTU
    |--------------------------------------------------------------------------
    */

    $date = Carbon::parse($data->transaction_date)
        ->format('Y-m-d');

    $time = DB::table('dim_waktu')
        ->where('tanggal', $date)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | DIM CABANG
    |--------------------------------------------------------------------------
    */

    $dimCabang = DB::table('dim_cabang')
        ->where('id_cabang', $data->branch_id)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | DIM CUSTOMER
    |--------------------------------------------------------------------------
    */

    $dimCustomer = DB::table('dim_customers')
        ->where('id_customer', $data->customer_id)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | DIM TREATMENT
    |--------------------------------------------------------------------------
    */

    $dimTreatment = DB::table('dim_treatments')
        ->where('id_treatment', $data->treatment_id)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | INSERT FACT
    |--------------------------------------------------------------------------
    */
$isFirstDetail = !isset(
    $processedTransactions[$data->transaction_id]
);
if ($isFirstDetail) {
    $processedTransactions[$data->transaction_id] = true;
}
    DB::table('fact_transaksi')->insert([

        'id_waktu' =>
            $time->id_waktu,

        'id_dim_cabang' =>
            $dimCabang->id_dim_cabang,

        'id_dim_customer' =>
            $dimCustomer->id_dim_customer,

        'id_dim_treatment' =>
            $dimTreatment->id_dim_treatment,

        'qty' =>
            $data->qty,

        'harga' =>
            $data->price,

        'subtotal' =>
            $data->subtotal,

        'diskon' =>
            $data->discount,

        'grand_total' =>
            $data->grand_total,

        'payment_method' =>
            $data->payment_method,
        'id_transaksi' => 
            $data->transaction_id,

        'created_at' => now(),
        'updated_at' => now(),

    ]);
}

        $this->info('fact_transaksi loaded.');

        $this->info('===================================');
        $this->info('ETL COMPLETED SUCCESSFULLY');
        $this->info('===================================');

        return Command::SUCCESS;
    }
}