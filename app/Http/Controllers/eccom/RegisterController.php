<?php

namespace App\Http\Controllers\eccom;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    function create()
    {
        return view('eccom.register');
    }
    function store(Request $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->age = $request->age;
        $user->email = $request->email;
        $user->password = $request->password;

        $user->save();
        return redirect()->route('home')->with(['success' => 'Register successfuly']);
    }
}
