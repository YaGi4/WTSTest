<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\Auth\LoginService;
use App\Services\Api\Auth\RegisterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request, LoginService $service): JsonResponse
    {
        return response()->json($service->handle($request));
    }

    public function register(Request $request, RegisterService $service): JsonResponse
    {
        return response()->json($service->handle($request), 201);
    }
}
