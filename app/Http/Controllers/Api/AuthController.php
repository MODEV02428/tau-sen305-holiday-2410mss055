<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $token = auth('api')->login(User::create($data));

        return $this->token($token, 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        return $this->token($token);
    }

    public function me()
    {
        return new UserResource(auth('api')->user());
    }

    public function refresh()
    {
        return $this->token(auth('api')->refresh());
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Logged out.']);
    }

    private function token(string $token, int $status = 200)
    {
        return response()->json(['access_token' => $token, 'token_type' => 'bearer'], $status);
    }
}