<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RevenueReportExport implements
    FromCollection, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
{
    protected $year;

    public function __construct($year = null)
    {
        $this->year = $year;
    }

    public function collection()
    {
        return DB::table(DB::raw("
                (SELECT id_transaksi, id_waktu,
                    MAX(grand_total) AS grand_total,
                    MAX(diskon) AS diskon
                FROM fact_transaksi
                GROUP BY id_transaksi, id_waktu) ft
            "))
            ->join('dim_waktu', 'ft.id_waktu', '=', 'dim_waktu.id_waktu')
            ->when($this->year, fn($q) => $q->where('dim_waktu.tahun', $this->year))
            ->select(
                'dim_waktu.tahun', 'dim_waktu.bulan', 'dim_waktu.nama_bulan',
                DB::raw('SUM(ft.grand_total) as total_pendapatan'),
                DB::raw('SUM(ft.diskon) as total_diskon'),
                DB::raw('COUNT(ft.id_transaksi) as total_transaksi')
            )
            ->groupBy('dim_waktu.tahun', 'dim_waktu.bulan', 'dim_waktu.nama_bulan')
            ->orderBy('dim_waktu.tahun')->orderBy('dim_waktu.bulan')
            ->get();
    }

    public function headings(): array
    {
        return ['Tahun', 'Bulan', 'Total Pendapatan (Rp)',
                'Total Diskon (Rp)', 'Total Transaksi', 'Rata-rata / Transaksi (Rp)'];
    }

    public function map($row): array
    {
        return [
            $row->tahun,
            $row->nama_bulan,
            $row->total_pendapatan,
            $row->total_diskon,
            $row->total_transaksi,
            $row->total_transaksi > 0 ? round($row->total_pendapatan / $row->total_transaksi) : 0,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $last = $sheet->getHighestRow();
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8445A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle("C2:D{$last}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("F2:F{$last}")->getNumberFormat()->setFormatCode('#,##0');
        return [];
    }

    public function title(): string
    {
        return 'Laporan Pendapatan' . ($this->year ? ' ' . $this->year : '');
    }
} 
