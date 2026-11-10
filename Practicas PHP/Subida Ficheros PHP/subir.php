<?php
// ============================================================
// subir.php
// Recibe el formulario, valida el archivo, lo guarda
// y muestra el resultado.
// ============================================================

$errores = [];     // aquí iremos guardando los mensajes de error
$exito = false;    // pasará a true si el archivo se guarda bien

// Solo trabajamos si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre  = $_POST["nombre"];
    $archivo = $_FILES["archivo"];

    // ---------- PASO 2: VALIDACIONES ----------

    // 1) ¿Ha llegado bien el archivo?
    if ($archivo["error"] !== 0) {

        switch ($archivo["error"]) {
            case 1:
                $errores[] = "El archivo excede el tamaño máximo permitido por la directiva upload_max_filesize del php.ini.";
                break;
            case 2:
                $errores[] = "El archivo excede el tamaño máximo permitido por el formulario (MAX_FILE_SIZE).";
                break;
            case 3:
                $errores[] = "El archivo se subió parcialmente. Inténtalo de nuevo.";
                break;
            case 4:
                $errores[] = "No se ha seleccionado ningún archivo para subir.";
                break;
            case 6:
                $errores[] = "Falta el directorio temporal en el servidor.";
                break;
            case 7:
                $errores[] = "No se pudo escribir el archivo en el disco.";
                break;
            case 8:
                $errores[] = "Una extensión de PHP detuvo la subida del archivo.";
                break;
            default:
                $errores[] = "Error desconocido al subir el archivo.";
        }
    } else {

        // 2) Recogemos los datos del archivo
        $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
        $tipoMime  = mime_content_type($archivo["tmp_name"]);
        $tamanio   = $archivo["size"];

        // 3) Reglas que debe cumplir
        $extensionesPermitidas = ["jpg", "jpeg", "png", "gif", "webp", "pdf"];
        $tiposPermitidos = ["image/jpeg", "image/png", "image/gif", "image/webp", "application/pdf"];
        $tamanioMaximo = 2 * 1024 * 1024; // 2 MB en bytes

        // 4) Comprobamos cada regla
        if (!in_array($extension, $extensionesPermitidas)) {
            $errores[] = "Extensión no permitida ($extension).";
        }

        if (!in_array($tipoMime, $tiposPermitidos)) {
            $errores[] = "Tipo de archivo no permitido ($tipoMime).";
        }

        if ($tamanio > $tamanioMaximo) {
            $errores[] = "El archivo supera el tamaño máximo (2 MB).";
        }

        // ---------- PASO 3: GUARDAR EL ARCHIVO ----------

        // Solo guardamos si NO hay ningún error
        if (empty($errores)) {

            // Nombre único para que dos archivos nunca se pisen
            $nombreUnico = date("Ymd_His") . "_" . uniqid() . "." . $extension;
            //$nombreUnico = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

            // Carpeta de destino (la creamos si no existe)
            $carpeta = "imagenesSubidas/";
            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0755);
            }

            // Movemos el archivo desde la carpeta temporal a la definitiva
            if (move_uploaded_file($archivo["tmp_name"], $carpeta . $nombreUnico)) {
                $exito = true;
            } else {
                $errores[] = "No se ha podido guardar el archivo en el servidor.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la subida</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" type="image/png" href="css/icono.png">
</head>

<body>

    <?php
    include 'index.php'; ?>

    <h2>Resultado de la subida</h2>

    <!-- PASO 4: MENSAJES -->

    <?php if ($exito): ?>
        <div class="mensaje exito">
            <p>¡Archivo subido correctamente, <?= htmlspecialchars($nombre) ?>!</p>
            <ul>
                <li>Guardado como: <?= $nombreUnico ?></li>
                <li>Tipo: <?= $tipoMime ?></li>
                <li>Tamaño: <?= $tamanio ?> bytes (<?= round($tamanio / (1024 * 1024), 2) ?> MB)</li>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="mensaje error">
            <p>No se ha podido subir el archivo:</p>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>


</body>

</html>