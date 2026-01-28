<?php

require_once __DIR__ . '/../../services/ValidationService.php';

use PHPUnit\Framework\TestCase;

class ValidationServiceTest extends TestCase {
    private ValidationService $validationService;
    
    protected function setUp(): void {
        $this->validationService = new ValidationService();
    }
    
    // Email Validation Tests
    
    public function testValidateEmailReturnsTrueForValidEmail(): void {
        $validEmails = [
            'test@example.com',
            'user.name@example.co.uk',
            'user+tag@example.com',
            'user_name@example-domain.com'
        ];
        
        foreach ($validEmails as $email) {
            $result = $this->validationService->validateEmail($email);
            $this->assertTrue($result, "Failed for: $email");
        }
    }
    
    public function testValidateEmailReturnsFalseForInvalidEmail(): void {
        $invalidEmails = [
            'not-an-email',
            '@example.com',
            'user@',
            'user @example.com',
            'user@example',
            ''
        ];
        
        foreach ($invalidEmails as $email) {
            $result = $this->validationService->validateEmail($email);
            $this->assertFalse($result, "Should fail for: $email");
        }
    }
    
    // Password Validation Tests
    
    public function testValidatePasswordReturnsTrueForStrongPassword(): void {
        $strongPasswords = [
            'TestPass123!',
            'Secure@Password1',
            'MyP@ssw0rd',
            'C0mpl3x!Pass'
        ];
        
        foreach ($strongPasswords as $password) {
            $result = $this->validationService->validatePassword($password);
            $this->assertTrue($result['valid'], "Failed for: $password");
            $this->assertEmpty($result['errors']);
        }
    }
    
    public function testValidatePasswordReturnsFalseForShortPassword(): void {
        $result = $this->validationService->validatePassword('Short1!');
        
        $this->assertFalse($result['valid']);
        $this->assertContains('Password must be at least 8 characters long', $result['errors']);
    }
    
    public function testValidatePasswordReturnsFalseForNoUppercase(): void {
        $result = $this->validationService->validatePassword('password123!');
        
        $this->assertFalse($result['valid']);
        $this->assertContains('Password must contain at least one uppercase letter', $result['errors']);
    }
    
    public function testValidatePasswordReturnsFalseForNoLowercase(): void {
        $result = $this->validationService->validatePassword('PASSWORD123!');
        
        $this->assertFalse($result['valid']);
        $this->assertContains('Password must contain at least one lowercase letter', $result['errors']);
    }
    
    public function testValidatePasswordReturnsFalseForNoNumber(): void {
        $result = $this->validationService->validatePassword('Password!');
        
        $this->assertFalse($result['valid']);
        $this->assertContains('Password must contain at least one number', $result['errors']);
    }
    
    public function testValidatePasswordReturnsFalseForNoSpecialChar(): void {
        $result = $this->validationService->validatePassword('Password123');
        
        $this->assertFalse($result['valid']);
        $this->assertContains('Password must contain at least one special character', $result['errors']);
    }
    
    // Sanitization Tests
    
    public function testSanitizeInputRemovesHtmlTags(): void {
        $input = '<script>alert("xss")</script>test@example.com';
        
        $result = $this->validationService->sanitizeInput($input);
        
        $this->assertStringNotContainsString('<script>', $result);
        $this->assertStringNotContainsString('</script>', $result);
    }
    
    public function testSanitizeInputEncodesSpecialChars(): void {
        $input = 'test&<>"\'';
        
        $result = $this->validationService->sanitizeInput($input);
        
        $this->assertStringContainsString('&amp;', $result);
        $this->assertStringContainsString('&lt;', $result);
        $this->assertStringContainsString('&gt;', $result);
    }
    
    public function testSanitizeInputTrimsWhitespace(): void {
        $input = '  test@example.com  ';
        
        $result = $this->validationService->sanitizeInput($input);
        
        $this->assertEquals('test@example.com', $result);
    }
    
    // Registration Data Validation Tests
    
    public function testValidateRegistrationDataReturnsTrueForValidData(): void {
        $data = [
            'email' => 'test@example.com',
            'password' => 'TestPass123!'
        ];
        
        $result = $this->validationService->validateRegistrationData($data);
        
        $this->assertTrue($result['valid']);
        $this->assertEmpty($result['errors']);
    }
    
    public function testValidateRegistrationDataReturnsFalseForMissingEmail(): void {
        $data = ['password' => 'TestPass123!'];
        
        $result = $this->validationService->validateRegistrationData($data);
        
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('email', $result['errors']);
    }
    
    public function testValidateRegistrationDataReturnsFalseForInvalidEmail(): void {
        $data = [
            'email' => 'not-an-email',
            'password' => 'TestPass123!'
        ];
        
        $result = $this->validationService->validateRegistrationData($data);
        
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('email', $result['errors']);
    }
    
    public function testValidateRegistrationDataReturnsFalseForWeakPassword(): void {
        $data = [
            'email' => 'test@example.com',
            'password' => 'weak'
        ];
        
        $result = $this->validationService->validateRegistrationData($data);
        
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('password', $result['errors']);
    }
    
    // Login Data Validation Tests
    
    public function testValidateLoginDataReturnsTrueForValidData(): void {
        $data = [
            'email' => 'test@example.com',
            'password' => 'any-password'
        ];
        
        $result = $this->validationService->validateLoginData($data);
        
        $this->assertTrue($result['valid']);
        $this->assertEmpty($result['errors']);
    }
    
    public function testValidateLoginDataReturnsFalseForMissingFields(): void {
        $data = [];
        
        $result = $this->validationService->validateLoginData($data);
        
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('email', $result['errors']);
        $this->assertArrayHasKey('password', $result['errors']);
    }
}
