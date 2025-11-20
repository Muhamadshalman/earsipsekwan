@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center">
        <!-- Foto Profil / Avatar -->
        <div class="w-28 h-28 rounded-full bg-gray-200 flex items-center justify-center text-4xl font-bold text-gray-600 shadow-md mb-4">
            JD
        </div>

        <!-- Nama Lengkap -->
        <h2 class="text-2xl font-bold text-gray-800 mb-1">John Doe</h2>
        
        <!-- Nama Akun -->
        <p class="text-gray-500 mb-3">@johndoe</p>

        <!-- Jabatan / Peran -->
        <span class="px-4 py-1 text-sm font-medium bg-blue-100 text-blue-700 rounded-full">
            Administrator
        </span>

        <div class="mt-6 w-full border-t pt-6 text-left space-y-3">
            <p><span class="font-semibold text-gray-700">Nama Lengkap:</span> John Doe</p>
            <p><span class="font-semibold text-gray-700">Email:</span> johndoe@email.com</p>
            <p><span class="font-semibold text-gray-700">Jabatan:</span> Administrator</p>
        </div>
    </div>
</div>
@endsection
