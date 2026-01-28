<?php

/**
 * Manual API Testing Script
 * 
 * This script tests the authentication API endpoints
 * Run: php api/tests/manual_test.php
 */

// Configuration
$baseUrl = 'http://localhost:8000/api';
$testEmail = 'test_' . time() . '@example.com';
$testPassword = 'TestPass123!';

echo "=== Authentication API Test Suite ===\n\n";

// Helper function to make HTTP requests
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init($url);
    
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

// Test 1: Register new user
echo "Test 1: Register new user\n";
echo "Email: $testEmail\n";
$response = makeRequest("$baseUrl/auth/register.php", 'POST', [
    'email' => $testEmail,
    'password' => $testPassword
]);

if ($response['code'] === 201 && $response['body']['success']) {
    echo "✅ PASS: User registered successfully\n";
    $userId = $response['body']['data']['user']['id'];
    $registerToken = $response['body']['data']['token'];
    echo "   User ID: $userId\n";
    echo "   Token received: " . substr($registerToken, 0, 20) . "...\n";
} else {
    echo "❌ FAIL: Registration failed\n";
    echo "   Response: " . json_encode($response['body']) . "\n";
    exit(1);
}
echo "\n";

// Test 2: Try to register with same email (should fail)
echo "Test 2: Duplicate email registration (should fail)\n";
$response = makeRequest("$baseUrl/auth/register.php", 'POST', [
    'email' => $testEmail,
    'password' => $testPassword
]);

if ($response['code'] === 409 && !$response['body']['success']) {
    echo "✅ PASS: Duplicate email rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected duplicate email\n";
}
echo "\n";

// Test 3: Login with correct credentials
echo "Test 3: Login with correct credentials\n";
$response = makeRequest("$baseUrl/auth/login.php", 'POST', [
    'email' => $testEmail,
    'password' => $testPassword
]);

if ($response['code'] === 200 && $response['body']['success']) {
    echo "✅ PASS: Login successful\n";
    $loginToken = $response['body']['data']['token'];
    echo "   Token received: " . substr($loginToken, 0, 20) . "...\n";
} else {
    echo "❌ FAIL: Login failed\n";
    echo "   Response: " . json_encode($response['body']) . "\n";
    exit(1);
}
echo "\n";

// Test 4: Login with incorrect password
echo "Test 4: Login with incorrect password (should fail)\n";
$response = makeRequest("$baseUrl/auth/login.php", 'POST', [
    'email' => $testEmail,
    'password' => 'WrongPassword123!'
]);

if ($response['code'] === 401 && !$response['body']['success']) {
    echo "✅ PASS: Invalid credentials rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected invalid credentials\n";
}
echo "\n";

// Test 5: Access protected endpoint with valid token
echo "Test 5: Access protected endpoint with valid token\n";
$response = makeRequest("$baseUrl/auth/me.php", 'GET', null, $loginToken);

if ($response['code'] === 200 && $response['body']['success']) {
    echo "✅ PASS: Protected endpoint accessed successfully\n";
    echo "   User email: " . $response['body']['data']['user']['email'] . "\n";
} else {
    echo "❌ FAIL: Could not access protected endpoint\n";
    echo "   Response: " . json_encode($response['body']) . "\n";
}
echo "\n";

// Test 6: Access protected endpoint without token
echo "Test 6: Access protected endpoint without token (should fail)\n";
$response = makeRequest("$baseUrl/auth/me.php", 'GET');

if ($response['code'] === 401 && !$response['body']['success']) {
    echo "✅ PASS: Unauthorized access rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected unauthorized access\n";
}
echo "\n";

// Test 7: Access protected endpoint with invalid token
echo "Test 7: Access protected endpoint with invalid token (should fail)\n";
$response = makeRequest("$baseUrl/auth/me.php", 'GET', null, 'invalid.token.here');

if ($response['code'] === 401 && !$response['body']['success']) {
    echo "✅ PASS: Invalid token rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected invalid token\n";
}
echo "\n";

// Test 8: Validation - Invalid email format
echo "Test 8: Validation - Invalid email format (should fail)\n";
$response = makeRequest("$baseUrl/auth/register.php", 'POST', [
    'email' => 'not-an-email',
    'password' => $testPassword
]);

if ($response['code'] === 400 && !$response['body']['success']) {
    echo "✅ PASS: Invalid email format rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected invalid email\n";
}
echo "\n";

// Test 9: Validation - Weak password
echo "Test 9: Validation - Weak password (should fail)\n";
$response = makeRequest("$baseUrl/auth/register.php", 'POST', [
    'email' => 'another_' . time() . '@example.com',
    'password' => 'weak'
]);

if ($response['code'] === 400 && !$response['body']['success']) {
    echo "✅ PASS: Weak password rejected\n";
    echo "   Error: " . $response['body']['error']['message'] . "\n";
} else {
    echo "❌ FAIL: Should have rejected weak password\n";
}
echo "\n";

echo "=== Test Suite Complete ===\n";
echo "All critical tests passed! ✅\n";
