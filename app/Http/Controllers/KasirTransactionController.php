<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KasirTransactionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $branchId = $user->branch_id;

        $branch = DB::table('branches')
            ->where('id', $branchId)
            ->first();

        $customers = DB::table('customers')
            ->orderBy('customer_name')
            ->get();

        $treatments = DB::table('treatments')
            ->orderBy('treatment_name')
            ->get();

        $todayTransactions = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', now()->toDateString())
            ->count();

        $todayRevenue = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->where('payment_status', 'paid')
            ->whereDate('transaction_date', now()->toDateString())
            ->sum('grand_total');

        $todayCustomers = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', now()->toDateString())
            ->distinct('customer_id')
            ->count('customer_id');

        return view('kasir.transaksi', compact(
            'user',
            'branch',
            'customers',
            'treatments',
            'todayTransactions',
            'todayRevenue',
            'todayCustomers'
        ));
    }
public function createCustomer()
{
    return view('kasir.tambah-customer');
}
public function storeCustomer(Request $request)
{
    $request->validate([
        'customer_name' => 'required',
        'gender' => 'required',
        'phone' => 'required',
    ]);

    DB::table('customers')->insert([
        'customer_code' => 'CUS' . str_pad(
            DB::table('customers')->count() + 1,
            5,
            '0',
            STR_PAD_LEFT
        ),
        'customer_name' => $request->customer_name,
        'gender' => $request->gender,
        'phone' => $request->phone,
        'birth_date' => $request->birth_date,
        'city' => $request->city,
        'address' => $request->address,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()
        ->route('kasir.transaksi')
        ->with('success', 'Customer berhasil ditambahkan');
}
public function store(Request $request)
{
    DB::beginTransaction();

    try {

        $user = auth()->user();

        $lastId = DB::table('transactions')->max('id') + 1;

        $transactionId = DB::table('transactions')->insertGetId([

            'transaction_code' =>
                'TRX' . str_pad($lastId, 5, '0', STR_PAD_LEFT),

            'customer_id' =>
                $request->customer_id,

            'branch_id' =>
                $user->branch_id,

            'transaction_date' =>
                now(),

            'total' =>
                $request->total,

            'discount' =>
                $request->discount,

            'grand_total' =>
                $request->grand_total,

            'payment_method' =>
                $request->payment_method,

            'payment_status' =>
                'paid',

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($request->treatments as $item) {

            DB::table('transaction_details')->insert([

                'transaction_id' =>
                    $transactionId,

                'treatment_id' =>
                    $item['treatment_id'],

                'qty' =>
                    $item['qty'],

                'price' =>
                    $item['price'],

                'subtotal' =>
                    $item['subtotal'],

                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::commit();

        return redirect()
            ->route('kasir.transaksi')
            ->with('success', 'Transaksi berhasil disimpan');
    }
    catch (\Exception $e) {

        DB::rollBack();

        dd($e->getMessage());
    }
}
}