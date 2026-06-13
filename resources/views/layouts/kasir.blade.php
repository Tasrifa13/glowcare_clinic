<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Kasir GlowCare Clinic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @stack('styles')
</head>

<body class="bg-pink-50 min-h-screen">

<div class="flex">

    <aside class="w-64 bg-white min-h-screen shadow-lg p-6">
        <h2 class="text-2xl font-bold text-pink-600 mb-8">GlowCare</h2>

        <nav class="space-y-3">
            <a href="{{ route('kasir.transaksi') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('kasir.transaksi.*') ? 'bg-pink-500 text-white' : 'text-gray-700 hover:bg-pink-100' }}">
                Input Transaksi
            </a>
            <a href="{{ route('kasir.customer.create') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('kasir.tambah-customer.*') ? 'bg-pink-500 text-white' : 'text-gray-700 hover:bg-pink-100' }}">
                Tambah Customer
            </a>
            <a href="#" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Riwayat Transaksi</a>
            <a href="#" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Cetak Struk</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-10">
            @csrf
            <button class="w-full bg-red-500 text-white py-3 rounded-xl">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 p-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Kasir {{ $branch->branch_name ?? '-' }}
            </h1>
            <p class="text-gray-500">
                @yield('subtitle', 'Cabang ' . ($branch->city ?? '-'))
            </p>
        </div>

        @yield('content')

    </main>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@stack('scripts')

</body>
</html>