<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BaseController extends Controller
{
    protected function success($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function fail(string $message = 'Something went wrong', $errors = null, int $code = 400): JsonResponse
    {
        $response = [
            'status' => false,
            'message' => $message,
        ];
        if ($errors)
            $response['errors'] = $errors;

        return response()->json($response, $code);
    }
}
