<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class UserRepository {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Create a new user
     * 
     * @param array $userData User data (email, password_hash)
     * @return User|null Created user or null on failure
     */
    public function create(array $userData): ?User {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO users (email, password_hash)
                VALUES (:email, :password_hash)
                RETURNING id, email, password_hash, created_at, updated_at
            ");
            
            $stmt->execute([
                ':email' => $userData['email'],
                ':password_hash' => $userData['password_hash']
            ]);
            
            $row = $stmt->fetch();
            
            if ($row) {
                return User::fromArray($row);
            }
            
            return null;
        } catch (PDOException $e) {
            error_log('User creation failed: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Find user by email
     * 
     * @param string $email User email
     * @return User|null User or null if not found
     */
    public function findByEmail(string $email): ?User {
        try {
            $stmt = $this->db->prepare("
                SELECT id, email, password_hash, created_at, updated_at
                FROM users
                WHERE email = :email
            ");
            
            $stmt->execute([':email' => $email]);
            
            $row = $stmt->fetch();
            
            if ($row) {
                return User::fromArray($row);
            }
            
            return null;
        } catch (PDOException $e) {
            error_log('User lookup failed: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Find user by ID
     * 
     * @param int $id User ID
     * @return User|null User or null if not found
     */
    public function findById(int $id): ?User {
        try {
            $stmt = $this->db->prepare("
                SELECT id, email, password_hash, created_at, updated_at
                FROM users
                WHERE id = :id
            ");
            
            $stmt->execute([':id' => $id]);
            
            $row = $stmt->fetch();
            
            if ($row) {
                return User::fromArray($row);
            }
            
            return null;
        } catch (PDOException $e) {
            error_log('User lookup failed: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Check if email exists
     * 
     * @param string $email Email to check
     * @return bool True if email exists
     */
    public function emailExists(string $email): bool {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count
                FROM users
                WHERE email = :email
            ");
            
            $stmt->execute([':email' => $email]);
            
            $result = $stmt->fetch();
            
            return $result['count'] > 0;
        } catch (PDOException $e) {
            error_log('Email check failed: ' . $e->getMessage());
            return false;
        }
    }
}
