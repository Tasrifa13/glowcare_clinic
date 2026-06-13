<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\KasirTransactionController;
use App\Http\Controllers\ReportController;


Route::get('/super-admin/reports/export-pdf',   [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
Route::get('/super-admin/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
/*
|--------------------------------------------------------------------------
| ROOT — redirect ke login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| ROLE REDIRECT setelah login
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'super_admin') {
        return redirect()->route('superadmin.dashboard');
    }
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if ($user->role === 'kasir') {
        return redirect()->route('kasir.transaksi');
    }

    abort(403);
})->middleware('auth')->name('dashboard');
Route::get(
    '/kasir/customer/create',
    [KasirTransactionController::class, 'createCustomer']
)->name('kasir.customer.create');

Route::post(
    '/kasir/customer/store',
    [KasirTransactionController::class, 'storeCustomer']
)->name('kasir.customer.store');

use App\Http\Controllers\AdminReportController;

Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports');
Route::get('/admin/reports/pdf', [AdminReportController::class, 'exportPdf'])->name('admin.reports.pdf');
Route::get('/admin/reports/excel', [AdminReportController::class, 'exportExcel'])->name('admin.reports.excel');
/*
|--------------------------------------------------------------------------
| SEMUA ROUTE AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | SUPER ADMIN
    |----------------------------------------------------------------------
    */
    Route::get('/super-admin/dashboard', [SuperAdminDashboardController::class, 'index'])
        ->name('superadmin.dashboard');

    Route::get('/super-admin/reports', [ReportController::class, 'index'])
        ->name('superadmin.reports');

    Route::post('/super-admin/refresh-etl', [SuperAdminDashboardController::class, 'refreshEtl'])
        ->name('superadmin.refresh-etl');

    /*
    |----------------------------------------------------------------------
    | ADMIN CABANG
    |----------------------------------------------------------------------
    */
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |----------------------------------------------------------------------
    | KASIR
    |----------------------------------------------------------------------
    */
    Route::get('/kasir/transaksi', [KasirTransactionController::class, 'index'])
        ->name('kasir.transaksi');

    Route::post('/kasir/transaksi/store', [KasirTransactionController::class, 'store'])
        ->name('kasir.transaksi.store');

    /*
    |----------------------------------------------------------------------
    | PROFILE
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


require __DIR__.'/auth.php';