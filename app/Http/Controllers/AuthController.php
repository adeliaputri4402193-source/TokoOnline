<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // tampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // proses login
    public function proses_login(Request $request)
    {
        $data = $request->only('email', 'password');

        if (Auth::attempt($data)) {
            return redirect('/dashboard');
        }

        return back()->with('error', 'Email atau Password salah');
    }

    // logout
    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
