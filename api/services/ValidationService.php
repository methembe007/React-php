<?php

class ValidationService {
    /**
     * Validate email format
     * 
     * @param string $email Email to validate
     * @return bool True if valid email
     */
    public function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate password complexity
     * 
     * @param string $password Password to validate
     * @return array Array with 'valid' boolean and 'errors' array
     */
    public function validatePassword(string $password): array {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Sanitize input to prevent XSS
     * 
     * @param string $input Input to sanitize
     * @return string Sanitized input
     */
    public function sanitizeInput(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate registration data
     * 
     * @param array $data Registration data
     * @return array Array with 'valid' boolean and 'errors' array
     */
    public function validateRegistrationData(array $data): array {
        $errors = [];
        
        // Check required fields
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!$this->validateEmail($data['email'])) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } else {
            $passwordValidation = $this->validatePassword($data['password']);
            if (!$passwordValidation['valid']) {
                $errors['password'] = $passwordValidation['errors'];
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Validate login data
     * 
     * @param array $data Login data
     * @return array Array with 'valid' boolean and 'errors' array
     */
    public function validateLoginData(array $data): array {
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!$this->validateEmail($data['email'])) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}
