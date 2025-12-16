<?php
// api_response.php - Helper for consistent API responses
header('Content-Type: application/json');

class ApiResponse
{
    public static function success($message, $data = null, $code = 200)
    {
        http_response_code($code);
        $response = [
            'success' => true,
            'message' => $message
        ];
        if ($data !== null) {
            $response['data'] = $data;
        }
        return json_encode($response);
    }

    public static function error($message, $code = 400)
    {
        http_response_code($code);
        return json_encode([
            'success' => false,
            'message' => $message
        ]);
    }
}
