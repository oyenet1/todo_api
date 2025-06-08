<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success($data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'success' => true,
            'data' => $data
        ], $status);
    }

    public static function error(string $message = 'An error occurred', int $status = 400): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'success' => false
        ], $status);
    }
}
