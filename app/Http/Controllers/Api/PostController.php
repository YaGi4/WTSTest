<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\Post\CreatePostService;
use App\Services\Api\Post\ListMyPostsService;
use App\Services\Api\Post\ListPostsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request, CreatePostService $service): JsonResponse
    {
        return response()->json($service->handle($request), 201);
    }

    public function index(Request $request, ListPostsService $service): JsonResponse
    {
        return response()->json($service->handle($request));
    }

    public function my(Request $request, ListMyPostsService $service): JsonResponse
    {
        return response()->json($service->handle($request));
    }
}
