<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\LoginRequest;
use App\Http\Requests\Api\User\RegisterRequest;
use App\services\AuthService;

class AuthController extends Controller
{
    public $service;
    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function register(RegisterRequest $request)
    {
        return $this->service->register($request);
    }
    public function login(LoginRequest $request)
    {
        return $this->service->login($request->validated());
    }

    public function logout()
    {
        return $this->service->logout();
    }
}
