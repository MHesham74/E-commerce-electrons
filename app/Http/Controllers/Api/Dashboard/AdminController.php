<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Models\Dashboard\Admin;
use App\Traits\ApiResponse;


class AdminController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Admin::all();
        return $this->successResponse($data, 'data retrevied successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminRequest $request)
    {
        $admin = new Admin;
        $admin->name = $request->name;
        $admin->age = $request->age;
        $admin->phone = $request->phone;
        $admin->email = $request->email;
        $admin->password = $request->password;
        $admin->gender = $request->gender;

        $admin->save();
        return $this->successResponse($admin, 'admin added successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Admin::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this admin', code: 404);
        }
        return $this->successResponse($data, 'admin found successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAdminRequest $request, string $id)
    {
        $data = Admin::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this admin', code: 404);
        }
        $data->name = $request->name;
        $data->age = $request->age;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->save();

        return $this->successResponse($data, 'admin updated successfully', 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Admin::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this admin', code: 404);
        }
        $data->delete();

        return $this->successResponse(message: 'admin deleted successfully', code: 200);
    }
}
