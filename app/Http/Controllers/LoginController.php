<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login'); // Sesuaikan nama blade-mu
    }

    public function login(Request $request) {
        $user = $request->username;
        $pass = $request->password;

        $data = Login::where('username', $user)
                    ->where('password', $pass)
                    ->first();

        if ($data) {
            session(['user' => $user]);
            return redirect('/dashboard');
        } else {
            return redirect('/login');
        }
    }


    public function showRegister() {
        return view('login');
    }

    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:logins',
            'password' => 'required'
        ]);

        Login::create([
            'username' => $request->username,
            'password' => $request->password
        ]);

        return redirect('/login');
    }


    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }
}
