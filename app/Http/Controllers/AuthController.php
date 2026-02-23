<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // Validate the incoming request data
        $credentials = $request->only([
            'name',
            'email',
            'password',
        ]);

        $result = $this->authService->register($credentials);

        // Return AuthResource with status code 201
        return (new AuthResource((object) $result))
            ->response()
            ->setStatusCode(201);

        // Return a response (you can customize this as needed)
        return response()->json([
           
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        // Validate the incoming request data
        $credentials = $request->only([
            'name',
            'email',
            'password',
        ]);

        $result = $this->authService->login($credentials);

        if (! $result) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid credentials'
            ], 401);
        }

        // Return a response (you can customize this as needed)
       return (new AuthResource((object) $result))
        ->response()
}
