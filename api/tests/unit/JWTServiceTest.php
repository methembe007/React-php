<?php

require_once __DIR__ . '/../../services/JWTService.php';

use PHPUnit\Framework\TestCase;

class JWTServiceTest extends TestCase {
    private JWTService $jwtService;
    
    protected function setUp(): void {
        $this->jwtService = new JWTService();
    }
    
    public function testGenerateCreatesValidToken(): void {
        $payload = [
            'user_id' => 123,
            'email' => 'test@example.com'
        ];
        
        $token = $this->jwtService->generate($payload);
        
        // JWT has 3 parts separated by dots
        $parts = explode('.', $token);
        $this->assertCount(3, $parts);
    }
    
    public function testGenerateAddsTimestamps(): void {
        $payload = ['user_id' => 123];
        
        $token = $this->jwtService->generate($payload);
        $decoded = $this->jwtService->decode($token);
        
        $this->assertArrayHasKey('iat', $decoded);
        $this->assertArrayHasKey('exp', $decoded);
        $this->assertGreaterThan($decoded['iat'], $decoded['exp']);
    }
    
    public function testValidateReturnPayloadForValidToken(): void {
        $payload = [
            'user_id' => 123,
            'email' => 'test@example.com'
        ];
        
        $token = $this->jwtService->generate($payload);
        $validated = $this->jwtService->validate($token);
        
        $this->assertIsArray($validated);
        $this->assertEquals(123, $validated['user_id']);
        $this->assertEquals('test@example.com', $validated['email']);
    }
    
    public function testValidateReturnsNullForInvalidToken(): void {
        $invalidToken = 'invalid.token.here';
        
        $result = $this->jwtService->validate($invalidToken);
        
        $this->assertNull($result);
    }
    
    public function testValidateReturnsNullForTamperedToken(): void {
        $payload = ['user_id' => 123];
        $token = $this->jwtService->generate($payload);
        
        // Tamper with the token
        $parts = explode('.', $token);
        $parts[1] = base64_encode('{"user_id":999}');
        $tamperedToken = implode('.', $parts);
        
        $result = $this->jwtService->validate($tamperedToken);
        
        $this->assertNull($result);
    }
    
    public function testValidateReturnsNullForExpiredToken(): void {
        // Create a token that's already expired
        $payload = [
            'user_id' => 123,
            'iat' => time() - 100000,
            'exp' => time() - 1
        ];
        
        // We need to manually create an expired token
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", JWT_SECRET, true);
        $signatureEncoded = $this->base64UrlEncode($signature);
        
        $expiredToken = "$headerEncoded.$payloadEncoded.$signatureEncoded";
        
        $result = $this->jwtService->validate($expiredToken);
        
        $this->assertNull($result);
    }
    
    public function testDecodeExtractsPayload(): void {
        $payload = [
            'user_id' => 123,
            'email' => 'test@example.com'
        ];
        
        $token = $this->jwtService->generate($payload);
        $decoded = $this->jwtService->decode($token);
        
        $this->assertEquals(123, $decoded['user_id']);
        $this->assertEquals('test@example.com', $decoded['email']);
    }
    
    // Helper method for testing
    private function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
