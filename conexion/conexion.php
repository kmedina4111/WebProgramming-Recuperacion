<?php
    $servername = "127.0.0.1";
    $port = "8889";
    $username = "root";
    $password = "root";
    $dbname = "RecupData";
    try {
        $dsn = "mysql:host={$servername};port={$port};dbname={$dbname};charset=utf8mb4";
        $conexion = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]);
    } catch (PDOException $e) {
        die("FALLO: " . $e->getMessage());
    }
?>