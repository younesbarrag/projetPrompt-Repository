<?php
$host = 'localhost';
$db   = 'prompt_repository';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
       
    ]);
} catch (PDOException $e) {
    die("Database Connection Failed.");
}

?>