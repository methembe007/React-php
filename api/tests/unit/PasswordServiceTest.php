<?php

require_once __DIR__ . '/../../services/PasswordService.php';

use PHPUnit\Framework\TestCase;

class PasswordServiceTest extends TestCase {
    private PasswordService $passwordService;
    
    protected function setUp(): void {
        $this->passwordService = new PasswordService();
    }
    
    public function testHashCreatesValidBcryptHash(): void {
        $password = 'TestPassword123!';
        $hash = $this->passwordService->hash($password);
        
        // Bcrypt hashes start with $2y$ and are 60 characters long
        $this->assertStringStartsWith('$2y$', $hash);
        $this->assertEquals(60, strlen($hash));
    }
    
    public function testHashCreatesDifferentHashesForSamePassword(): void {
        $password = 'TestPassword123!';
        $hash1 = $this->passwordService->hash($password);
        $hash2 = $this->passwordService->hash($password);
        
        // Same password should produce different hashes due to salt
        $this->assertNotEquals($hash1, $hash2);
    }
    
    public function testVerifyReturnsTrueForCorrectPassword(): void {
        $password = 'TestPassword123!';
        $hash = $this->passwordService->hash($password);
        
        $result = $this->passwordService->verify($password, $hash);
        
        $this->assertTrue($result);
    }
    
    public function testVerifyReturnsFalseForIncorrectPassword(): void {
        $password = 'TestPassword123!';
        $wrongPassword = 'WrongPassword456!';
        $hash = $this->passwordService->hash($password);
        
        $result = $this->passwordService->verify($wrongPassword, $hash);
        
        $this->assertFalse($result);
    }
    
    public function testNeedsRehashReturnsFalseForCurrentHash(): void {
        $password = 'TestPassword123!';
        $hash = $this->passwordService->hash($password);
        
        $result = $this->passwordService->needsRehash($hash);
        
        $this->assertFalse($result);
    }
    
    public function testNeedsRehashReturnsTrueForOldHash(): void {
        // Create hash with lower cost factor
        $oldHash = password_hash('TestPassword123!', PASSWORD_BCRYPT, ['cost' => 10]);
        
        $result = $this->passwordService->needsRehash($oldHash);
        
        $this->assertTrue($result);
    }
}
