<?php
    echo "<h3>Contenido del \$_FILES</h3>";

    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

    echo "<h3>Contenido del \$_POST</h3>";

    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

   

    $nombreTemporal = $_FILES['archivo']['tmp_name'];
    $nombreArchivo = $_FILES['archivo']['name'];

    $carpetaDestino = "imagenes/";

    if(move_uploaded_file($nombreTemporal, $carpetaDestino. $nombreArchivo)){
        echo "<p>Archivo subido con éxito a la carpeta 'imagenes' </p>";
        echo "<img width = '300' src='$carpetaDestino$nombreArchivo' alt='$nombreArchivo'></p>";

    } else {
        echo "<p>Error al mover el archivo</p>";
    }
 ?>