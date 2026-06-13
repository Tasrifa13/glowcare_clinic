<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user     = auth()->user();
        $branchId = $user->branch_id;

        $branch = DB::table('branches')
            ->where('id', $branchId)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $totalRevenue = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $totalTransactions = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->count();

        $totalCustomers = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->distinct('customer_id')
            ->count('customer_id');

        $totalDiscount = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->sum('discount');

        /*
        |--------------------------------------------------------------------------
        | TREN PENDAPATAN BULANAN (dengan filter tahun)
        |--------------------------------------------------------------------------
        */

        // Daftar tahun yang punya data untuk cabang ini (untuk dropdown filter)
        $availableYears = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->select(DB::raw('DISTINCT YEAR(transaction_date) as tahun'))
            ->orderByDesc('tahun')
            ->pluck('tahun');

        // Tahun yang dipilih: dari query string ?year=..., default ke tahun sekarang.
        // Kalau tahun sekarang tidak ada di availableYears (misal belum ada transaksi
        // tahun ini), fallback ke tahun terbaru yang punya data.
        $selectedYear = $request->input('year');
        if (!$selectedYear) {
            $selectedYear = $availableYears->contains(now()->year)
                ? now()->year
                : $availableYears->first();
        }

        $monthlyRevenue = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->where('payment_status', 'paid')
            ->whereYear('transaction_date', $selectedYear)
            ->select(
                DB::raw('MONTH(transaction_date) as bulan'),
                DB::raw('SUM(grand_total) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $chartMonthly = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartMonthly[$i] = 0;
        }
        foreach ($monthlyRevenue as $row) {
            $chartMonthly[$row->bulan] = round($row->total / 1000000, 2);
        }

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS PER HARI
        |--------------------------------------------------------------------------
        */

        $dailyActivity = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->select(
                DB::raw('DAYNAME(transaction_date) as nama_hari'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('nama_hari')
            ->get();

        $dayOrder  = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $dayShort  = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
        $activityMap = [];
        foreach ($dailyActivity as $row) {
            $activityMap[$row->nama_hari] = $row->total;
        }
        $activityData   = [];
        $activityLabels = [];
        foreach ($dayOrder as $i => $hari) {
            $activityData[]   = $activityMap[$hari] ?? 0;
            $activityLabels[] = $dayShort[$i];
        }

        /*
        |--------------------------------------------------------------------------
        | METODE PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $payments = DB::table('transactions')
            ->where('branch_id', $branchId)
            ->select('payment_method', DB::raw('COUNT(*) as total'))
            ->groupBy('payment_method')
            ->get();

        $paymentData   = $payments->pluck('total')->toArray();
        $paymentLabels = $payments->pluck('payment_method')->toArray();

        /*
        |--------------------------------------------------------------------------
        | TOP 5 TREATMENT
        |--------------------------------------------------------------------------
        */

        $topTreatments = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('treatments',   'transaction_details.treatment_id',   '=', 'treatments.id')
            ->where('transactions.branch_id', $branchId)
            ->select(
                'treatments.treatment_name',
                DB::raw('SUM(transaction_details.qty) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_revenue')
            )
            ->groupBy('treatments.treatment_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TOP 5 CUSTOMER
        |--------------------------------------------------------------------------
        */

        $topCustomers = DB::table('transactions')
            ->join('customers', 'transactions.customer_id', '=', 'customers.id')
            ->where('transactions.branch_id', $branchId)
            ->where('transactions.payment_status', 'paid')
            ->select(
                'customers.customer_name',
                DB::raw('COUNT(transactions.id) as total_kunjungan'),
                DB::raw('SUM(transactions.grand_total) as total_spent')
            )
            ->groupBy('customers.customer_name')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI TERBARU
        |--------------------------------------------------------------------------
        */

        $recentTransactions = DB::table('transactions')
            ->join('customers', 'transactions.customer_id', '=', 'customers.id')
            ->where('transactions.branch_id', $branchId)
            ->select(
                'transactions.transaction_code',
                'customers.customer_name',
                'transactions.transaction_date',
                'transactions.payment_method',
                'transactions.grand_total',
                'transactions.payment_status'
            )
            ->orderByDesc('transactions.transaction_date')
            ->limit(8)
            ->get();

        return view('dashboard.admin', compact(
            'user',
            'branch',
            'totalRevenue',
            'totalTransactions',
            'totalCustomers',
            'totalDiscount',
            'chartMonthly',
            'availableYears',
            'selectedYear',
            'activityData',
            'activityLabels',
            'paymentData',
            'paymentLabels',
            'topTreatments',
            'topCustomers',
            'recentTransactions'
        ));
    }
}