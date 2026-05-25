<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        $token = Auth::guard('admin-api')->attempt($credentials);
        if (!$token) {
            return $this->errorResponse('Invalid Email or Password', null, 401);
        }
        return $this->respondWithToken($token, 'Login successfully');
    }
    public function me()
    {
        $admin = Auth::guard('admin-api')->user();
        return $this->successResponse($admin, 'Admin retrieved successfully');
    }
    public function logout()
    {
        Auth::guard('admin-api')->logout();
        return $this->successResponse(message: 'logout successfully');
    }
    protected function respondWithToken(string $token, string  $message)
    {
        $data = [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('admin-api')->factory()->getTTL() * 60,
            'admin' => Auth::guard('admin-api')->user()
        ];

        return $this->successResponse($data, $message);
    }
}
