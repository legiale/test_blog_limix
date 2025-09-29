<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Throwable;
use Illuminate\Support\Facades\Log;

trait ApiResponse
{
    public function successResponse($data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'errors'  => null,
        ], $status);
    }

    public function errorResponse(Throwable $e, string $message = 'Server Error', int $status = 500): JsonResponse
    {
        Log::error('API Error: '.$e->getMessage(), ['exception' => $e]);

        return response()->json([
            'success' => false,
            'message' => config('app.debug') ? $e->getMessage() : $message,
            'data'    => null,
            'errors'  => null,
        ], $status);
    }
}
