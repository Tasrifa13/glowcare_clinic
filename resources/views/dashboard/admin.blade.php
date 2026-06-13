<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Cabang - GlowCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f6f7fb; margin: 0; padding: 0;  }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: white;
            border-right: 1px solid #edf2f7;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 100;
        }
        .logo { font-size: 22px; font-weight: 800; color: #ff4da0; margin-bottom: 32px; padding: 0 8px; }
        .nav-item {
            display: block;
            padding: 12px 16px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 4px;
            transition: 0.2s;
        }
        .nav-item:hover { background: #fff1f7; color: #ff2d8d; }
        .nav-item.active { background: #fff1f7; color: #ff2d8d; font-weight: 700; }
        .logout-btn {
            width: 100%;
            background: #ff2d8d;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }
        .logout-btn:hover { background: #e91e7a; }

        /* MAIN */
        .main-wrapper {
            margin-left: 240px; 
    padding: 28px;
    width: calc(100% - 240px);
    min-height: 100vh;}

        /* CARDS */
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #edf2f7;
            box-shadow: 0 2px 10px rgba(15,23,42,0.03);
        }
        .card-pad { padding: 20px; }

        /* KPI */
        .kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 20px; }
        .kpi-title { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
        .kpi-value { font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 6px; }
        .kpi-desc  { font-size: 12px; font-weight: 600; margin-top: 4px; }
        .kpi-icon  {
            width: 52px; height: 52px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: white; flex-shrink: 0;
        }

        /* CHART TITLE */
        .chart-title { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }

        /* TABLE */
        .tbl { width: 100%; border-collapse: collapse; }
        .tbl th { padding: 8px 0; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .tbl td { padding: 10px 0; font-size: 13px; border-top: 1px solid #f1f5f9; }

        /* BADGE */
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-paid    { background: #dcfce7; color: #16a34a; }
        .badge-pending { background: #fef9c3; color: #ca8a04; }
    </style>
</head>
<body>

<div style="display:flex;">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="logo">GlowCare</div>
            <nav>
                <a href="#" class="nav-item active">
                    <i data-lucide="home" style="width:16px;height:16px;display:inline;margin-right:8px;"></i>
                    Dashboard Cabang
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-item">
    <i data-lucide="file-text" style="width:16px;height:16px;display:inline;margin-right:8px;"></i>
    Laporan
</a>
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-wrapper">

        <!-- HEADER BANNER -->
        <div style="
            background: linear-gradient(135deg, #ff4fa3 0%, #ff2d8d 100%);
            border-radius: 20px;
            padding: 24px 28px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
        ">
            <div>
                <div style="font-size:12px; font-weight:600; opacity:0.8; margin-bottom:4px;">ADMIN CABANG</div>
                <div style="font-size:26px; font-weight:800;">{{ $branch->branch_name ?? 'GlowCare' }}</div>
                <div style="font-size:13px; opacity:0.8; margin-top:4px;">
                    {{ $branch->city ?? '' }} &nbsp;·&nbsp; Selamat datang, {{ $user->name }}
                </div>
            </div>
            <div style="
                width:64px; height:64px;
                background:rgba(255,255,255,0.2);
                border-radius:18px;
                display:flex; align-items:center; justify-content:center;
            ">
                <i data-lucide="building-2" style="width:32px;height:32px;"></i>
            </div>
        </div>

        <!-- KPI -->
        <div class="kpi-grid">

            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Pendapatan</div>
                        <div class="kpi-value">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
                        <div class="kpi-desc" style="color:#ff2d8d;">Transaksi lunas</div>
                    </div>
                    <div class="kpi-icon" style="background:#ff4da0;"><i data-lucide="wallet"></i></div>
                </div>
            </div>

            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Transaksi</div>
                        <div class="kpi-value">{{ number_format($totalTransactions) }}</div>
                        <div class="kpi-desc" style="color:#3b82f6;">Semua transaksi</div>
                    </div>
                    <div class="kpi-icon" style="background:#3b82f6;"><i data-lucide="shopping-cart"></i></div>
                </div>
            </div>

            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Customer</div>
                        <div class="kpi-value">{{ number_format($totalCustomers) }}</div>
                        <div class="kpi-desc" style="color:#10b981;">Unique customers</div>
                    </div>
                    <div class="kpi-icon" style="background:#10b981;"><i data-lucide="users"></i></div>
                </div>
            </div>

            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Diskon</div>
                        <div class="kpi-value">Rp {{ number_format($totalDiscount,0,',','.') }}</div>
                        <div class="kpi-desc" style="color:#f59e0b;">Potongan harga</div>
                    </div>
                    <div class="kpi-icon" style="background:#f59e0b;"><i data-lucide="badge-percent"></i></div>
                </div>
            </div>

        </div>

        <!-- CHART BARIS 1 -->
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:18px; margin-bottom:18px;">

            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <div class="chart-title" style="margin-bottom:0;">Tren Pendapatan Bulanan</div>
                    <select onchange="window.location.href='{{ request()->url() }}?year='+this.value" style="
                        border: 1px solid #e2e8f0;
                        border-radius: 10px;
                        padding: 6px 12px;
                        font-size: 13px;
                        font-weight: 600;
                        color: #475569;
                        background: #fff;
                        cursor: pointer;
                    ">
                        @foreach($availableYears as $y)
                            <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="lineChart"></div>
            </div>

            <div class="card card-pad">
                <div class="chart-title">Metode Pembayaran</div>
                <div id="paymentChart"></div>
            </div>

        </div>

        <!-- CHART BARIS 2 -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:18px;">

            <div class="card card-pad">
                <div class="chart-title">Aktivitas per Hari</div>
                <div id="activityChart"></div>
            </div>

            <div class="card card-pad">
                <div class="chart-title">Top 5 Treatment</div>
                <div id="treatmentChart"></div>
            </div>

        </div>

        <!-- BARIS 3 -->
        <div style="display:grid; grid-template-columns:1fr 1.6fr; gap:18px; margin-bottom:18px;">

            <!-- TOP 5 CUSTOMER -->
            <div class="card card-pad">
                <div class="chart-title">Top 5 Customer</div>
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="text-align:left;">#</th>
                            <th style="text-align:left;">Nama</th>
                            <th style="text-align:center;">Kunjungan</th>
                            <th style="text-align:right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topCustomers as $i => $customer)
                        <tr>
                            <td style="font-weight:700; color:#cbd5e1;">{{ $i+1 }}</td>
                            <td style="font-weight:600; color:#1e293b;">{{ $customer->customer_name }}</td>
                            <td style="color:#64748b; text-align:center;">{{ $customer->total_kunjungan }}x</td>
                            <td style="font-weight:700; color:#ff4fa3; text-align:right;">
                                Rp {{ number_format($customer->total_spent,0,',','.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- TRANSAKSI TERBARU -->
            <div class="card card-pad">
                <div class="chart-title">Transaksi Terbaru</div>
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Kode</th>
                            <th style="text-align:left;">Customer</th>
                            <th style="text-align:left;">Tanggal</th>
                            <th style="text-align:left;">Metode</th>
                            <th style="text-align:right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $trx)
                        <tr>
                            <td style="font-weight:700; color:#64748b; font-size:12px;">{{ $trx->transaction_code }}</td>
                            <td style="font-weight:600; color:#1e293b;">{{ $trx->customer_name }}</td>
                            <td style="color:#64748b; font-size:12px;">
                                {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}
                            </td>
                            <td style="color:#64748b; font-size:12px; text-transform:capitalize;">{{ $trx->payment_method }}</td>
                            <td style="font-weight:700; color:#0f172a; text-align:right;">
                                Rp {{ number_format($trx->grand_total,0,',','.') }}
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </main>
</div>

<script>
lucide.createIcons();

document.addEventListener("DOMContentLoaded", function () {

    new ApexCharts(document.querySelector("#lineChart"), {
        chart: { type: 'area', height: 260, toolbar: { show: false } },
        series: [{ name: 'Pendapatan', data: @json(array_values($chartMonthly)) }],
        xaxis: { categories: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'] },
        stroke: { curve: 'smooth', width: 3 },
        colors: ['#ff4fa3'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f1f5f9' },
        yaxis: { labels: { formatter: val => val.toFixed(0) + ' jt' } },
        tooltip: { y: { formatter: val => 'Rp ' + val + ' jt' } }
    }).render();

    new ApexCharts(document.querySelector("#paymentChart"), {
        chart: { type: 'pie', height: 260 },
        series: @json($paymentData),
        labels: @json($paymentLabels),
        colors: ['#ff4fa3','#f59e0b','#3b82f6'],
        legend: { position: 'bottom', fontSize: '12px' },
        dataLabels: { enabled: true, formatter: val => val.toFixed(1) + '%' },
        stroke: { width: 2, colors: ['#fff'] },
        tooltip: { y: { formatter: val => val + ' transaksi' } }
    }).render();

    new ApexCharts(document.querySelector("#activityChart"), {
        chart: { type: 'bar', height: 240, toolbar: { show: false } },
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

    new ApexCharts(document.querySelector("#treatmentChart"), {
        chart: { type: 'bar', height: 240, toolbar: { show: false } },
        plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '60%', distributed: true } },
        series: [{ name: 'Qty', data: @json($topTreatments->pluck('total_qty')) }],
        xaxis: { categories: @json($topTreatments->pluck('treatment_name')), labels: { style: { fontSize: '12px' } } },
        colors: ['#ff4fa3','#f472b6','#fb7185','#f43f5e','#fda4af'],
        legend: { show: false },
        dataLabels: { enabled: true, offsetX: -6, style: { fontSize: '12px', colors: ['#fff'] } },
        grid: { borderColor: '#f8fafc' },
        tooltip: { y: { formatter: val => val + ' kali' } }
    }).render();

});
</script>

</body>
</html>