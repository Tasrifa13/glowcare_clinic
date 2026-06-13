@extends('layouts.app')

@section('content')

<div class="p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Report Pendapatan</h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan pendapatan klinik berdasarkan periode</p>
        </div>
        <div class="text-sm text-gray-500 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            {{ \Carbon\Carbon::now()->format('d M Y') }}
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white shadow-sm rounded-xl p-4 mb-6 border border-gray-100">
        <form method="GET">
            <div class="flex flex-wrap gap-3 items-end">

                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs text-gray-500 mb-1">Tahun</label>
                    <select name="year" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="">Semua Tahun</option>
                        @foreach($yearList as $item)
                            <option value="{{ $item }}" {{ request('year') == $item ? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs text-gray-500 mb-1">Cabang</label>
                    <select name="branch" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="">Semua Cabang</option>
                        @foreach($branchList ?? [] as $branch)
                            <option value="{{ $branch->id_dim_cabang }}" {{ request('branch') == $branch->id_dim_cabang ? 'selected' : '' }}>
                                {{ $branch->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs text-gray-500 mb-1">Kategori Treatment</label>
                    <select name="category" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="">Semua Kategori</option>
                        @foreach($categoryList ?? [] as $cat)
                            <option value="{{ $cat->category_name }}" {{ request('category') == $cat->category_name ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex items-center gap-2 bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                        Filter
                    </button>
                    <a href="{{ request()->url() }}" class="flex items-center gap-2 border border-gray-200 text-gray-500 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="w-9 h-9 rounded-full bg-green-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-xs text-gray-400 uppercase tracking-wide">Total Pendapatan</p>
            <h3 class="text-lg font-semibold text-green-600 mt-1">
                Rp {{ number_format($reportRevenue->sum('total_pendapatan'), 0, ',', '.') }}
            </h3>
            <p class="text-xs text-green-500 mt-1">+8,21% periode sebelumnya</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="w-9 h-9 rounded-full bg-pink-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <p class="text-xs text-gray-400 uppercase tracking-wide">Total Diskon</p>
            <h3 class="text-lg font-semibold text-pink-500 mt-1">
                Rp {{ number_format($reportRevenue->sum('total_diskon'), 0, ',', '.') }}
            </h3>
            @php $discPct = $reportRevenue->sum('total_pendapatan') > 0 ? round($reportRevenue->sum('total_diskon') / $reportRevenue->sum('total_pendapatan') * 100, 2) : 0; @endphp
            <p class="text-xs text-gray-400 mt-1">{{ $discPct }}% dari total pendapatan</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="w-9 h-9 rounded-full bg-purple-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="text-xs text-gray-400 uppercase tracking-wide">Total Transaksi</p>
            <h3 class="text-lg font-semibold text-purple-600 mt-1">
                {{ number_format($reportRevenue->sum('total_transaksi')) }}
            </h3>
            @php $avgPerMonth = $reportRevenue->count() > 0 ? round($reportRevenue->sum('total_transaksi') / $reportRevenue->count()) : 0; @endphp
            <p class="text-xs text-gray-400 mt-1">Rata-rata {{ number_format($avgPerMonth) }} / bulan</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <p class="text-xs text-gray-400 uppercase tracking-wide">Rata-rata per Transaksi</p>
            <h3 class="text-lg font-semibold text-blue-600 mt-1">
                Rp {{ number_format($reportRevenue->sum('total_transaksi') > 0 ? $reportRevenue->sum('total_pendapatan') / $reportRevenue->sum('total_transaksi') : 0, 0, ',', '.') }}
            </h3>
            <p class="text-xs text-gray-400 mt-1">Rata-rata nilai transaksi</p>
        </div>

    </div>

    {{-- Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-0" id="report-tabs">
            <button onclick="switchTab('tabel', this)"
                class="tab-btn active-tab px-5 py-2.5 text-sm font-medium border-b-2 border-pink-500 text-pink-500">
                Tabel Bulanan
            </button>
            <button onclick="switchTab('grafik', this)"
                class="tab-btn px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                Grafik
            </button>
        </nav>
    </div>

    {{-- Content Area --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Left: Table / Chart --}}
        <div class="lg:col-span-3">

            {{-- Panel Tabel --}}
            <div id="panel-tabel" class="panel-content">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">

                    <div class="p-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-3">
                        <div>
                            <h2 class="font-semibold text-gray-800">Laporan Pendapatan Bulanan</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Ringkasan pendapatan, diskon, dan jumlah transaksi per bulan</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('reports.export.pdf', ['year' => request('year')]) }}"
                            class="flex items-center gap-1.5 text-xs border border-red-200 text-red-500 hover:bg-red-50 px-3 py-1.5 rounded-lg transition">
                                Export PDF
                            </a>

                            <a href="{{ route('reports.export.excel', ['year' => request('year')]) }}"
                            class="flex items-center gap-1.5 text-xs border border-green-200 text-green-600 hover:bg-green-50 px-3 py-1.5 rounded-lg transition">
                                Export Excel
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-pink-50">
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Tahun</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Bulan</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Pendapatan</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Diskon</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500">Transaksi</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Rata-rata / Transaksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reportRevenue as $row)
                                <tr class="border-t border-gray-50 hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-700">{{ $row->tahun }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $row->nama_bulan }}</td>
                                    <td class="px-4 py-3 text-right font-medium text-green-600">
                                        Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-pink-500">
                                        Rp {{ number_format($row->total_diskon, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-700">
                                        {{ number_format($row->total_transaksi) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-blue-600">
                                        Rp {{ $row->total_transaksi > 0 ? number_format($row->total_pendapatan / $row->total_transaksi, 0, ',', '.') : 0 }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm">
                                        Tidak ada data untuk ditampilkan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if(method_exists($reportRevenue, 'links'))
                    <div class="px-5 py-3 border-t border-gray-100">
                        {{ $reportRevenue->links() }}
                    </div>
                    @endif

                </div>
            </div>

            {{-- Panel Grafik --}}
            <div id="panel-grafik" class="panel-content hidden">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h2 class="font-semibold text-gray-800 mb-1">Grafik Pendapatan Bulanan</h2>
                    <p class="text-xs text-gray-400 mb-4">Tren pendapatan per bulan</p>
                    <div style="position:relative;height:300px">
                        <canvas id="revChart" role="img" aria-label="Grafik batang pendapatan bulanan">Pendapatan bulanan GlowCare Klinik.</canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">

            {{-- Top 5 --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="text-yellow-400">🏆</span> Top 5 Bulan Pendapatan Tertinggi
                </h3>
                <ul class="space-y-2">
                    @foreach($reportRevenue->sortByDesc('total_pendapatan')->take(5) as $i => $row)
                    <li class="flex items-center justify-between text-sm border-b border-gray-50 pb-2 last:border-0">
                        <span class="text-gray-400 w-5">{{ $loop->iteration }}.</span>
                        <span class="flex-1 text-gray-700 px-2">{{ $row->nama_bulan }} {{ $row->tahun }}</span>
                        <span class="text-pink-500 font-medium text-xs">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

{{-- Insight --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <span class="text-blue-400">💡</span> Insight
    </h3>
    @php
        $best   = $reportRevenue->sortByDesc('total_pendapatan')->first();
        $worst  = $reportRevenue->sortBy('total_pendapatan')->first();
        $avgRev = $reportRevenue->count() > 0 ? round($reportRevenue->avg('total_pendapatan')) : 0;
        $discPct = $reportRevenue->sum('total_pendapatan') > 0
            ? round($reportRevenue->sum('total_diskon') / $reportRevenue->sum('total_pendapatan') * 100, 2)
            : 0;
    @endphp
    <ul class="space-y-3 text-xs text-gray-500">
        <li class="flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-pink-400 mt-1.5 shrink-0"></span>
            <span>Pendapatan tertinggi terjadi pada <b class="text-gray-700">{{ $best?->nama_bulan }} {{ $best?->tahun }}</b> sebesar Rp {{ number_format($best?->total_pendapatan, 0, ',', '.') }}</span>
        </li>
        <li class="flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-pink-400 mt-1.5 shrink-0"></span>
            <span>Pendapatan terendah terjadi pada <b class="text-gray-700">{{ $worst?->nama_bulan }} {{ $worst?->tahun }}</b> sebesar Rp {{ number_format($worst?->total_pendapatan, 0, ',', '.') }}</span>
        </li>
        <li class="flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-pink-400 mt-1.5 shrink-0"></span>
            <span>Rata-rata pendapatan per bulan: <b class="text-gray-700">Rp {{ number_format($avgRev, 0, ',', '.') }}</b></span>
        </li>
        <li class="flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-pink-400 mt-1.5 shrink-0"></span>
            <span>Rata-rata diskon: <b class="text-gray-700">{{ $discPct }}%</b> dari pendapatan</span>
        </li>
        <li class="flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-pink-400 mt-1.5 shrink-0"></span>
            <span>Total periode laporan: <b class="text-gray-700">{{ $reportRevenue->count() }} bulan</b></span>
        </li>
    </ul>
</div>

        </div>

    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
    // Tab switch
    function switchTab(id, btn) {
        document.querySelectorAll('.panel-content').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(t => {
            t.classList.remove('border-pink-500', 'text-pink-500', 'active-tab');
            t.classList.add('border-transparent', 'text-gray-500');
        });
        document.getElementById('panel-' + id).classList.remove('hidden');
        btn.classList.add('border-pink-500', 'text-pink-500', 'active-tab');
        btn.classList.remove('border-transparent', 'text-gray-500');
        if (id === 'grafik') setTimeout(renderChart, 50);
    }

    // Chart data dari Laravel
    const chartLabels = @json($reportRevenue->pluck('nama_bulan'));
    const chartData   = @json($reportRevenue->pluck('total_pendapatan'));

    let chartInst = null;
    function renderChart() {
        if (chartInst) chartInst.destroy();
        chartInst = new Chart(document.getElementById('revChart'), {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: chartData,
                    backgroundColor: 'rgba(236, 72, 153, 0.12)',
                    borderColor: '#ec4899',
                    borderWidth: 1.5,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        ticks: { font: { size: 10 }, maxRotation: 45 },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            font: { size: 10 },
                            callback: v => 'Rp ' + (v / 1e6).toFixed(0) + 'jt'
                        },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    }
                }
            }
        });
    }
</script>

@endsection