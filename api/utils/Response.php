<?php

class Response {
    /**
     * Send a success response
     * 
     * @param mixed $data Response data
     * @param int $statusCode HTTP status code
     * @return void
     */
    public static function success($data, int $statusCode = 200): void {
        self::send([
            'success' => true,
            'data' => $data
        ], $statusCode);
    }
    
    /**
     * Send an error response
     * 
     * @param string $message Error message
     * @param string $code Error code
     * @param int $statusCode HTTP status code
     * @param array|null $details Additional error details
     * @return void
     */
    public static function error(string $message, string $code, int $statusCode = 400, ?array $details = null): void {
        $error = [
            'message' => $message,
            'code' => $code
        ];
        
        if ($details !== null) {
            $error['details'] = $details;
        }
        
        self::send([
            'success' => false,
            'error' => $error
        ], $statusCode);
    }
    
    /**
     * Send JSON response
     * 
     * @param array $data Response data
     * @param int $statusCode HTTP status code
     * @return void
     */
    private static function send(array $data, int $statusCode): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
