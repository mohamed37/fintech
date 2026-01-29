<?php

namespace App\Services;

use App\Http\Requests\Api\User\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function register($data): JsonResponse
    {
        $user = $this->model::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'key' => 'success',
            'msg' => 'User created successfully',
            'data' => UserResource::make($user)->setToken($token)
        ]);
    }

    public function login($data)
    {
        $user = $this->model::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'key' => 'fail',
                'msg' => 'Invalid credentials'], 401);
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'key' => 'success',
            'msg' => 'data successfully login',
            'data' => UserResource::make($user)->setToken($token),
        ]);
    }

    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();
        return response()->json(['key'=>'success', 'msg' => 'User logged out successfully']);

    }
}
