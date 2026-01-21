<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class BaseController extends Controller
{
    /**
     * Base API Controller
     * Equivalent to REST_Controller in CodeIgniter
     */

    /**
     * Success response
     */
    protected function respond($data, $statusCode = 200): JsonResponse
    {
        return response()->json($data, $statusCode);
    }

    /**
     * Error response
     */
    protected function respondError($message, $errors = [], $statusCode = 400): JsonResponse
    {
        $response = [
            'status' => 0,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Not found response
     */
    protected function respondNotFound($message = 'Resource not found'): JsonResponse
    {
        return $this->respondError($message, [], 404);
    }

    /**
     * Unauthorized response
     */
    protected function respondUnauthorized($message = 'Unauthorized'): JsonResponse
    {
        return $this->respondError($message, [], 401);
    }
}
