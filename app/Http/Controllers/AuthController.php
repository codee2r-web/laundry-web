<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['Email atau password salah']);
        }

        // Simpan session
        session([
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_name' => $user->name,
        ]);

        // Redirect sesuai role
        if ($user->role === 'admin') {
            return redirect('/admin');
        } elseif ($user->role === 'karyawan') {
            return redirect('/karyawan');
        }

        return redirect('/');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
