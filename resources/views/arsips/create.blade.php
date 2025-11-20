@extends('layouts.app')

@section('title', 'Upload File')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6 max-w-lg mx-auto">
        <h2 class="text-xl font-bold mb-4">+ Upload File</h2>

        <form action="{{ route('arsips.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1">Nama</label>
                <input type="text" name="nama" class="border rounded px-3 py-2 w-full" required>
            </div>
            <div>
                <label class="block mb-1">Tanggal</label>
                <input type="date" name="tanggal" class="border rounded px-3 py-2 w-full" required>
            </div>
            @endsection
