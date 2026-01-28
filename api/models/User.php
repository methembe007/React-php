<?php

class User {
    public int $id;
    public string $email;
    public string $password_hash;
    public string $created_at;
    public ?string $updated_at;
    
    /**
     * Create User instance from database row
     * 
     * @param array $data Database row data
     * @return User
     */
    public static function fromArray(array $data): User {
        $user = new self();
        $user->id = (int) $data['id'];
        $user->email = $data['email'];
        $user->password_hash = $data['password_hash'];
        $user->created_at = $data['created_at'];
        $user->updated_at = $data['updated_at'] ?? null;
        
        return $user;
    }
    
    /**
     * Convert user to array (includes all fields)
     * 
     * @return array
     */
    public function toArray(): array {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'password_hash' => $this->password_hash,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
    
    /**
     * Convert user to public array (excludes password_hash)
     * 
     * @return array
     */
    public function toPublicArray(): array {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
