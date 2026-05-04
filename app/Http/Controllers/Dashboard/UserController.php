<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use finfo;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User::all();
        return view('dashboard.user.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.user.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = new User;
        $user->name = $request->name;
        $user->age = $request->age;
        $user->email = $request->email;
        $user->gender = $request->gender;
        $user->password = $request->password;

        $user->save();

        return redirect()->route('user.index')->with(['success' => 'user added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return redirect()->route('admin.index')->with(['error' => 'can not find this user']);
        }
        return view('dashboard.user.edit', ['data' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return redirect()->route('user.index')->with(['error' => 'Can not find this user']);
        }
        $data->name = $request->name;
        $data->age = $request->age;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->save();

        return redirect()->route('user.index')->with(['success' => 'User updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return redirect()->route('user.index')->with(['error' => 'Can not find this user']);
        }
        $data->delete();

        return redirect()->route('user.index')->with(['success' => 'User deleted successfuly']);
    }
}
