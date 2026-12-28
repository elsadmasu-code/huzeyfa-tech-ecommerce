<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $this->auth->register($data);

        return response()->json([
            'message' => 'Registration successful.',
            'data' => $user->load('roles', 'permissions'),
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = $this->auth->login($data);

        return response()->json([
            'message' => 'Login successful.',
            'data' => $user->load('roles', 'permissions'),
        ]);
    }

    public function logout(Request $request)
    {
        $this->auth->logout();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user()->load('roles', 'permissions'),
        ]);
    }
}
