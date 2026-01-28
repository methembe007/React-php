<?php

class PasswordService {
    private const COST = 12;
    
    /**
     * Hash a password using bcrypt
     * 
     * @param string $password Plain text password
     * @return string Hashed password
     */
    public function hash(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => self::COST]);
    }
    
    /**
     * Verify a password against a hash
     * 
     * @param string $password Plain text password
     * @param string $hash Hashed password
     * @return bool True if password matches hash
     */
    public function verify(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
    
    /**
     * Check if a password hash needs to be rehashed
     * 
     * @param string $hash Hashed password
     * @return bool True if hash needs rehashing
     */
    public function needsRehash(string $hash): bool {
        return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => self::COST]);
    }
}
