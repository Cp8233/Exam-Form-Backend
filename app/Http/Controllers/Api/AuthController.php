<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends BaseController
{
    public function register(Request $request)
    {
        $v = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        if ($v->fails())
            return $this->fail('Validation error', $v->errors(), 422);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student'
        ]);

        $token = JWTAuth::fromUser($user);

        return $this->success([
            'token' => $token,
            'user' => $user
        ], 'Registration successful', 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return $this->fail('Invalid credentials', null, 401);
        }

        return $this->success([
            'token' => $token,
            'user' => auth()->user()
        ], 'Login successful');
    }

    public function profile()
    {
        return $this->success(auth()->user(), 'Profile fetched successfully');
    }

    public function logout()
    {
        auth()->logout();
        return $this->success(null, 'Logout successful');
    }
}
