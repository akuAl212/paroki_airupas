<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Contoh hardcoded: bisa diganti validasi dari DB
        if ($username === 'admin' && $password === 'admin123') {
            Session::put('is_admin_logged_in', true);
            return redirect()->route('carousel.index');
        }

        return back()->with('error', 'Username atau Password salah');
    }
}
