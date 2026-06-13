<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Cabang - GlowCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f6f7fb; }

        .sidebar {
            width: 240px; background: white;
            border-right: 1px solid #edf2f7;
            position: fixed; left: 0; top: 0; bottom: 0;
            padding: 24px 16px;
            display: flex; flex-direction: column; justify-content: space-between;
            z-index: 100;
        }
        .logo { font-size: 22px; font-weight: 800; color: #ff4da0; margin-bottom: 32px; padding: 0 8px; }
        .nav-item {
            display: block; padding: 12px 16px; border-radius: 14px;
            text-decoration: none; font-size: 14px; font-weight: 500;
            color: #475569; margin-bottom: 4px; transition: 0.2s;
        }
        .nav-item:hover { background: #fff1f7; color: #ff2d8d; }
        .nav-item.active { background: #fff1f7; color: #ff2d8d; font-weight: 700; }
        .logout-btn {
            width: 100%; background: #ff2d8d; color: white;
            border: none; padding: 14px; border-radius: 14px;
            font-size: 14px; font-weight: 700; cursor: pointer;
        }

        .main-wrapper { margin-left: 240px; padding: 28px; min-height: 100vh; }

        .card { background: white; border-radius: 20px; border: 1px solid #edf2f7; box-shadow: 0 2px 10px rgba(15,23,42,0.03); }
        .card-pad { padding: 24px; }

        .kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .kpi-title { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .kpi-value { font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 6px; }
        .kpi-desc  { font-size: 12px; font-weight: 600; margin-top: 4px; }
        .kpi-icon  { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; }

        .section-title { font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }

        .tbl { width: 100%; border-collapse: collapse; }
        .tbl th { padding: 12px 16px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; background: #fff5fa; }
        .tbl td { padding: 12px 16px; font-size: 13px; border-top: 1px solid #f1f5f9; }

        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 18px; border-radius: 12px; border: none;
            font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none;
            transition: 0.2s;
        }
        .btn-pink  { background: #ff4fa3; color: white; }
        .btn-green { background: #10b981; color: white; }
        .btn-pink:hover  { background: #e91e7a; }
        .btn-green:hover { background: #059669; }

        .insight-item { font-size: 13px; color: #475569; padding: 8px 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: flex-start; gap: 8px; }
        .insight-item:last-child { border-bottom: none; }
        .insight-dot { width: 6px; height: 6px; border-radius: 50%; background: #ff4fa3; margin-top: 6px; flex-shrink: 0; }
    </style>
</head>
<body>
<div style="display:flex;">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="logo">GlowCare</div>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="nav-item">
                    <i data-lucide="home" style="width:16px;height:16px;display:inline;margin-right:8px;"></i>
                    Dashboard Cabang
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-item active">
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

    <!-- MAIN -->
    <main class="main-wrapper">

        <!-- HEADER -->
        <div style="margin-bottom:24px;">
            <h1 style="font-size:28px; font-weight:800; color:#0f172a;">Laporan Pendapatan</h1>
            <p style="color:#94a3b8; margin-top:4px;">{{ $branch->branch_name ?? 'Cabang' }} · Ringkasan pendapatan per periode</p>
        </div>

        <!-- FILTER -->
        <form method="GET" style="display:flex; align-items:flex-end; gap:12px; margin-bottom:24px;">
            <div>
                <label style="font-size:12px; font-weight:600; color:#64748b; display:block; margin-bottom:6px;">Tahun</label>
                <select name="year" style="border:1px solid #e2e8f0; border-radius:12px; padding:10px 16px; font-size:14px; background:white; min-width:140px;">
                    <option value="">Semua Tahun</option>
                    @foreach($yearList as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-pink">
                <i data-lucide="filter" style="width:14px;height:14px;"></i> Filter
            </button>
            <a href="{{ route('admin.reports') }}" class="btn" style="background:#f1f5f9; color:#475569;">Reset</a>
            <div style="margin-left:auto; display:flex; gap:8px;">
                <!-- <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-pink">
                    <i data-lucide="file" style="width:14px;height:14px;"></i> Export PDF
                </a> -->
                <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn btn-green">
                    <i data-lucide="table" style="width:14px;height:14px;"></i> Export Excel
                </a>
            </div>
        </form>

        <!-- KPI -->
        <div class="kpi-grid">
            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Pendapatan</div>
                        <div class="kpi-value">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
                        <div class="kpi-desc" style="color:#ff2d8d;">Periode terpilih</div>
                    </div>
                    <div class="kpi-icon" style="background:#ff4da0;"><i data-lucide="wallet"></i></div>
                </div>
            </div>
            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Diskon</div>
                        <div class="kpi-value">Rp {{ number_format($totalDiskon,0,',','.') }}</div>
                        <div class="kpi-desc" style="color:#f59e0b;">{{ $diskonPersen }}% dari pendapatan</div>
                    </div>
                    <div class="kpi-icon" style="background:#f59e0b;"><i data-lucide="badge-percent"></i></div>
                </div>
            </div>
            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Total Transaksi</div>
                        <div class="kpi-value">{{ number_format($totalTransaksi) }}</div>
                        <div class="kpi-desc" style="color:#3b82f6;">Rata-rata {{ $reportRevenue->count() > 0 ? round($totalTransaksi/$reportRevenue->count()) : 0 }} / bulan</div>
                    </div>
                    <div class="kpi-icon" style="background:#3b82f6;"><i data-lucide="shopping-cart"></i></div>
                </div>
            </div>
            <div class="card card-pad">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="kpi-title">Rata-rata / Transaksi</div>
                        <div class="kpi-value">Rp {{ number_format($avgPerTransaksi,0,',','.') }}</div>
                        <div class="kpi-desc" style="color:#10b981;">Nilai rata-rata</div>
                    </div>
                    <div class="kpi-icon" style="background:#10b981;"><i data-lucide="trending-up"></i></div>
                </div>
            </div>
        </div>

        <!-- TABEL + INSIGHT -->
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">

            <!-- TABEL BULANAN -->
            <div class="card card-pad">
                <div class="section-title">Laporan Pendapatan Bulanan</div>
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Tahun</th>
                            <th style="text-align:left;">Bulan</th>
                            <th style="text-align:right;">Pendapatan</th>
                            <th style="text-align:right;">Diskon</th>
                            <th style="text-align:center;">Transaksi</th>
                            <th style="text-align:right;">Avg/Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportRevenue as $row)
                        <tr>
                            <td style="color:#64748b;">{{ $row->tahun }}</td>
                            <td style="font-weight:600; color:#1e293b;">{{ $row->nama_bulan }}</td>
                            <td style="font-weight:700; color:#ff4fa3; text-align:right;">Rp {{ number_format($row->total_pendapatan,0,',','.') }}</td>
                            <td style="color:#f59e0b; text-align:right;">Rp {{ number_format($row->total_diskon,0,',','.') }}</td>
                            <td style="text-align:center; color:#3b82f6; font-weight:600;">{{ number_format($row->total_transaksi) }}</td>
                            <td style="text-align:right; color:#64748b;">Rp {{ number_format($row->avg_transaksi,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#fff5fa;">
                            <td colspan="2" style="padding:12px 16px; font-weight:700; color:#0f172a;">Total</td>
                            <td style="padding:12px 16px; font-weight:700; color:#ff4fa3; text-align:right;">Rp {{ number_format($totalPendapatan,0,',','.') }}</td>
                            <td style="padding:12px 16px; font-weight:700; color:#f59e0b; text-align:right;">Rp {{ number_format($totalDiskon,0,',','.') }}</td>
                            <td style="padding:12px 16px; font-weight:700; color:#3b82f6; text-align:center;">{{ number_format($totalTransaksi) }}</td>
                            <td style="padding:12px 16px; text-align:right;">—</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- INSIGHT + TOP 5 -->
            <div style="display:flex; flex-direction:column; gap:20px;">

                <!-- TOP 5 BULAN -->
                <div class="card card-pad">
                    <div class="section-title" style="font-size:15px;">🏆 Top 5 Bulan Tertinggi</div>
                    @foreach($top5Bulan as $i => $row)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:13px; font-weight:600; color:#1e293b;">{{ $i+1 }}. {{ $row->nama_bulan }} {{ $row->tahun }}</span>
                        <span style="font-size:13px; font-weight:700; color:#ff4fa3;">Rp {{ number_format($row->total_pendapatan,0,',','.') }}</span>
                    </div>
                    @endforeach
                </div>

                <!-- INSIGHT -->
                <div class="card card-pad">
                    <div class="section-title" style="font-size:15px;">💡 Insight</div>
                    @if($bulanTertinggi)
                    <div class="insight-item">
                        <div class="insight-dot"></div>
                        <span>Pendapatan tertinggi pada <strong>{{ $bulanTertinggi->nama_bulan }} {{ $bulanTertinggi->tahun }}</strong> sebesar Rp {{ number_format($bulanTertinggi->total_pendapatan,0,',','.') }}</span>
                    </div>
                    @endif
                    @if($bulanTerendah)
                    <div class="insight-item">
                        <div class="insight-dot"></div>
                        <span>Pendapatan terendah pada <strong>{{ $bulanTerendah->nama_bulan }} {{ $bulanTerendah->tahun }}</strong> sebesar Rp {{ number_format($bulanTerendah->total_pendapatan,0,',','.') }}</span>
                    </div>
                    @endif
                    <div class="insight-item">
                        <div class="insight-dot"></div>
                        <span>Rata-rata pendapatan per bulan: <strong>Rp {{ number_format($avgBulanan,0,',','.') }}</strong></span>
                    </div>
                    <div class="insight-item">
                        <div class="insight-dot"></div>
                        <span>Rata-rata diskon: <strong>{{ $diskonPersen }}%</strong> dari pendapatan</span>
                    </div>
                    <div class="insight-item">
                        <div class="insight-dot"></div>
                        <span>Total periode laporan: <strong>{{ $reportRevenue->count() }} bulan</strong></span>
                    </div>
                </div>

            </div>
        </div>

    </main>
</div>

<script>lucide.createIcons();</script>
</body>
</html>