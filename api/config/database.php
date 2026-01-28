<?php

class Database {
    private static ?PDO $connection = null;
    
    public static function getConnection(): PDO {
        if (self::$connection === null) {
            $host = 'localhost';
            $port = 5432;
            $dbname = 'auth_database';
            $user = 'tans_user';
            $password = 'tanstack456';
            
            try {
                $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
                
                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                error_log('Database connection failed: ' . $e->getMessage());
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => ['message' => 'Database connection failed', 'code' => 'DATABASE_ERROR']]);
                exit;
            }
        }
        
        return self::$connection;
    }
}