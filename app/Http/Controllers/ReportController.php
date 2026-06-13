<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RevenueReportExport;

class ReportController extends Controller
{
    // =============================================
    // Query helper — dipakai oleh index, PDF, Excel
    // =============================================
    private function getReportData($year = null, $branchId = null, $category = null)
    {
        // Subquery: aggregate ke level TRANSAKSI saja (bukan per treatment),
        // supaya grand_total/diskon per transaksi tidak ikut ter-multiply
        // saat satu transaksi punya beberapa baris fact (multi-treatment).
        // Catatan: sudah diverifikasi id_dim_cabang dan id_waktu konsisten
        // per id_transaksi (tidak ada anomali grain), jadi MAX() di sini aman.
        $query = DB::table(
            DB::raw("
                (
                    SELECT
                        ft.id_transaksi,
                        MAX(ft.id_waktu) AS id_waktu,
                        MAX(ft.id_dim_cabang) AS id_dim_cabang,
                        MAX(ft.grand_total) AS grand_total,
                        MAX(ft.diskon) AS diskon
                    FROM fact_transaksi ft
                    GROUP BY ft.id_transaksi
                ) ft
            ")
        )
        ->join('dim_waktu', 'ft.id_waktu', '=', 'dim_waktu.id_waktu');

        if ($branchId) {
            $query->where('ft.id_dim_cabang', $branchId);
        }

        if ($category) {
            // Filter: transaksi yang mengandung minimal satu item pada kategori ini.
            // Pakai whereIn subquery (bukan join) agar tidak memunculkan kembali
            // duplikasi baris per id_transaksi seperti pada query lama.
            $query->whereIn('ft.id_transaksi', function ($sub) use ($category) {
                $sub->select('ft2.id_transaksi')
                    ->from('fact_transaksi as ft2')
                    ->join('dim_treatments', 'ft2.id_dim_treatment', '=', 'dim_treatments.id_dim_treatment')
                    ->where('dim_treatments.nama_kategori', $category);
            });
        }

        return $query
            ->when($year, function ($q) use ($year) {
                $q->where('dim_waktu.tahun', $year);
            })
            ->select(
                'dim_waktu.tahun',
                'dim_waktu.bulan',
                'dim_waktu.nama_bulan',
                DB::raw('SUM(ft.grand_total) as total_pendapatan'),
                DB::raw('SUM(ft.diskon) as total_diskon'),
                DB::raw('COUNT(ft.id_transaksi) as total_transaksi')
            )
            ->groupBy('dim_waktu.tahun', 'dim_waktu.bulan', 'dim_waktu.nama_bulan')
            ->orderBy('dim_waktu.tahun')
            ->orderBy('dim_waktu.bulan')
            ->get();
    }

    // =============================================
    // index — tampilan halaman
    // =============================================
    public function index(Request $request)
    {
        $year          = $request->year;
        $branchId      = $request->branch;
        $category      = $request->category;
        $reportRevenue = $this->getReportData($year, $branchId, $category);

        $yearList = DB::table('dim_waktu')
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun')
            ->pluck('tahun');
        $branchList   = DB::table('dim_cabang')->get();
        $categoryList = DB::table('categories')->get();

        return view('superadmin.reports', compact('reportRevenue', 'yearList', 'year', 'branchList', 'categoryList', 'branchId', 'category'));
    }

    // =============================================
    // Export PDF
    // =============================================
 public function exportPdf(Request $request)
    {
        $year          = $request->year;
        $branchId      = $request->branch;
        $category      = $request->category;
        $reportRevenue = $this->getReportData($year, $branchId, $category);
 
        // Build rows HTML
        $rowsHtml = '';
        foreach ($reportRevenue as $row) {
            $rata = $row->total_pendapatan / max($row->total_transaksi, 1);
            $rowsHtml .= '<tr>'
                . '<td class="text">' . e($row->tahun) . '</td>'
                . '<td class="text">' . e($row->nama_bulan) . '</td>'
                . '<td>Rp ' . number_format($row->total_pendapatan, 0, ',', '.') . '</td>'
                . '<td>Rp ' . number_format($row->total_diskon, 0, ',', '.') . '</td>'
                . '<td>' . number_format($row->total_transaksi, 0, ',', '.') . '</td>'
                . '<td>Rp ' . number_format($rata, 0, ',', '.') . '</td>'
                . '</tr>';
        }
 
        if ($reportRevenue->isEmpty()) {
            $rowsHtml = '<tr><td class="text" colspan="6" style="text-align:center;">Tidak ada data</td></tr>';
        }
 
        // Build footer total row
        $footerHtml = '';
        if ($reportRevenue->count() > 0) {
            $totalPendapatan = $reportRevenue->sum('total_pendapatan');
            $totalDiskon     = $reportRevenue->sum('total_diskon');
            $totalTransaksi  = $reportRevenue->sum('total_transaksi');
            $rataTotal       = $totalPendapatan / max($totalTransaksi, 1);
 
            $footerHtml = '<tfoot><tr>'
                . '<td class="text" colspan="2">TOTAL</td>'
                . '<td>Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td>'
                . '<td>Rp ' . number_format($totalDiskon, 0, ',', '.') . '</td>'
                . '<td>' . number_format($totalTransaksi, 0, ',', '.') . '</td>'
                . '<td>Rp ' . number_format($rataTotal, 0, ',', '.') . '</td>'
                . '</tr></tfoot>';
        }
 
        $periodeLabel = $year ? ' - ' . $year : ' - Semua Tahun';
        $cetakLabel   = now()->format('d M Y H:i');
 
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                @page { margin: 20px; }
                body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1e293b; }
                .header { text-align: center; margin-bottom: 16px; }
                .header h1 { color: #FF4FA3; font-size: 20px; margin: 0; }
                .header p { margin: 2px 0; color: #64748B; font-size: 10px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #E2E8F0; padding: 6px 8px; }
                th { background-color: #FF4FA3; color: #FFFFFF; text-align: center; }
                td { text-align: right; }
                td.text { text-align: left; }
                tfoot td { font-weight: bold; background-color: #FFF0F8; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>GlowCare Clinic</h1>
                <p>Laporan Pendapatan Bulanan' . $periodeLabel . '</p>
                <p>Dicetak: ' . $cetakLabel . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Bulan</th>
                        <th>Total Pendapatan (Rp)</th>
                        <th>Total Diskon (Rp)</th>
                        <th>Total Transaksi</th>
                        <th>Rata-rata / Transaksi (Rp)</th>
                    </tr>
                </thead>
                <tbody>' . $rowsHtml . '</tbody>
                ' . $footerHtml . '
            </table>
        </body>
        </html>';
 
        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'landscape');
 
        $filename = 'laporan-pendapatan' . ($year ? '-' . $year : '') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $year     = $request->year;
        $branchId = $request->branch;
        $category = $request->category;
        $data     = $this->getReportData($year, $branchId, $category);
        $filename = 'laporan-pendapatan' . ($year ? '-' . $year : '') . '.xlsx';

        return Excel::download(new class($data, $year) implements \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings,
            \Maatwebsite\Excel\Concerns\WithTitle,
            \Maatwebsite\Excel\Concerns\WithStyles,
            \Maatwebsite\Excel\Concerns\WithColumnWidths,
            \Maatwebsite\Excel\Concerns\WithEvents {

            use \Maatwebsite\Excel\Concerns\RegistersEventListeners;

            public function __construct(
                private $data,
                private $year
            ) {}

            public function collection() {
                return $this->data->map(fn($row) => [
                    $row->tahun,
                    $row->nama_bulan,
                    'Rp ' . number_format($row->total_pendapatan, 0, ',', '.'),
                    'Rp ' . number_format($row->total_diskon, 0, ',', '.'),
                    $row->total_transaksi,
                    'Rp ' . number_format($row->total_pendapatan / max($row->total_transaksi, 1), 0, ',', '.'),
                ]);
            }

            public function headings(): array {
                return ['Tahun', 'Bulan', 'Total Pendapatan (Rp)', 'Total Diskon (Rp)', 'Total Transaksi', 'Rata-rata / Transaksi (Rp)'];
            }

            public function title(): string {
                return 'Laporan Pendapatan ' . ($this->year ?? 'Semua');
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
                return [
                    'A' => 10,
                    'B' => 15,
                    'C' => 25,
                    'D' => 20,
                    'E' => 18,
                    'F' => 25,
                ];
            }

            public static function afterSheet(\Maatwebsite\Excel\Events\AfterSheet $event) {
                $sheet     = $event->sheet->getDelegate();
                $lastRow   = $sheet->getHighestRow();

                // Baris total
                $totalRow = $lastRow + 1;
                $sheet->setCellValue('A' . $totalRow, 'TOTAL');
                $sheet->mergeCells('A' . $totalRow . ':B' . $totalRow);
                $sheet->getStyle('A' . $totalRow . ':F' . $totalRow)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FFF0F8']],
                ]);

                // Border semua data
                $sheet->getStyle('A1:F' . $totalRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color'       => ['rgb' => 'E2E8F0'],
                        ],
                    ],
                ]);

                // Tambah header klinik di atas
                $sheet->insertNewRowBefore(1, 3);
                $sheet->setCellValue('A1', 'GlowCare Clinic');
                $sheet->setCellValue('A2', 'Laporan Pendapatan Bulanan');
                $sheet->setCellValue('A3', 'Dicetak: ' . now()->format('d M Y H:i'));
                $sheet->mergeCells('A1:F1');
                $sheet->mergeCells('A2:F2');
                $sheet->mergeCells('A3:F3');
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