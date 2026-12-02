<?php
    $servername = "127.0.0.1";
    $port = "8889";
    $username = "root";
    $password = "root";
    try {
    $conexion = new PDO("mysql:host={$servername};port={$port}", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE DATABASE IF NOT EXISTS `RecupData` CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci";
    // ejecucin para crear la base de datos
    $conexion->exec($sql);
    echo "La base de datos RecupData se creo correctamente";
    } catch (PDOException $e) {
    echo "Error al crear la base de datos: " . $e->getMessage();
    }
    // cierre del pdo
    $conexion = null;
?>
