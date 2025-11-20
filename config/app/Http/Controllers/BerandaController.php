<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    // Halaman utama daftar arsip
    public function index()
    {
        return view('arsips.index'); // pastikan file resources/views/arsips/index.blade.php ada
    }
}
