@extends('layouts.app')

@section('content')

<style>

.card-dashboard{
    background:white;
    border-radius:24px;
    border:1px solid #edf2f7;
    box-shadow:0 2px 10px rgba(15,23,42,0.03);
    width: 100%;
    max-width:100%;
}

.small-analytics-grid{
    display:grid;
    grid-template-columns: 1.2fr 1.8fr 1.5fr;
    gap:20px;
    width:100%;
    margin-top:20px;
}

.small-card{
    padding:20px;
    width:100%;
    min-height:320px;
}

.branch-income-list{
    display:flex;
    flex-direction:column;
    gap:10px;
    margin-top:15px;
}

.income-item{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    font-weight:600;
    color:#1f2937;
}

.progress-line{ height:6px; border-radius:20px; }
.pink   { background:#ff4fa3; }
.green  { background:#10b981; }
.blue   { background:#3b82f6; }
.orange { background:#f59e0b; }
.purple { background:#8b5cf6; }

.filter-group-full{
    display:flex;
    flex-direction:column;
    gap:8px;
    margin-bottom:16px;
    width:100%;
}
.filter-group-full label{ font-size:14px; font-weight:600; color:#64748b; }
.filter-group-full select{
    width:100%; height:54px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:0 16px;
    font-size:16px;
    background:white;
}

.kpi-card { padding:20px; }
.kpi-icon{
    width:58px; height:58px;
    border-radius:18px;
    display:flex; align-items:center; justify-content:center;
    color:white;
}
.kpi-title{ font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase; }
.kpi-value{ font-size:18px; font-weight:800; color:#0f172a; margin-top:8px; }
.kpi-desc{ font-size:13px; font-weight:600; margin-top:8px; }
.chart-card { padding:20px; }
.chart-title{ font-size:20px; font-weight:700; color:#0f172a; margin-bottom:20px; }

</style>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<form method="GET" id="filterForm">
    <div class="filter-group-full">
        <label>Cabang:</label>
        <select name="branch" onchange="this.form.submit()">
            <option value="">Semua Cabang</option>
            @foreach($branchList as $branch)
                <option value="{{ $branch->id_dim_cabang }}"
                    {{ request('branch') == $branch->id_dim_cabang ? 'selected' : '' }}>
                    {{ $branch->nama_cabang }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="filter-group-full">
        <label>Kategori:</label>
        <select name="category" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categoryList as $cat)
                <option value="{{ $cat->category_name }}"
                    {{ request('category') == $cat->category_name ? 'selected' : '' }}>
                    {{ $cat->category_name }}
                </option>
            @endforeach
        </select>
    </div>
</form>

<!-- KPI -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:22px;">

    <div class="card-dashboard kpi-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div class="kpi-title">TOTAL PENDAPATAN</div>
                <div class="kpi-value">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
                <div class="kpi-desc" style="color:#ff2d8d;">{{ $periodText }}</div>
            </div>
            <div class="kpi-icon" style="background:#ff4da0;"><i data-lucide="wallet"></i></div>
        </div>
    </div>

    <div class="card-dashboard kpi-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div class="kpi-title">TOTAL CUSTOMER</div>
                <div class="kpi-value">{{ number_format($totalCustomers) }}</div>
                <div class="kpi-desc" style="color:#10b981;">Customer bertransaksi</div>
            </div>
            <div class="kpi-icon" style="background:#10b981;"><i data-lucide="users"></i></div>
        </div>
    </div>

    <div class="card-dashboard kpi-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div class="kpi-title">TOTAL TRANSAKSI</div>
                <div class="kpi-value">{{ number_format($totalTransactions) }}</div>
                <div class="kpi-desc" style="color:#3b82f6;">Avg {{ $avgVisit }} transaksi/customer</div>
            </div>
            <div class="kpi-icon" style="background:#3b82f6;"><i data-lucide="shopping-cart"></i></div>
        </div>
    </div>

    <div class="card-dashboard kpi-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div class="kpi-title">TOTAL DISKON</div>
                <div class="kpi-value">Rp {{ number_format($totalDiscount,0,',','.') }}</div>
                <div class="kpi-desc" style="color:#f59e0b;">{{ $discountPercent }}% dari pendapatan</div>
            </div>
            <div class="kpi-icon" style="background:#f59e0b;"><i data-lucide="badge-percent"></i></div>
        </div>
    </div>

</div>

<!-- CHART ATAS -->
<div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">
<div class="card-dashboard chart-card">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

        <div class="chart-title" style="margin-bottom:0;">
            Tren Pendapatan Bulanan
        </div>

        <form method="GET">
            <input type="hidden" name="branch" value="{{ request('branch') }}">
            <input type="hidden" name="category" value="{{ request('category') }}">

            <select name="year"
                    onchange="this.form.submit()"
                    style="
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        padding:8px 12px;
                        font-size:14px;
                    ">
                @foreach($yearList as $year)
                    <option value="{{ $year }}"
                        {{ request('year',$selectedYear) == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </form>

    </div>

    <div id="revenueChart"></div>

</div>
    <div class="card-dashboard chart-card">
        <div class="chart-title">Distribusi Kategori Treatment</div>
        <div id="branchChart"></div>
    </div>
</div>

@php
    $dayOrder = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    $dayShort = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];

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

    $paymentData   = [];
    $paymentLabels = [];
    foreach ($payments as $p) {
        $paymentLabels[] = $p->payment_method;
        $paymentData[]   = $p->total;
    }

    $maxRevenue = $branches->max('revenue') ?: 1;
    $colors     = ['pink','green','blue','orange','purple'];

    $chartSeries = [];
    foreach ($branchList as $branch) {
        $namaCabang = $branch->nama_cabang;
        $data = [];
        for ($b = 1; $b <= 12; $b++) {
            $data[] = $chartData[$namaCabang][$b] ?? 0;
        }
        $chartSeries[] = ['name' => str_replace('GlowCare ', '', $namaCabang), 'data' => $data];
    }
@endphp

<!-- SMALL ANALYTICS GRID -->
<div class="small-analytics-grid">

    <div class="card-dashboard small-card">
        <div class="chart-title">Pendapatan per Cabang</div>
        <div class="branch-income-list">
            @foreach($branches as $index => $branch)
                @php
                    $pct   = round(($branch->revenue / $maxRevenue) * 100);
                    $color = $colors[$index % count($colors)];

                    $revenueJt = number_format($branch->revenue / 1000000, 1, ',', '.');
                @endphp
                <div class="income-item">
                    <span>{{ str_replace('GlowCare ', '', $branch->branch_name) }}</span>
                    <span>Rp {{ $revenueJt }} jt</span>
                </div>
                <div style="background:#f1f5f9; border-radius:20px; height:6px; width:100%;">
                    <div class="progress-line {{ $color }}"
                         style="width:{{ $pct }}%; height:6px; border-radius:20px; transition:width .6s ease;">
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card-dashboard small-card">
        <div class="chart-title">Aktivitas per Hari</div>
        <div id="activityChart"></div>
    </div>

    <div class="card-dashboard small-card">
        <div class="chart-title">Metode Pembayaran</div>
        <div id="paymentChart"></div>
    </div>

</div>

<!-- BOTTOM GRID -->
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:20px;">

    <div class="card-dashboard" style="padding:20px;">
        <div class="chart-title">Top 5 Customer</div>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="font-size:12px; color:#94a3b8; font-weight:700; text-transform:uppercase;">
                    <th style="padding:8px 0; text-align:left;">#</th>
                    <th style="padding:8px 0; text-align:left;">Nama</th>
                    <th style="padding:8px 0; text-align:right;">Total Belanja</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topCustomers as $index => $customer)
                <tr style="border-top:1px solid #f1f5f9;">
                    <td style="padding:10px 0; font-size:14px; font-weight:700; color:#cbd5e1;">{{ $index + 1 }}</td>
                    <td style="padding:10px 0; font-size:14px; font-weight:600; color:#1e293b;">{{ $customer->customer_name }}</td>
                    <td style="padding:10px 0; font-size:14px; font-weight:700; color:#ff4fa3; text-align:right;">
                        Rp {{ number_format($customer->total_spent, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-dashboard" style="padding:20px;">
        <div class="chart-title">Top 5 Treatment</div>
        <div id="treatmentPerformance"></div>
    </div>

</div>

<!-- PERFORMA PER CABANG -->
<div class="card-dashboard" style="padding:24px; margin-top:20px;">

    <div class="chart-title">Performa per Cabang</div>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#fff5fa;">
                <th style="padding:12px 16px; text-align:left;   font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Cabang</th>
                <th style="padding:12px 16px; text-align:center; font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Total Transaksi</th>
                <th style="padding:12px 16px; text-align:center; font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Total Customer</th>
                <th style="padding:12px 16px; text-align:right;  font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Total Revenue</th>
                <th style="padding:12px 16px; text-align:right;  font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Avg per Transaksi</th>
                <th style="padding:12px 16px; text-align:right;  font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Total Diskon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($branchPerformance as $index => $branch)
            <tr style="border-top:1px solid #f1f5f9; {{ $index === 0 ? 'background:#fffbfe;' : '' }}">
                <td style="padding:14px 16px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="
                            width:26px; height:26px; border-radius:50%;
                            background:{{ $index === 0 ? '#ff4fa3' : ($index === 1 ? '#f59e0b' : ($index === 2 ? '#10b981' : '#e2e8f0')) }};
                            color:{{ $index <= 2 ? 'white' : '#94a3b8' }};
                            font-size:12px; font-weight:700;
                            display:flex; align-items:center; justify-content:center;">
                            {{ $index + 1 }}
                        </span>
                        <span style="font-size:14px; font-weight:600; color:#1e293b;">
                            {{ str_replace('GlowCare ', '', $branch->branch_name) }}
                        </span>
                    </div>
                </td>
                <td style="padding:14px 16px; text-align:center; font-size:14px; font-weight:600; color:#1e293b;">
                    {{ number_format($branch->total_transaksi) }}
                </td>
                <td style="padding:14px 16px; text-align:center; font-size:14px; font-weight:600; color:#1e293b;">
                    {{ number_format($branch->total_customer) }}
                </td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:700; color:#ff4fa3;">
                    Rp {{ number_format($branch->total_revenue, 0, ',', '.') }}
                </td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:600; color:#1e293b;">
                    Rp {{ number_format($branch->avg_transaksi, 0, ',', '.') }}
                </td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:600; color:#f59e0b;">
                    Rp {{ number_format($branch->total_diskon, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="border-top:2px solid #f1f5f9; background:#f8fafc;">
                <td style="padding:14px 16px; font-size:14px; font-weight:700; color:#0f172a;">Total</td>
                <td style="padding:14px 16px; text-align:center; font-size:14px; font-weight:700; color:#0f172a;">
                    {{ number_format($branchPerformance->sum('total_transaksi')) }}
                </td>
                <td style="padding:14px 16px; text-align:center; font-size:14px; font-weight:700; color:#0f172a;">—</td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:700; color:#ff4fa3;">
                    Rp {{ number_format($branchPerformance->sum('total_revenue'), 0, ',', '.') }}
                </td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:700; color:#0f172a;">—</td>
                <td style="padding:14px 16px; text-align:right; font-size:14px; font-weight:700; color:#f59e0b;">
                    Rp {{ number_format($branchPerformance->sum('total_diskon'), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

</div>

<script>
lucide.createIcons();
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Chart tren bulanan — dinamis dari branchList, tidak hardcode nama cabang
    var chartSeries = @json($chartSeries);
    var branchColors = ['#ff4fa3','#10b981','#f59e0b','#3b82f6','#8b5cf6'];

    new ApexCharts(document.querySelector("#revenueChart"), {
        chart: { type: 'line', height: 350, toolbar: { show: false } },
        series: chartSeries,
        xaxis: { categories: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'] },
        stroke: { curve: 'smooth', width: 3 },
        colors: branchColors,
        markers: { size: 4 },
        grid: { borderColor: '#f1f1f1' },
        dataLabels: { enabled: false },
        legend: { position: 'bottom' },
        yaxis: { labels: { formatter: val => val.toFixed(0) + ' jt' } }
    }).render();

    new ApexCharts(document.querySelector("#branchChart"), {
        chart: { type: 'donut', height: 320 },
        series: @json($categories->pluck('total')),
        labels: @json($categories->pluck('category_name')),
        colors: ['#10b981','#3b82f6','#ff4fa3','#f59e0b','#8b5cf6'],
        legend: { position: 'right' },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Transaksi',
                            formatter: function () {
                                let total = {{ $categories->sum('total') }};
                                return total.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        }
    }).render();

    new ApexCharts(document.querySelector("#activityChart"), {
        chart: { type: 'bar', height: 230, toolbar: { show: false } },
        series: [{ name: 'Transaksi', data: @json($activityData) }],
        xaxis: { categories: @json($activityLabels), labels: { style: { fontSize: '12px', fontWeight: 600 } } },
        yaxis: { labels: { show: false } },
        colors: ['#f472b6'],
        dataLabels: { enabled: false },
        plotOptions: { bar: { borderRadius: 6, columnWidth: '55%', distributed: true } },
        legend: { show: false },
        grid: { borderColor: '#f8fafc', strokeDashArray: 3 },
        tooltip: { y: { formatter: val => val + ' transaksi' } }
    }).render();

    new ApexCharts(document.querySelector("#paymentChart"), {
        chart: { type: 'pie', height: 230 },
        series: @json($paymentData),
        labels: @json($paymentLabels),
        colors: ['#ff4fa3','#f59e0b','#3b82f6'],
        legend: { position: 'bottom', fontSize: '13px' },
        dataLabels: { enabled: true, formatter: val => val.toFixed(1) + '%' },
        stroke: { width: 2, colors: ['#fff'] },
        tooltip: { y: { formatter: val => val + ' transaksi' } }
    }).render();

    new ApexCharts(document.querySelector("#treatmentPerformance"), {
        chart: { type: 'bar', height: 260, toolbar: { show: false } },
        plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '60%', distributed: true } },
        series: [{ name: 'Qty', data: @json($topTreatments->pluck('total')) }],
        xaxis: { categories: @json($topTreatments->pluck('treatment_name')), labels: { style: { fontSize: '12px' } } },
        colors: ['#ff4fa3','#f472b6','#fb7185','#f43f5e','#fda4af'],
        legend: { show: false },
        dataLabels: { enabled: true, offsetX: -6, style: { fontSize: '12px', colors: ['#fff'] } },
        grid: { borderColor: '#f8fafc' },
        tooltip: { y: { formatter: val => val + ' kali' } }
    }).render();

});
</script>
<script>
@if(session('success'))
    setTimeout(() => location.reload(), 180000); // auto refresh 3 menit
@endif
</script>
@endsection