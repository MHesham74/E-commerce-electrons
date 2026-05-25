<?php

namespace App\Http\Controllers\Api\eccom;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UserAuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::default()],
            'gender' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'age' => $request->age,
            'email' => $request->email,
            'password' => $request->password,
            'gender' => $request->gender,
        ]);

        $token = Auth::guard('user-api')->login($user);

        if (! $token) {
            return $this->errorResponse('Unable to create user', 500);
        }

        return $this->respondWithToken($token, 'User Created Successfully');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        $token = Auth::guard('user-api')->attempt($credentials);

        if (!$token) {
            return $this->errorResponse(message: 'Invalid email or password', code: 401);
        }
        return $this->respondWithToken($token, 'Login successfully');
    }
    public function me()
    {
        $user = Auth::guard('user-api')->user();
        return $this->successResponse($user, 'User retrevid successfully');
    }
    public function logout()
    {
        Auth::guard('user-api')->logout();
        return $this->successResponse(message: 'Logout Successfully');
    }
    protected function respondWithToken(string $token, string  $message)
    {
        $data = [
            'access_token' => $token,
            'token_type' => 'bearer',
            // 'expires_in' => Auth::guard('user-api')->factory()->getTTL() * 60,
            'admin' => Auth::guard('user-api')->user()
        ];

        return $this->successResponse($data, $message);
    }
}
