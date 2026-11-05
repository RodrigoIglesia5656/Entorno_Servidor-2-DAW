<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario POST</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <form action="gestionDirectorio.php" method="post" enctype="multipart/form-data">
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">
        </div>
        <div>
            <label for="directorio">Seleccionar Directorio</label>
            <input type="file" id="archivo" name="archivos[]" accept="image/png, image/jpg, image/jpeg, image/gif" webkitdirectory multiple>
        </div>
        <input type="submit" value="Subir directorio">
    </form>
</body>

</html>