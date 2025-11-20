@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Header Selamat Datang -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Selamat Datang di Dashboard Bagian {{ session('bagian') ?? 'Tidak Diketahui' }}
    </h1>
    <p class="text-gray-600 mt-1">Sekretariat DPRD Kabupaten Sukabumi</p>
</div>

<!-- Tombol Logout -->
<div class="mb-6">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
            Logout
        </button>
    </form>
</div>

<!-- Grid Card -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Card 1 -->
    <a href="{{ route('arsips.index') }}" class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-bold mb-2">📑 Arsip</h2>
        <p class="text-gray-600">Kelola dan lihat arsip yang sudah tersimpan.</p>
    </a>

    <!-- Card 2 -->
    <a href="{{ route('upload.spj') }}" class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-bold mb-2">📂 Upload SPJ</h2>
        <p class="text-gray-600">Unggah SPJ baru untuk penatausahaan.</p>
    </a>

    <!-- Card 3 -->
    <a href="{{ route('riwayat.upload') }}" class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-bold mb-2">📜 Riwayat</h2>
        <p class="text-gray-600">Lihat riwayat upload SPJ sebelumnya.</p>
    </a>
</div>

@endsection
