
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir GlowCare Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <div class="flex">

    <aside class="w-64 bg-white min-h-screen shadow-lg p-6">
        <h2 class="text-2xl font-bold text-pink-600 mb-8">GlowCare</h2>

        <nav class="space-y-3">
            <a href="#" class="block bg-pink-500 text-white px-4 py-3 rounded-xl">Input Transaksi</a>
            <a href="{{ route('kasir.customer.create') }}" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Tambah Customer</a>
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
                Input transaksi dan pelayanan customer cabang {{ $branch->city ?? '-' }}.
            </p>
        </div>


<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-8">
        Tambah Customer Baru
    </h1>

    <div class="bg-white rounded-2xl shadow p-8">

        <form action="{{ route('kasir.customer.store') }}"
              method="POST">

            @csrf

            <div class="grid grid-cols-2 gap-6">

                <div>
                    <label class="block mb-2 font-semibold">
                        Nama Customer
                    </label>

                    <input type="text"
                           name="customer_name"
                           class="w-full border rounded-xl p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-semibold">
                        No HP
                    </label>

                    <input type="text"
                           name="phone"
                           class="w-full border rounded-xl p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-semibold">
                        Jenis Kelamin
                    </label>

                    <select name="gender"
                            class="w-full border rounded-xl p-3"
                            required>

                        <option value="">Pilih</option>
                        <option value="Male">Laki-laki</option>
                        <option value="Female">Perempuan</option>

                    </select>
                </div>

                <div>
                    <label class="block mb-2 font-semibold">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           name="birth_date"
                           class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block mb-2 font-semibold">
                        Kota
                    </label>

                    <input type="text"
                           name="city"
                           class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block mb-2 font-semibold">
                        Alamat
                    </label>

                    <textarea name="address"
                              rows="3"
                              class="w-full border rounded-xl p-3"></textarea>
                </div>

            </div>

            <div class="mt-8 flex gap-3">

                <button type="submit"
                        class="bg-pink-500 text-white px-6 py-3 rounded-xl">
                    Simpan Customer
                </button>

                <a href="{{ route('kasir.transaksi') }}"
                   class="bg-gray-300 px-6 py-3 rounded-xl">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>
</main>
</body>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</html>
