<?php

namespace App\Http\Controllers\eccom;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('eccom.login');
    }
    public function store(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->route('home')->with(['success' => 'Login Successfuly']);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with(['success' => 'Logout Successfuly']);
    }
    public function passwordRecovery()
    {
        return view('eccom.account-password-recovery');
    }
}
