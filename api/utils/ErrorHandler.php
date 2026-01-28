<?php

require_once __DIR__ . '/Response.php';

class ErrorHandler {
    /**
     * Handle exceptions
     * 
     * @param Throwable $e Exception to handle
     * @return void
     */
    public static function handle(Throwable $e): void {
        self::logError($e);
        
        // Don't expose internal error details in production
        $message = 'An internal server error occurred';
        $code = 'SERVER_ERROR';
        
        Response::error($message, $code, 500);
    }
    
    /**
     * Handle validation errors
     * 
     * @param array $errors Validation errors
     * @return void
     */
    public static function handleValidationErrors(array $errors): void {
        Response::error(
            'Validation failed',
            'VALIDATION_ERROR',
            400,
            $errors
        );
    }
    
    /**
     * Log error to error log
     * 
     * @param Throwable $e Exception to log
     * @return void
     */
    private static function logError(Throwable $e): void {
        $message = sprintf(
            "[%s] %s in %s:%d\nStack trace:\n%s",
            date('Y-m-d H:i:s'),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        
        error_log($message);
    }
}
