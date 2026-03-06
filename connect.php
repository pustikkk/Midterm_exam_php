<?php
$host = "127.0.0.1"; //hostname
$db = "event_manager"; //database name
$user = "root"; //username for infinityFree server
$password = "root"; //password for infinityFree server
$port = 3306; // port


$dsn = "mysql:host=$host;port=$port;dbname=$db;";


try {
    $pdo = new PDO ($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}

catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

