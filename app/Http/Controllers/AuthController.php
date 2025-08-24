<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');
    //     // dd($credentials);

    //     if (Auth::attempt($credentials)) {
    //         return redirect()->route('users.index');
    //     }

    //     return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    // }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        // xdd($credentials);

        if (Auth::attempt($credentials)) {
            return redirect()->route('users.index'); // Or your CRUD index
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.form');
    }
}
