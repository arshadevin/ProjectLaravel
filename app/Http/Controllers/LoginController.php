<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class loginController extends Controller
{
    public function index()
    {
        if (session()->has('login')) {
            return redirect('/dashboard');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $username = 'admin';
        $password = '12345';

        if (
            $request->username === $username &&
            $request->password === $password
        ) {
            $request->session()->regenerate();

            $request->session()->put([
                'login' => true,
                'username' => $username
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
