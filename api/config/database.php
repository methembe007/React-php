

<?php

$host='localhost';
$port=5432;
$dbname='uath_database';
$user='tans_user';
$password='tanstack456';

try {
    $dsn ="pgsql:host=$host;port=$port;dbname=$dbname",
        

    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );


} catch (PDOExcpetion $e) {
    http_response_code(500);
    echo json_encode(['erroe' => 'Database connection failed']);
    exit;
}