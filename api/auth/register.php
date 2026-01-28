<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../services/ValidationService.php';
require_once __DIR__ . '/../services/PasswordService.php';
require_once __DIR__ . '/../services/JWTService.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';

try {
    // Only allow POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        Response::error('Method not allowed', 'METHOD_NOT_ALLOWED', 405);
    }
    
    // Get request data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        Response::error('Invalid JSON', 'INVALID_JSON', 400);
    }
    
    // Validate input
    $validator = new ValidationService();
    $validation = $validator->validateRegistrationData($data);
    
    if (!$validation['valid']) {
        ErrorHandler::handleValidationErrors($validation['errors']);
    }
    
    // Sanitize email
    $email = $validator->sanitizeInput($data['email']);
    $password = $data['password'];
    
    // Check if email already exists
    $userRepo = new UserRepository();
    if ($userRepo->emailExists($email)) {
        Response::error('Email already exists', 'EMAIL_EXISTS', 409);
    }
    
    // Hash password
    $passwordService = new PasswordService();
    $passwordHash = $passwordService->hash($password);
    
    // Create user
    $user = $userRepo->create([
        'email' => $email,
        'password_hash' => $passwordHash
    ]);
    
    if (!$user) {
        Response::error('Failed to create user', 'USER_CREATION_FAILED', 500);
    }
    
    // Generate JWT token
    $jwtService = new JWTService();
    $token = $jwtService->generate([
        'user_id' => $user->id,
        'email' => $user->email
    ]);
    
    // Return success response
    Response::success([
        'user' => $user->toPublicArray(),
        'token' => $token
    ], 201);
    
} catch (Throwable $e) {
    ErrorHandler::handle($e);
}
