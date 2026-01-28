<?php

/**
 * CORS Configuration
 * 
 * Configure Cross-Origin Resource Sharing headers
 * Update CORS_ORIGIN in production to match your frontend domain
 */

// Allow requests from frontend (update in production)
$allowedOrigins = [
    'http://localhost:3000',
    'http://localhost:5173',
    'http://localhost:8080'
];

// Get the origin from the request
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Check if origin is allowed
if (in_array($origin, $allowedOrigins)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    // Default to first allowed origin or wildcard for development
    header('Access-Control-Allow-Origin: *');
}

// Allow credentials
header('Access-Control-Allow-Credentials: true');

// Allowed methods
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

// Allowed headers
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Max age for preflight cache (24 hours)
header('Access-Control-Max-Age: 86400');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
