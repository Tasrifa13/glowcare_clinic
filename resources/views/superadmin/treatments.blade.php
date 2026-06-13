@extends('layouts.superadmin')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Data Treatment
        </h1>

        <p class="text-gray-500">
            Daftar treatment GlowCare Clinic.
        </p>
    </div>

    <button class="bg-pink-500 text-white px-5 py-3 rounded-xl shadow">
        + Tambah Treatment
    </button>

</div>

<!-- CARD -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Total Treatment</p>
        <h3 class="text-2xl font-bold text-pink-600">20</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Kategori</p>
        <h3 class="text-2xl font-bold text-blue-600">6</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Treatment Aktif</p>
        <h3 class="text-2xl font-bold text-green-600">20</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow">
        <p class="text-gray-500">Harga Tertinggi</p>
        <h3 class="text-2xl font-bold text-amber-600">
            Rp 750.000
        </h3>
    </div>

</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow p-6">

    <div class="flex justify-between mb-5">

        <h2 class="text-xl font-bold text-gray-800">
            Daftar Treatment
        </h2>

        <input type="text"
               placeholder="Cari treatment..."
               class="border rounded-xl px-4 py-2">

    </div>

    <table class="w-full">

        <thead>
            <tr class="text-left text-gray-500 border-b">
                <th class="py-3">Kode</th>
                <th class="py-3">Nama Treatment</th>
                <th class="py-3">Kategori</th>
                <th class="py-3">Durasi</th>
                <th class="py-3">Harga</th>
                <th class="py-3">Status</th>
                <th class="py-3">Aksi</th>
            </tr>
        </thead>

        <tbody>

            <tr class="border-b">
                <td class="py-3 font-semibold">TRT001</td>
                <td>Basic Facial</td>
                <td>Facial</td>
                <td>60 Menit</td>
                <td>Rp 150.000</td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Active
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Edit
                    </button>

                    <button class="text-red-500 font-semibold ml-3">
                        Hapus
                    </button>
                </td>
            </tr>

            <tr class="border-b">
                <td class="py-3 font-semibold">TRT002</td>
                <td>Acne Facial</td>
                <td>Acne Treatment</td>
                <td>75 Menit</td>
                <td>Rp 250.000</td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Active
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Edit
                    </button>

                    <button class="text-red-500 font-semibold ml-3">
                        Hapus
                    </button>
                </td>
            </tr>

            <tr class="border-b">
                <td class="py-3 font-semibold">TRT003</td>
                <td>Skin Brightening</td>
                <td>Whitening</td>
                <td>90 Menit</td>
                <td>Rp 350.000</td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Active
                    </span>
                </td>

                <td>
                    <button class="text-blue-500 font-semibold">
                        Edit
                    </button>

                    <button class="text-red-500 font-semibold ml-3">
                        Hapus
                    </button>
                </td>
            </tr>

        </tbody>

    </table>

</div>

@endsection