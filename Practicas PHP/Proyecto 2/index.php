<?php
    $uname = $dni = $email = $tlf = $pass = "";
    $mostrarDatos = false;
    $error = "";
    $code = 0;
?>

<?php
    //Limpia una caxdena de texto antes de validarla
    function filtrado ($datos){

        $datos = trim($datos);
        $datos = stripslashes($datos);
        $datos = htmlspecialchars($datos);
        return $datos;
    }

    function validarFormulario(array $d)
    {
    //UNAME
    if(empty($d['uname'])) {
        return ['error' => 'Introduce tu nombre', 'code'=> 1];
    }
    if(!ctype_alpha($d['uname'])) {
        return ['error' => 'El nombre solo puede contener letras', 'code' => 1];
    }

    //DNI 
    if(empty($d['dni'])) {
        return ['error' => 'Introduce tu DNI', 'code'=> 2];
    }
     if (!preg_match('/^[0-9]{8}[A-Z]{1}$/', $d['dni'])) {
        return ['error' => 'El DNI debe tener 8 dígitos y 1 letra mayúscula', 'code' => 2];
    }

     //Separamos los 8 numeros de la letra
    $numeros = substr($d['dni'],0,8);
    $letra = substr ($d['dni'], -1);

    //Letra que le corresponde: resto de dividir entre 23 = posicion en esta cadena
    $letraCorrecta = substr ('TRWAGMYFPDXBNJZSQVHLCKE', $numeros % 23, 1);

    if($letra !== $letraCorrecta) {
        return ['error' => 'La letra del dni no es correcta','code' => 2];
    }
    //EMAIL
    if(empty($d['email'])) {
        return ['error' => 'Introduce tu email', 'code'=> 3];
    }
    if(!filter_var($d['email'], FILTER_VALIDATE_EMAIL)){ 
    return ['error' => 'El formato no es válido', 'code' => 3]; 
}
    //TELEFONO
    if(empty($d['tlf'])) {
        return ['error' => 'Introduce tu telefono', 'code'=> 4];
    }
     if(!is_numeric($d['tlf'])) {
    return ['error' => 'Debes introducir solo números', 'code' => 4];
   }
   if(!strlen($d['tlf'],9)){
    return ['error' => 'El numero debe empezar por 6, 7 o 9', 'code' => 4];
   }

    //CONTRASEÑA
    if(empty($d['pass'])) {
        return ['error' => 'Introduce tu Contraseña', 'code'=> 5];
    }
  
    return null;
    }

?>
<?php
    //Variables de la página: vacias la primera vez que se carga
    $uname = $dni = $email = $tlf = $pass = "";
    //Indica si hay que mostrar la tabla de datos en lugar del formulario
    $mostrarDatos = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $uname = filtrado($_POST['uname'] ?? '');
        $dni   = filtrado($_POST['dni'] ?? '');
        $email = filtrado($_POST['email'] ?? '');
        $tlf   = filtrado($_POST['tlf'] ?? '');
        $pass  = filtrado($_POST['pass'] ?? '');

        $resultado = validarFormulario([
            'uname' => $uname,
            'dni' => $dni,
            'email' => $email,
            'tlf' => $tlf,
            'pass' => $pass,
        ]);
    if($resultado === null){
        $mostrarDatos = true;
    } else {
        $error = $resultado ['error'];
        $code = $resultado ['code'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario con validación</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <section>
        <article>
            <?php if ($mostrarDatos): ?>

                <!-- Tabla con los datos procesados -->
                <h2>Datos recibidos</h2>
                <table border="1">
                    <thead>
                        <tr>
                            <th>Campo</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Usuario</td>
                            <td><?= $uname ?></td>
                        </tr>
                        <tr>
                            <td>DNI</td>
                            <td><?= $dni ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><?= $email ?></td>
                        </tr>
                        <tr>
                            <td>Teléfono</td>
                            <td><?= $tlf ?></td>
                        </tr>
                        <tr>
                            <td>Contraseña</td>
                            <td><?= $pass ?></td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <a class="boton" href="index.php">Volver al formulario</a>

            <?php else: ?>
                <form method = "post" action="">
                    <?php if($error !== ''): ?>
                        <div class="error"><?= $error ?></div>
                    <?php endif; ?>

                <form method="post" action="">
                    <input type="text" name="uname" placeholder="Usuario" value="<?= $uname ?>"
                    <?= $code == 1 ? 'autofocus' : '' ?>>

                    <input type="text" name="dni" placeholder="DNI" value="<?= $dni ?>"
                    <?= $code == 2 ? 'autofocus' : '' ?>>

                    <input type="text" name="email" placeholder="Email" value="<?= $email ?>"
                    <?= $code == 3 ? 'autofocus' : '' ?>>

                    <input type="text" name="tlf" placeholder="Teléfono" value="<?= $tlf ?>"
                    <?= $code == 4 ? 'autofocus' : '' ?>>

                    <input type="text" name="pass" placeholder="Contraseña"
                    <?= $code == 5 ? 'autofocus' : '' ?>>
                    <button type = "submit">Registrarse</button>
                </form>
            <?php endif; ?>
        </article>
    </section>
</body>
</html>

