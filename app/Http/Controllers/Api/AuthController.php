<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function login(LoginRequest $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $token = $user->createToken('AuthToken')->accessToken;

            return $this->successResponse([
                'user' => $user,
                'token' => $token
            ], 'Login successful');
        }

        return $this->errorResponse('Invalid credentials', 401);
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return $this->successResponse(null, 'Logged out successfully');
    }

    public function refresh(Request $request)
    {
        $user = $request->user();
        $user->token()->revoke();
        $token = $user->createToken('AuthToken')->accessToken;

        return $this->successResponse([
            'token' => $token
        ], 'Token refreshed successfully');
    }
}
