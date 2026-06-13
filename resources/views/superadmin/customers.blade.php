@extends('layouts.superadmin')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Data Customer</h1>
        <p class="text-gray-500">Daftar pelanggan GlowCare Clinic.</p>
    </div>

    <button class="bg-pink-500 text-white px-5 py-3 rounded-xl shadow">
        + Tambah Customer
    </button>
</div>

<div class="grid grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Total Customer</p>
        <h3 class="text-2xl font-bold text-pink-600">3.000</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Customer Perempuan</p>
        <h3 class="text-2xl font-bold text-purple-600">2.100</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Customer Laki-laki</p>
        <h3 class="text-2xl font-bold text-blue-600">900</h3>
    </div>
</div>

<div class="bg-white rounded-2xl shadow p-6">
    <div class="flex justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800">Daftar Customer</h2>

        <input type="text" placeholder="Cari customer..." class="border rounded-xl px-4 py-2">
    </div>

    <table class="w-full">
        <thead>
            <tr class="text-left text-gray-500 border-b">
                <th class="py-3">Kode</th>
                <th class="py-3">Nama</th>
                <th class="py-3">Gender</th>
                <th class="py-3">Tanggal Lahir</th>
                <th class="py-3">Kota</th>
                <th class="py-3">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr class="border-b">
                <td class="py-3 font-semibold">CST0001</td>
                <td>Alya Putri</td>
                <td>Female</td>
                <td>10 Mei 2000</td>
                <td>Palu</td>
                <td>
                    <button class="text-blue-500 font-semibold">Detail</button>
                    <button class="text-red-500 font-semibold ml-3">Hapus</button>
                </td>
            </tr>

            <tr class="border-b">
                <td class="py-3 font-semibold">CST0002</td>
                <td>Nabila Azzahra</td>
                <td>Female</td>
                <td>21 Agustus 1999</td>
                <td>Makassar</td>
                <td>
                    <button class="text-blue-500 font-semibold">Detail</button>
                    <button class="text-red-500 font-semibold ml-3">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection