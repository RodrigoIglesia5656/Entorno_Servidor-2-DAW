<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Fichero</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" type="image/png" href="css/icono.png">
</head>

<body>
    <h2>Subir Fichero</h2>

    <form action="subir.php" method="POST" enctype="multipart/form-data">
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">
        </div>

        <div>
            <label for="archivo">Seleccionar archivo:</label>
            <!-- Límite de 2 MB (en bytes). Debe ir ANTES del input file -->
            <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
            <input type="file" id="archivo" name="archivo" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf">
        </div>

        <input type="submit" value="Subir Archivo">
    </form>
</body>

</html>