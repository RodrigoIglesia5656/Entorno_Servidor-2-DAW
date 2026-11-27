<?php
    declare(strict-types=1);
    
    require_once 'Perro.php';

    $perro = new Perro();
    $perro -> setNombre('Pepito');
    $perro -> setRaza('Labrador');
    $perro -> setEdad( 3 );
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perros</title>
</head>
<body>
    <header><h1>Clase Perro</h1></header>
    <h2> 1. Un perro </h2>

    <p><?= htmlspecialchars($perro->getInformacion()) ?></p>
   
    <p><?= htmlspecialchars($perro->ladrar()) ?></p>

    <p><strong>Después de cumplir años:</strong></p>
    <p><?= htmlspecialchars($perro -> cumplirAnios()) ?></p>
    <p><?= htmlspecialchars($perro->getInformacion()) ?></p>


    <h2>2.Validacion en los setters</h2>
    <ul>
        <li>setEdad(-3): <?= $perro->setEdad(-3) ? 'Aceptado' : 'Rechazado' ?></li>
        <li>setEdad(30): <?= $perro->setEdad(30) ? 'Aceptado' : 'Rechazado' ?></li>
        <li>setNombre(' '): <?= $perro->setNombre(' ') ? 'Aceptado' : 'Rechazado' ?></li>
        <li>setEdad(10): <?= $perro->setEdad(10) ? 'Aceptado' : 'Rechazado' ?></li>

    <h2>3.La perrera</h2>
    <?php
        $datos = [
        ['Pepito', 'Labrador', 3],
        ['Luna', 'Border Collie', 5],
        ['Toby', 'Beagle', 1],
        ['Rex', 'Pastor alemán', 30],
        ['Kira', 'Labrador', 8],
        ['', 'Caniche', 4],
        ['Coco', 'Beagle', 2],
    ];

    $perros = [];
    $avisos = [];

    foreach($datos as [$nombre, $raza, $edad]) {
        $perro = new Perro();

        if ($perro -> setNombre($nombre) && $perro -> setRaza($raza) && $perro -> setEdad($edad)) {
            $perros[] = $perro;
        } else {
            $avisos[] = "No se ha añadido [nombre: '{$nombre}', raza '{$raza}', edad '{$edad}']: algun dato no es válido.";
            return false;
        }
    }
    ?>
    </body>
</html>