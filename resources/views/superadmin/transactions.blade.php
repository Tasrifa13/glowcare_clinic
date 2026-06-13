@extends('layouts.superadmin')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Data Transaksi
        </h1>

        <p class="text-gray-500">
            Seluruh transaksi GlowCare Clinic.
        </p>
    </div>

    <button class="bg-pink-500 text-white px-5 py-3 rounded-xl shadow">
        + Tambah Transaksi
    </button>

</div>

<!-- CARD -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Total Transaksi</p>
        <h3 class="text-2xl font-bold text-pink-600">
            8.000
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Pendapatan</p>
        <h3 class="text-2xl font-bold text-green-600">
            Rp 1.2 M
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Transaksi Hari Ini</p>
        <h3 class="text-2xl font-bold text-blue-600">
            35
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Metode Terbanyak</p>
        <h3 class="text-2xl font-bold text-amber-600">
            Cash
        </h3>
    </div>

</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-xl font-bold text-gray-800">
            Riwayat Transaksi
        </h2>

        <div class="flex gap-3">

            <input type="date"
                   class="border rounded-xl px-4 py-2">

            <input type="text"
                   placeholder="Cari transaksi..."
                   class="border rounded-xl px-4 py-2">

        </div>

    </div>

    <table class="w-full">

        <thead>
            <tr class="text-left text-gray-500 border-b">

                <th class="py-3">Kode</th>
                <th class="py-3">Tanggal</th>
                <th class="py-3">Customer</th>
                <th class="py-3">Cabang</th>
                <th class="py-3">Total</th>
                <th class="py-3">Pembayaran</th>
                <th class="py-3">Status</th>
                <th class="py-3">Aksi</th>

            </tr>
        </thead>

        <tbody>

            <tr class="border-b">

                <td class="py-3 font-semibold">
                    TRX0001
                </td>

                <td>
                    10 Jan 2024
                </td>

                <td>
                    Alya Putri
                </td>

                <td>
                    Palu
                </td>

                <td class="font-semibold text-pink-600">
                    Rp 350.000
                </td>

                <td>
                    Cash
                </td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Paid
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Detail
                    </button>

                    <button class="text-purple-500 font-semibold ml-3">
                        Cetak
                    </button>
                </td>

            </tr>

            <tr class="border-b">

                <td class="py-3 font-semibold">
                    TRX0002
                </td>

                <td>
                    15 Feb 2024
                </td>

                <td>
                    Nabila Sari
                </td>

                <td>
                    Makassar
                </td>

                <td class="font-semibold text-pink-600">
                    Rp 500.000
                </td>

                <td>
                    QRIS
                </td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Paid
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Detail
                    </button>

                    <button class="text-purple-500 font-semibold ml-3">
                        Cetak
                    </button>
                </td>

            </tr>

            <tr class="border-b">

                <td class="py-3 font-semibold">
                    TRX0003
                </td>

                <td>
                    20 Mar 2024
                </td>

                <td>
                    Citra Dewi
                </td>

                <td>
                    Jakarta
                </td>

                <td class="font-semibold text-pink-600">
                    Rp 750.000
                </td>

                <td>
                    Transfer
                </td>

                <td>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                        Pending
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Detail
                    </button>

                    <button class="text-purple-500 font-semibold ml-3">
                        Cetak
                    </button>
                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection