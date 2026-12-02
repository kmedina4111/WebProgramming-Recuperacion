<?php
    require_once '../conexion/conexion.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre         = $_POST['nombre'];
        $punitario      = $_POST['punitario'];
        $stock          = $_POST['stock'];
        $descripcion    = $_POST['descripcion'];
        $idcat          = $_POST['idcat'];
        $nombreFoto     = null;
        // se proesa la subida del archivo de imagen
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            // esto genera unun nombre unico para evitar duplicados
            $nombreFoto = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../conexion/imgs/' . $nombreFoto);
        }
        $sql = "INSERT INTO producto (nombre, punitario, stock, descripcion, foto, idcat) VALUES (:nombre, :punitario, :stock, :descripcion, :foto, :idcat)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':nombre'      => $nombre,
            ':punitario'   => $punitario,
            ':stock'       => $stock,
            ':descripcion' => $descripcion,
            ':foto'        => $nombreFoto,
            ':idcat'       => $idcat
        ]);

        header('Location: form01.php');
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container">
        <section>
            <article>
                <h1 class="mt-5">Registrar Producto</h1>
                <form action="form01.php" method="post" enctype="multipart/form-data">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre">
                    <label class="form-label">Precio unitario</label>
                    <input type="number" class="form-control" name="punitario" step="0.01">
                    <label class="form-label">Stock</label>
                    <input type="number" class="form-control" name="stock">
                    <label class="form-label">Descripcion</label>
                    <textarea class="form-control" name="descripcion"></textarea>
                    <label class="form-label">Foto</label>
                    <input type="file" class="form-control" name="foto">
                    <label class="form-label">Id Categoria</label>
                    <input type="number" class="form-control" name="idcat">
                    <button type="submit" class="btn btn-primary mt-3">Guardar</button>
                </form>
            </article>
        </section>
    </main>
</body>
</html>
