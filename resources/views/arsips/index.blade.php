@extends('layouts.app')

@section('title', 'Daftar Arsip')

@section('content')
<div class="space-y-6 mb-6">
<!-- Tabel angka -->
<div class="flex gap-6">
    <a href="#" class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Jumlah Upload SPJ Mamin</h5>
        <p class="mb-2 text-5xl font-bold text-gray-1000 dark:text-gray-800">50</p>
    </a>
    <a href="#" class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Jumlah Upload SPJ Perjadin</h5>
        <p class="mb-2 text-5xl font-bold text-gray-1000 dark:text-gray-800">50</p>
    </a>
</div>

    <!-- card tabel lain-->
    
<div class="bg-white shadow-md rounded-lg p-6">
    <h2 class="text-xl font-bold mb-4">Daftar Arsip</h2>

    <!-- Form Pencarian -->
    <form method="GET" action="{{ route('arsips.index') }}" class="flex items-center gap-2 mb-4">
        <input type="text" name="search" placeholder="Cari SPJ..." 
               class="border border-gray-300 rounded px-3 py-2 w-1/3">
        <button type="submit" class="bg-white shadow md-600 text-black px-4 py-2 rounded hover:bg-white-700">Cari</button>
    </form>


    <!-- Tabel Arsip -->
    <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2 text-left">Nama</th>
                    <th class="border p-2 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <!-- Contoh data statis (nanti looping dari database) -->
                <tr class="hover:bg-gray-50">
                    <td class="border p-2">ini adalah file spj tahun 2025</td>
                    <td class="border p-2">1 oktober 2025</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
