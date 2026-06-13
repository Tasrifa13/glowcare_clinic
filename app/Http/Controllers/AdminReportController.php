<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class AdminReportController extends Controller
{
    private function getBranchId()
    {
        return auth()->user()->branch_id;
    }

    private function getReportData($year = null, $branchId = null)
    {
        $query = DB::table(
            DB::raw("
                (
                    SELECT
                        ft.id_transaksi,
                        ft.id_waktu,
                        ft.id_dim_cabang,
                        MAX(ft.grand_total) AS grand_total,
                        MAX(ft.diskon) AS diskon
                    FROM fact_transaksi ft
                    WHERE ft.id_dim_cabang = {$branchId}
                    GROUP BY ft.id_transaksi, ft.id_waktu, ft.id_dim_cabang
                ) ft
            ")
        )
        ->join('dim_waktu', 'ft.id_waktu', '=', 'dim_waktu.id_waktu')
        ->when($year, function ($q) use ($year) {
            $q->where('dim_waktu.tahun', $year);
        })
        ->select(
            'dim_waktu.tahun',
            'dim_waktu.bulan',
            'dim_waktu.nama_bulan',
            DB::raw('SUM(ft.grand_total) as total_pendapatan'),
            DB::raw('SUM(ft.diskon) as total_diskon'),
            DB::raw('COUNT(ft.id_transaksi) as total_transaksi'),
            DB::raw('ROUND(SUM(ft.grand_total) / COUNT(ft.id_transaksi), 0) as avg_transaksi')
        )
        ->groupBy('dim_waktu.tahun', 'dim_waktu.bulan', 'dim_waktu.nama_bulan')
        ->orderBy('dim_waktu.tahun')
        ->orderBy('dim_waktu.bulan')
        ->get();

        return $query;
    }

    public function index(Request $request)
    {
        $branchId = $this->getBranchId();
        $year     = $request->year;

        $reportRevenue = $this->getReportData($year, $branchId);

        $yearList = DB::table('dim_waktu')
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun')
            ->pluck('tahun');

        $branch = DB::table('branches')->where('id', $branchId)->first();

        // KPI summary
        $totalPendapatan  = $reportRevenue->sum('total_pendapatan');
        $totalDiskon      = $reportRevenue->sum('total_diskon');
        $totalTransaksi   = $reportRevenue->sum('total_transaksi');
        $avgPerTransaksi  = $totalTransaksi > 0 ? round($totalPendapatan / $totalTransaksi) : 0;

        // Top 5 bulan
        $top5Bulan = $reportRevenue->sortByDesc('total_pendapatan')->take(5)->values();

        // Insight otomatis
        $bulanTertinggi = $reportRevenue->sortByDesc('total_pendapatan')->first();
        $bulanTerendah  = $reportRevenue->sortBy('total_pendapatan')->first();
        $avgBulanan     = $reportRevenue->count() > 0 ? round($reportRevenue->avg('total_pendapatan')) : 0;
        $diskonPersen   = $totalPendapatan > 0 ? round(($totalDiskon / $totalPendapatan) * 100, 2) : 0;

        return view('admin.reports', compact(
            'reportRevenue',
            'yearList',
            'year',
            'branch',
            'totalPendapatan',
            'totalDiskon',
            'totalTransaksi',
            'avgPerTransaksi',
            'top5Bulan',
            'bulanTertinggi',
            'bulanTerendah',
            'avgBulanan',
            'diskonPersen'
        ));
    }

    public function exportPdf(Request $request)
    {
        $branchId      = $this->getBranchId();
        $year          = $request->year;
        $reportRevenue = $this->getReportData($year, $branchId);
        $branch        = DB::table('branches')->where('id', $branchId)->first();

        $totalPendapatan = $reportRevenue->sum('total_pendapatan');
        $totalDiskon     = $reportRevenue->sum('total_diskon');
        $totalTransaksi  = $reportRevenue->sum('total_transaksi');
        $avgPerTransaksi = $totalTransaksi > 0 ? round($totalPendapatan / $totalTransaksi) : 0;

        $pdf = Pdf::loadView('admin.exports.report-pdf', compact(
            'reportRevenue', 'year', 'branch',
            'totalPendapatan', 'totalDiskon', 'totalTransaksi', 'avgPerTransaksi'
        ))->setPaper('a4', 'landscape');

        $filename = 'laporan-' . strtolower(str_replace(' ', '-', $branch->branch_name ?? 'cabang')) . ($year ? '-' . $year : '') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $branchId      = $this->getBranchId();
        $year          = $request->year;
        $data          = $this->getReportData($year, $branchId);
        $branch        = DB::table('branches')->where('id', $branchId)->first();
        $branchName    = $branch->branch_name ?? 'Cabang';
        $filename      = 'laporan-' . strtolower(str_replace(' ', '-', $branchName)) . ($year ? '-' . $year : '') . '.xlsx';

        return Excel::download(new class($data, $year, $branchName) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings,
            \Maatwebsite\Excel\Concerns\WithTitle,
            \Maatwebsite\Excel\Concerns\WithStyles,
            \Maatwebsite\Excel\Concerns\WithColumnWidths,
            \Maatwebsite\Excel\Concerns\WithEvents {

            use \Maatwebsite\Excel\Concerns\RegistersEventListeners;

            public function __construct(
                private $data,
                private $year,
                private $branchName
            ) {}

            public function collection() {
                return $this->data->map(fn($row) => [
                    $row->tahun,
                    $row->nama_bulan,
                    'Rp ' . number_format($row->total_pendapatan, 0, ',', '.'),
                    'Rp ' . number_format($row->total_diskon, 0, ',', '.'),
                    $row->total_transaksi,
                    'Rp ' . number_format($row->avg_transaksi, 0, ',', '.'),
                ]);
            }

            public function headings(): array {
                return ['Tahun', 'Bulan', 'Total Pendapatan (Rp)', 'Total Diskon (Rp)', 'Total Transaksi', 'Rata-rata / Transaksi (Rp)'];
            }

            public function title(): string {
                return 'Laporan ' . $this->branchName . ($this->year ? ' ' . $this->year : '');
            }

            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet) {
                return [
                    1 => [
                        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                        'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FF4FA3']],
                        'alignment' => ['horizontal' => 'center'],
                    ],
                ];
            }

            public function columnWidths(): array {
                return ['A' => 10, 'B' => 15, 'C' => 25, 'D' => 20, 'E' => 18, 'F' => 25];
            }

            public static function afterSheet(\Maatwebsite\Excel\Events\AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Border
                $sheet->getStyle('A1:F' . $lastRow)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                ]);

                // Header klinik
                $sheet->insertNewRowBefore(1, 3);
                $sheet->setCellValue('A1', 'GlowCare Clinic');
                $sheet->setCellValue('A2', 'Laporan Pendapatan Bulanan');
                $sheet->setCellValue('A3', 'Dicetak: ' . now()->format('d M Y H:i'));
                foreach (['A1', 'A2', 'A3'] as $cell) {
                    $sheet->mergeCells($cell . ':F' . substr($cell, 1));
                }
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FF4FA3']],
                    'alignment' => ['horizontal' => 'center'],
                ]);
                $sheet->getStyle('A2:A3')->applyFromArray([
                    'font'      => ['size' => 11, 'color' => ['rgb' => '64748B']],
                    'alignment' => ['horizontal' => 'center'],
                ]);
            }
        }, $filename);
    }
}