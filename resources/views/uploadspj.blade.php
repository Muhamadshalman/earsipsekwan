@extends('layouts.app')

@section('title', 'Upload SPJ')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Upload SPJ</h2>

    <!-- Form Upload -->
    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Nama SPJ -->
        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama SPJ</label>
            <input type="text" id="nama" name="nama" 
                   class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Contoh: SPJ Mamin 2025">
        </div>

        <!-- Jenis SPJ -->
        <div>
            <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis SPJ</label>
            <select id="jenis" name="jenis" 
                    class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Jenis SPJ --</option>
                <option value="mamin">SPJ Mamin</option>
                <option value="perjadin">SPJ Perjadin</option>
            </select>
        </div>

        <!-- Tanggal -->
        <div>
            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" 
                   class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Upload File -->
        <div>
            <label for="file" class="block text-sm font-medium text-gray-700">Pilih File SPJ</label>
            <input type="file" id="file" name="file" 
                   class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 cursor-pointer">
        </div>

        <!-- Tombol -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('arsips.index') }}" 
               class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</a>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Upload</button>
        </div>
    </form>
</div>
@endsection
