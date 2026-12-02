<?php
    include("../conexion/conexion.php");
    try {
    // script sql para crear la tabla producto
    $sql = "CREATE TABLE IF NOT EXISTS `producto` (
        `idProd` int(6) NOT NULL AUTO_INCREMENT,
        `nombre` VARCHAR(100) NULL,
        `punitario` DECIMAL(7,2) NULL,
        `stock` INT(5) NULL,
        `descripcion` TEXT NULL,
        `foto` VARCHAR(60) NULL,
        `idcat` INT(6) NULL,
        PRIMARY KEY (`idprod`),
        FOREIGN KEY (`idcat`) REFERENCES `categoria`(`idcat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci";
    // ejecucion para crear la tabla
    $conexion->exec($sql);
    echo "La tabla producto se creo correctamente";
    } catch (PDOException $e) {
    echo "Error al crear la tabla: " . $e->getMessage();
    }
    // cierre del pdo
    $conexion = null;
?>
