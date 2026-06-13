<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GlowCare Super Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>

<body class="bg-pink-50 min-h-screen">

<div class="flex">

    <aside class="w-64 bg-white min-h-screen shadow-lg p-6">

        <h2 class="text-3xl font-bold text-pink-600 mb-10">
            GlowCare
        </h2>

        <nav class="space-y-3">

            <a href="{{ route('superadmin.dashboard') }}"
               class="block px-4 py-3 rounded-xl">
                Dashboard
            </a>

            <a href="{{ route('superadmin.branches') }}"
               class="block px-4 py-3 rounded-xl">
                Data Cabang
            </a>

            <a href="{{ route('superadmin.treatments') }}"
               class="block px-4 py-3 rounded-xl">
                Data Treatment
            </a>

            <a href="{{ route('superadmin.customers') }}"
               class="block px-4 py-3 rounded-xl">
                Data Customer
            </a>

            <a href="{{ route('superadmin.transactions') }}"
               class="block px-4 py-3 rounded-xl">
                Data Transaksi
            </a>

            <a href="{{ route('superadmin.bi') }}"
               class="block px-4 py-3 rounded-xl">
                Business Intelligence
            </a>

<a href="{{ route('superadmin.reports') }}"
   class="block px-4 py-3 rounded-xl transition duration-200
   {{ request()->routeIs('superadmin.reports')
        ? 'bg-pink-500 text-white shadow'
        : 'text-gray-700 hover:bg-pink-100' }}">
    Laporan
</a>

            <a href="{{ route('superadmin.users') }}"
               class="block px-4 py-3 rounded-xl">
                Manajemen User
            </a>

        </nav>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-10">

            @csrf

            <button class="w-full bg-red-500 text-white py-3 rounded-xl">
                Logout
            </button>

        </form>

    </aside>

    <main class="flex-1 p-8">
        @yield('content')
    </main>

</div>

@stack('scripts')

</body>
</html>