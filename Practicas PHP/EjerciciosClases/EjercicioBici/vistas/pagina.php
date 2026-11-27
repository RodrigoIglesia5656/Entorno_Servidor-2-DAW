<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>BiciRuta - Alquiler de bicicletas</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" type="image/png" href="img/bici.png">
</head>

<body>
    <h1><img src="img/bici.png" alt="" class="icono"> BiciRuta</h1>

    <?php if ($alquiler !== null): ?>
        <?php require 'vistas/ticket.php'; ?>
        <p><a href="index.php">Hacer otro alquiler</a></p>
    <?php else: ?>
        <?php require 'vistas/formulario.php'; ?>
    <?php endif; ?>
</body>

</html>
