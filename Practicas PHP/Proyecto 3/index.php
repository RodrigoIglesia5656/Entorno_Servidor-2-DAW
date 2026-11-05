<?php
    include 'funciones/misfunciones.php';
    $error = "";
    $code = 0;
    //Variables de la página: vacias la primera vez que se carga
    $uname = $dni = $email = $tlf = $pass = "";
    //Indica si hay que mostrar la tabla de datos en lugar del formulario
    $mostrarDatos = false;
    
    if (isset($_POST['registrar'])) {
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


include 'vistas/cabecera.php';

 if ($mostrarDatos){
        include 'vistas/datos.php';
 }
    else{
        include 'vistas/formulario.php';
    }

    include 'vistas/piePagina.php';

?>
        

