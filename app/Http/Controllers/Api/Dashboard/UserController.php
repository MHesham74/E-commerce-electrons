<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use App\Traits\ApiResponse;


class UserController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User::all();
        return $this->successResponse($data, 'users retrevied successfully', 200);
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

        return $this->successResponse($user, 'user added successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this user', code: 404);
        }
        return $this->successResponse($data, 'user found successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this user', code: 404);
        }
        $data->name = $request->name;
        $data->age = $request->age;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->save();

        return $this->successResponse($data, 'user updated successfully', 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = User::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not found this user', code: 404);
        }
        $data->delete();

        return $this->successResponse(message: 'user deleted successfully', code: 200);
    }
}
