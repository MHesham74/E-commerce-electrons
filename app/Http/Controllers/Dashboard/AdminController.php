<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Models\Dashboard\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Admin::all();
        return view('dashboard.admin.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminRequest  $request)
    {
        $admin = new Admin;
        $admin->name = $request->name;
        $admin->age = $request->age;
        $admin->phone = $request->phone;
        $admin->email = $request->email;
        $admin->password = $request->password;
        $admin->gender = $request->gender;

        $admin->save();
        return redirect()->route('admin.index')->with(['success' => 'Admin Added succsefully']);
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
        $data = Admin::find($id);
        if (empty($data)) {
            return redirect()->route('admin.index')->with(['error' => 'can not find this admin']);
        }
        return view('dashboard.admin.edit', ['data' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAdminRequest $request, string $id)
    {
        $data = Admin::find($id);
        if (empty($data)) {
            return redirect()->route('admin.index')->with(['error' => 'Can not find this admin']);
        }
        $data->name = $request->name;
        $data->age = $request->age;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->save();

        return redirect()->route('admin.index')->with(['success' => 'Admin updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Admin::find($id);

        if (empty($data)) {
            return redirect()->route('admin.index')->with(['error' => 'can not find this user']);
        }

        $data->delete();

        return redirect()->route('admin.index')->with(['success' => 'Admin deleted successfuly']);
    }
}
