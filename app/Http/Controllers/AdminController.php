<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        $admin = DB::table('admins')->where('username', $username)->first();

        if ($admin && $admin->password == $password) {
            Session::put('login', true);
            Session::get('username', $admin->username);
            
            // INI YANG DIUBAH: Balik ke halaman awal, bukan ke dashboard
            return redirect('/');
        } else {
            return redirect('/login')->with('error', 'Username atau Password salah!');
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}