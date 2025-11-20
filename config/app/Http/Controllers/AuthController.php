<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('bagian.show');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showBagian()
    {
        return view('auth.bagian');
    }

    public function pilihBagian(Request $request)
    {
        $bagian = $request->input('bagian');
        session(['bagian' => $bagian]);

        return redirect()->route('beranda');
    }

    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('login');
    }
}
