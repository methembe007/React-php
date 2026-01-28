<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';

try {
    // Only allow GET requests
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        Response::error('Method not allowed', 'METHOD_NOT_ALLOWED', 405);
    }
    
    // Authenticate user
    $authMiddleware = new AuthMiddleware();
    $userData = $authMiddleware->handle();
    
    if (!$userData) {
        // Middleware already sent error response
        exit;
    }
    
    // Get user from database
    $userRepo = new UserRepository();
    $user = $userRepo->findById($userData['user_id']);
    
    if (!$user) {
        Response::error('User not found', 'USER_NOT_FOUND', 404);
    }
    
    // Return user data
    Response::success([
        'user' => $user->toPublicArray()
    ]);
    
} catch (Throwable $e) {
    ErrorHandler::handle($e);
}
