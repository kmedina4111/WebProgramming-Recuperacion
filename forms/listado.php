<?php
    include("../conexion/conexion.php");
    //01. Listado General PRODUCTOS
    echo "<h3>1. LISTADO GENERAL DE PRODUCTOS</h3>";
    try {
        // listar tods los produtos
        $stmt = $conexion->query("SELECT idProd, nombre, punitario, stock, descripcion, foto, idcat FROM producto");
        // fetchAll() recupera todas las filas en un array
        $filas = $stmt->fetchAll();
        if (count($filas) > 0) {
            foreach ($filas as $fila) {
                echo "Id: " . $fila["idProd"] . "<br>";
                echo "Nombre: " . $fila["nombre"] . "<br>";
                echo "Precio: " . $fila["punitario"] . "<br>";
                echo "Stock: " . $fila["stock"] . "<br>";
                echo "Descripcion: " . $fila["descripcion"] . "<br>";
                echo "Foto: " . $fila["foto"] . "<br>";
                echo "Categoria: " . $fila["idcat"] . "<br><br>";
            }
        } else {
            echo "0 resultados";
        }
    } catch (PDOException $e) {
        echo "Error al seleccionar: " . $e->getMessage();
    }

    //02. stock valorado de PRODUCTOS
    echo "<h3>2. STOCK VALORADO DE PRODUCTOS</h3>";
    try {
        $stmt = $conexion->query("SELECT idProd, nombre, punitario * stock AS stockValorado FROM producto");
        // fetchAll() recupera todas las filas en un array
        $filas = $stmt->fetchAll();

        if (count($filas) > 0) {
            foreach ($filas as $fila) {
                echo "Codigo: " . $fila["idProd"] . "<br>";
                echo "Nombre: " . $fila["nombre"] . "<br>";
                echo "Stock valorado: " . $fila["stockValorado"] . "<br><br>";
            }
        } else {
            echo "0 resultados";
        }
    } catch (PDOException $e) {
        echo "Error al seleccionar: " . $e->getMessage();
    }
?>
