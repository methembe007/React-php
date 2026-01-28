<?php

require_once __DIR__ . '/../services/JWTService.php';
require_once __DIR__ . '/../utils/Response.php';

class AuthMiddleware {
    private JWTService $jwtService;
    
    public function __construct() {
        $this->jwtService = new JWTService();
    }
    
    /**
     * Handle authentication middleware
     * 
     * @return array|null User data from token or null if unauthorized
     */
    public function handle(): ?array {
        $token = $this->extractToken();
        
        if (!$token) {
            $this->sendUnauthorized('Missing authentication token');
            return null;
        }
        
        $payload = $this->jwtService->validate($token);
        
        if (!$payload) {
            $this->sendUnauthorized('Invalid or expired token');
            return null;
        }
        
        return $payload;
    }
    
    /**
     * Extract token from Authorization header
     * 
     * @return string|null Token or null if not found
     */
    private function extractToken(): ?string {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization'])) {
            return null;
        }
        
        $authHeader = $headers['Authorization'];
        
        // Check for Bearer token format
        if (preg_match('/Bearer\s+(.+)/', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    
    /**
     * Send unauthorized response
     * 
     * @param string $message Error message
     * @return void
     */
    private function sendUnauthorized(string $message): void {
        Response::error($message, 'UNAUTHORIZED', 401);
    }
}
