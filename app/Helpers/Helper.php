<?php

use Illuminate\Http\JsonResponse;

if (! function_exists('success_response')) {
    /**
     * Return a success JSON response.
     *
     * @param array $data The data to include in the response.
     * @param string $message The success message.
     * @param int $status The HTTP status code.
     * @return JsonResponse
     */
    function success_response($data = [], $message = 'Success', $status = 200): JsonResponse
    {
        try {
            return response()->json([
                'status'  => 1,
                'message' => $message,
                'data'    => $data,
            ], $status);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 0,
                'message' => 'Failed to generate success response.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}

if (! function_exists('error_response')) {
    /**
     * Return an error JSON response.
     *
     * @param string $message The error message.
     * @param mixed $error Additional error details.
     * @param int $status The HTTP status code.
     * @return JsonResponse
     */
    function error_response($message = 'Something went wrong', $error = null, $status = 500): JsonResponse
    {
        try {
            return response()->json([
                'status'  => 0,
                'message' => $message,
                'error'   => $error,
            ], $status);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 0,
                'message' => 'Failed to generate error response.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}

if (! function_exists('format_date')) {
    /**
     * Format a given date.
     *
     * @param string $date The date to format.
     * @param string $format The desired date format.
     * @return string
     */
    function format_date($date, $format = 'Y-m-d')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}
