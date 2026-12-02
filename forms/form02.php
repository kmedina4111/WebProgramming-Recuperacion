<?php
    require_once '../conexion/conexion.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nomcat = $_POST['nomcat'];

        $sql = "INSERT INTO categoria (nomcat) VALUES (:nomcat)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([ ':nomcat' => $nomcat ]);

        header('Location: form02.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container mt-4">
        <section>
            <article>
                <h1>Registrar Categoria</h1>
                <form action="form02.php" method="post">
                    <div class="mb-3">
                        <label for="nomcat" class="form-label">Nombre de la categoria</label>
                        <input type="text" class="form-control" id="nomcat" name="nomcat" maxlength="100" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </form>
            </article>
        </section>
    </main>
</body>
</html>
