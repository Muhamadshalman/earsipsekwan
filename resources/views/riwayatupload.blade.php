@extends('layouts.app')

@section('title', 'Riwayat Upload SPJ')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Riwayat Upload SPJ</h2>

    <!-- form tabel riwayat -->
    <div class="mb-4">
        <input type="text" placeholder="Cari..." 
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 border-b">No</th>
                    <th class="px-4 py-2 border-b">Nama SPJ</th>
                    <th class="px-4 py-2 border-b">Jenis SPJ</th>
                    <th class="px-4 py-2 border-b">Tanggal Upload</th>
                    <th class="px-4 py-2 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2 border-b text-center">1</td>
                    <td class="px-4 py-2 border-b">SPJ Mamin 2025</td>
                    <td class="px-4 py-2 border-b">SPJ Mamin</td>
                    <td class="px-4 py-2 border-b text-center">2025-01-15</td>
                    <td class="px-4 py-2 border-b text-center">
                        <a href="#" class="text-blue-600 hover:underline">Lihat</a> |
                        <a href="#" class="text-red-600 hover:underline">Hapus</a> |
                        <a href="#" class="text-blue-600 hover:underline">Edit</a>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-2 border-b text-center">2</td>
                    <td class="px-4 py-2 border-b">SPJ Perjadin 2025</td>
                    <td class="px-4 py-2 border-b">SPJ Perjadin</td>
                    <td class="px-4 py-2 border-b text-center">2025-02-10</td>
                    <td class="px-4 py-2 border-b text-center">
                        <a href="#" class="text-blue-600 hover:underline">Lihat</a> |
                        <a href="#" class="text-red-600 hover:underline">Hapus</a> |
                        <a href="#" class="text-blue-600 hover:underline">Edit</a> 
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
