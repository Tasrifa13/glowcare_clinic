<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminDashboardController extends Controller
{
public function refreshEtl()
{
    Artisan::call('etl:run');
    cache()->put(
        'last_etl',
        now()->format('d M Y H:i:s'),
        now()->addDays(30)
    );
    return back()->with('etl_success', true);
}

    public function index(Request $request)
    {
        $branchId = $request->branch;
        $category = $request->category;
        $year     = $request->year;

        /*
        |--------------------------------------------------------------------------
        | FILTER LIST
        |--------------------------------------------------------------------------
        */

        $branchList   = DB::table('dim_cabang')->get();
        $categoryList = DB::table('categories')->get();
        $yearList     = DB::table('dim_waktu')->distinct()->orderBy('tahun')->pluck('tahun');
        $selectedYear = $year ?: $yearList->last();

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY FACT (ikut filter branch & category)
        |--------------------------------------------------------------------------
        */

        $factQuery = DB::table('fact_transaksi');

        if ($branchId) {
            $factQuery->where('fact_transaksi.id_dim_cabang', $branchId);
        }

        if ($category) {
            $factQuery->join(
                'dim_treatments',
                'fact_transaksi.id_dim_treatment',
                '=',
                'dim_treatments.id_dim_treatment'
            );
            $factQuery->where('dim_treatments.nama_kategori', $category);
        }

        if ($year) {
            $factQuery->join('dim_waktu', 'fact_transaksi.id_waktu', '=', 'dim_waktu.id_waktu');
            $factQuery->where('dim_waktu.tahun', $year);
        }

        /*
        |--------------------------------------------------------------------------
        | KPI — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        $totalRevenue = (clone $factQuery)
            ->select('fact_transaksi.id_transaksi', DB::raw('MAX(fact_transaksi.grand_total) as grand_total'))
            ->groupBy('fact_transaksi.id_transaksi')
            ->get()
            ->sum('grand_total');
        $totalTransactions = (clone $factQuery)->distinct('id_transaksi')->count('id_transaksi');
        $totalCustomers    = (clone $factQuery)->distinct('id_dim_customer')->count('id_dim_customer');
        $totalDiscount     = (clone $factQuery)
            ->select('fact_transaksi.id_transaksi', 'fact_transaksi.diskon')
            ->distinct()
            ->get()
            ->sum('diskon');

        /*
        |--------------------------------------------------------------------------
        | MONTHLY REVENUE — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        // monthlyRevenue: MAX(grand_total) per transaksi per bulan per cabang — hindari overcounting
        $monthlyBase = (clone $factQuery);
        // Jika year filter aktif, dim_waktu sudah di-join di $factQuery. Kalau tidak, join di sini.
        if (!$year) {
            $monthlyBase->join('dim_waktu', 'fact_transaksi.id_waktu', '=', 'dim_waktu.id_waktu');
        }
        $monthlyBase->join('dim_cabang', 'fact_transaksi.id_dim_cabang', '=', 'dim_cabang.id_dim_cabang');

        $monthlyRaw = $monthlyBase
            ->select(
                'dim_cabang.nama_cabang',
                'dim_waktu.bulan',
                'fact_transaksi.id_transaksi',
                DB::raw('MAX(fact_transaksi.grand_total) as grand_total')
            )
            ->groupBy('dim_cabang.nama_cabang', 'dim_waktu.bulan', 'fact_transaksi.id_transaksi')
            ->get();

        $monthlyRevenue = collect($monthlyRaw)
            ->groupBy(fn($r) => $r->nama_cabang . '|' . $r->bulan)
            ->map(fn($rows) => (object)[
                'nama_cabang' => $rows->first()->nama_cabang,
                'bulan'       => $rows->first()->bulan,
                'total'       => $rows->sum('grand_total'),
            ])->values();

        $chartData = [];
        foreach ($branchList as $branch) {
            for ($bulan = 1; $bulan <= 12; $bulan++) {
                $chartData[$branch->nama_cabang][$bulan] = 0;
            }
        }
        foreach ($monthlyRevenue as $row) {
            $chartData[$row->nama_cabang][$row->bulan] = round($row->total / 1000000, 2);
        }

        /*
        |--------------------------------------------------------------------------
        | CATEGORY DISTRIBUTION — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        $categoriesQuery = (clone $factQuery);
        if (!$category) {
            // hanya join jika belum di-join oleh filter category
            $categoriesQuery->join('dim_treatments', 'fact_transaksi.id_dim_treatment', '=', 'dim_treatments.id_dim_treatment');
        }
        $categories = $categoriesQuery
            ->select('dim_treatments.nama_kategori as category_name', DB::raw('COUNT(*) as total'))
            ->groupBy('dim_treatments.nama_kategori')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | PAYMENT METHODS — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        $payments = (clone $factQuery)
            ->select('fact_transaksi.payment_method', DB::raw('COUNT(*) as total'))
            ->groupBy('fact_transaksi.payment_method')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TOP TREATMENTS — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        $topTreatmentsQuery = (clone $factQuery);
        if (!$category) {
            $topTreatmentsQuery->join('dim_treatments', 'fact_transaksi.id_dim_treatment', '=', 'dim_treatments.id_dim_treatment');
        }
        $topTreatments = $topTreatmentsQuery
            ->select('dim_treatments.nama_treatment as treatment_name', DB::raw('SUM(fact_transaksi.qty) as total'))
            ->groupBy('dim_treatments.nama_treatment')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TOP CUSTOMERS — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        // topCustomers: MAX(grand_total) per transaksi dulu, baru sum per customer
        $topCustomersRaw = (clone $factQuery)
            ->join('dim_customers', 'fact_transaksi.id_dim_customer', '=', 'dim_customers.id_dim_customer')
            ->select(
                'dim_customers.nama_customer as customer_name',
                'fact_transaksi.id_transaksi',
                DB::raw('MAX(fact_transaksi.grand_total) as grand_total')
            )
            ->groupBy('dim_customers.nama_customer', 'fact_transaksi.id_transaksi')
            ->get();

        $topCustomers = collect($topCustomersRaw)
            ->groupBy('customer_name')
            ->map(fn($rows, $name) => (object)[
                'customer_name' => $name,
                'total_spent'   => $rows->sum('grand_total'),
            ])
            ->sortByDesc('total_spent')
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | BRANCH REVENUE — TIDAK ikut filter branch (untuk perbandingan antar cabang)
        | Tapi tetap ikut filter category jika aktif
        |--------------------------------------------------------------------------
        */

        // Subquery: ambil MAX(grand_total) per transaksi dulu untuk hindari overcounting
        $branchesBaseQuery = DB::table('fact_transaksi')
            ->join('dim_cabang', 'fact_transaksi.id_dim_cabang', '=', 'dim_cabang.id_dim_cabang');
        if ($category) {
            $branchesBaseQuery->join('dim_treatments', 'fact_transaksi.id_dim_treatment', '=', 'dim_treatments.id_dim_treatment')
                ->where('dim_treatments.nama_kategori', $category);
        }
        $branchesRaw = $branchesBaseQuery
            ->select(
                'dim_cabang.nama_cabang as branch_name',
                'fact_transaksi.id_transaksi',
                DB::raw('MAX(fact_transaksi.grand_total) as grand_total')
            )
            ->groupBy('dim_cabang.nama_cabang', 'fact_transaksi.id_transaksi')
            ->get();

        $branches = collect($branchesRaw)
            ->groupBy('branch_name')
            ->map(fn($rows, $name) => (object)[
                'branch_name' => $name,
                'revenue'     => $rows->sum('grand_total'),
            ])
            ->values();

        /*
        |--------------------------------------------------------------------------
        | DAILY ACTIVITY — ikut filter branch & category
        |--------------------------------------------------------------------------
        */

        $dailyActivityQ = (clone $factQuery);
        if (!$year) {
            $dailyActivityQ->join('dim_waktu', 'fact_transaksi.id_waktu', '=', 'dim_waktu.id_waktu');
        }
        $dailyActivity = $dailyActivityQ
            ->select('dim_waktu.nama_hari', DB::raw('COUNT(*) as total'))
            ->groupBy('dim_waktu.nama_hari')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BRANCH PERFORMANCE TABLE — TIDAK ikut filter branch (untuk perbandingan)
        | Tapi tetap ikut filter category jika aktif
        |--------------------------------------------------------------------------
        */

        $branchPerfQuery = DB::table('fact_transaksi')
            ->join('dim_cabang', 'fact_transaksi.id_dim_cabang', '=', 'dim_cabang.id_dim_cabang');
        if ($category) {
            $branchPerfQuery->join('dim_treatments', 'fact_transaksi.id_dim_treatment', '=', 'dim_treatments.id_dim_treatment')
                ->where('dim_treatments.nama_kategori', $category);
        }
        // Subquery: ambil 1 baris per transaksi untuk hindari overcounting grand_total & diskon
        $branchPerfRaw = $branchPerfQuery
            ->select(
                'dim_cabang.nama_cabang as branch_name',
                'fact_transaksi.id_transaksi',
                'fact_transaksi.id_dim_customer',
                DB::raw('MAX(fact_transaksi.grand_total) as grand_total'),
                DB::raw('MAX(fact_transaksi.diskon)      as diskon'),
                DB::raw('COUNT(fact_transaksi.id_fact)   as item_count')
            )
            ->groupBy('dim_cabang.nama_cabang', 'fact_transaksi.id_transaksi', 'fact_transaksi.id_dim_customer')
            ->get();

        $branchPerformance = collect($branchPerfRaw)
            ->groupBy('branch_name')
            ->map(fn($rows, $name) => (object)[
                'branch_name'      => $name,
                'total_transaksi'  => $rows->count(),
                'total_revenue'    => $rows->sum('grand_total'),
                'total_customer'   => $rows->pluck('id_dim_customer')->unique()->count(),
                'avg_transaksi'    => round($rows->sum('grand_total') / max($rows->count(), 1)),
                'total_diskon'     => $rows->sum('diskon'),
            ])
            ->sortByDesc('total_revenue')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | PERIODE DATA — ikut filter
        |--------------------------------------------------------------------------
        */
$minRow = \DB::table('fact_transaksi')
    ->join('dim_waktu', 'fact_transaksi.id_waktu', '=', 'dim_waktu.id_waktu')
    ->when($year, fn($q) => $q->where('dim_waktu.tahun', $year))
    ->when($branchId, fn($q) => $q->where('fact_transaksi.id_dim_cabang', $branchId))
    ->selectRaw('DATE_FORMAT(MIN(dim_waktu.tanggal), "%Y-%m-%d") as min_date')
    ->first();

$maxRow = \DB::table('fact_transaksi')
    ->join('dim_waktu', 'fact_transaksi.id_waktu', '=', 'dim_waktu.id_waktu')
    ->when($year, fn($q) => $q->where('dim_waktu.tahun', $year))
    ->when($branchId, fn($q) => $q->where('fact_transaksi.id_dim_cabang', $branchId))
    ->selectRaw('DATE_FORMAT(MAX(dim_waktu.tanggal), "%Y-%m-%d") as max_date')
    ->first();

$minDate = $minRow->min_date ?? null;
$maxDate = $maxRow->max_date ?? null;

$periodText = $minDate && $maxDate
    ? \Carbon\Carbon::parse($minDate)->format('M Y') . ' - ' . \Carbon\Carbon::parse($maxDate)->format('M Y')
    : 'N/A';
       

        $avgVisit = round($totalTransactions / max($totalCustomers, 1), 1);

        $discountPercent = round(($totalDiscount / max($totalRevenue, 1)) * 100, 1);

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('dashboard.super-admin', compact(
            'branchList',
            'categoryList',
            'branchId',
            'category',
            'totalRevenue',
            'totalTransactions',
            'totalCustomers',
            'totalDiscount',
            'monthlyRevenue',
            'chartData',
            'categories',
            'payments',
            'topTreatments',
            'topCustomers',
            'branches',
            'dailyActivity',
            'branchPerformance',
            'minDate',
            'maxDate',
            'avgVisit',
            'discountPercent',
            'periodText',
            'yearList',
            'selectedYear',
            'year'
        ));
    }
}