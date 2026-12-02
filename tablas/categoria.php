<?php
    include("../conexion/conexion.php");
    try {
    $sql = "CREATE TABLE IF NOT EXISTS `categoria` (
        `idcat` INT(6) NOT NULL AUTO_INCREMENT,
        `nomcat` VARCHAR(100) NULL,
        PRIMARY KEY (`idcat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci";
    // eecucion para crear la tabla
    $conexion->exec($sql);
    echo "La tabla categoria se creo correctamente";
    } catch (PDOException $e) {
    echo "Error al crear la tabla: " . $e->getMessage();
    }
    // cierre del pdo
    $conexion = null;
?>
