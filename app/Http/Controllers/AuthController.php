<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends ApiController
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (! $token = JWTAuth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            return $this->error('Invalid credentials.', [], 401);
        }

        // ttl is minutes in config/jwt.php
        $ttlMinutes = (int) config('jwt.ttl', 60);

        return $this->success('Login successful.', [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $ttlMinutes * 60,
        ]);
    }
}

