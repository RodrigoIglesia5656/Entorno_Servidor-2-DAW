<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario POST</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <form action="gestionFichero.php" method="post" enctype="multipart/form-data">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre">

        <label for="archivo">Seleccionar archivo (.png, .jpg, .jpeg o .gif)</label>
        <input type="file" id="archivo" name="archivo" accept="image/png, image/jpg, image/jpeg, image/gif">

        <input type="submit" value="Subir archivo">
    </form>
</body>

</html>