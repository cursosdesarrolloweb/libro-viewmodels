<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductRequest;
use App\ViewModels\Products\ApiIndexProductViewModel;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(IndexProductRequest $request): JsonResponse
    {
        return response()->json(
            new ApiIndexProductViewModel($request->toDto()),
        );
    }
}
