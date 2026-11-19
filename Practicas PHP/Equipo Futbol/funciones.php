<?php

// Pinta el mensaje de error de un campo, si lo tiene.
// Los mensajes los escribimos nosotros, así que no hace falta escaparlos.
function error(array $errores, string $campo): void
{
    if (isset($errores[$campo])) {
        echo '<span class="error">' . $errores[$campo] . '</span>';
    }
}

/*
 * Comprueba que el DNI tiene 8 números y una letra, y que la letra es la
 * correcta. La letra se calcula con el resto de dividir el número entre 23.
 */
function dniValido(string $dni): bool
{
    if (!preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
        return false;
    }
    $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
    $numero = (int) substr($dni, 0, 8);
    return $dni[8] === $letras[$numero % 23];
}

/*
 * Comprueba un campo múltiple (array que viene de name[]).
 * Recorre cada valor con foreach y mira que esté en la lista de permitidos,
 * porque el usuario puede modificar el HTML y enviar cualquier cosa.
 */
function valoresPermitidos(array $elegidos, array $permitidos): bool
{
    foreach ($elegidos as $valor) {
        if (!in_array($valor, $permitidos, true)) {
            return false;
        }
    }
    return true;
}

/*
 * Sube el justificante a uploads/. Devuelve la ruta del archivo guardado,
 * o null si hay algún problema (y deja el mensaje en $errores).
 * $errores va por referencia (&) para poder modificar el array original.
 */
function subirJustificante(array $archivo, string $dni, array &$errores): ?string
{
    // UPLOAD_ERR_NO_FILE: no se ha elegido ningún archivo
    if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
        $errores['justificante'] = 'Tienes que subir el justificante de pago.';
        return null;
    }
    // Cualquier otro error (demasiado grande para php.ini, subida cortada...)
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores['justificante'] = 'Error al subir el archivo.';
        return null;
    }

    // Máximo 2 MB
    $maximo = 2 * 1024 * 1024;
    if ($archivo['size'] > $maximo) {
        $errores['justificante'] = 'El archivo no puede pasar de 2 MB.';
        return null;
    }

    /*
     * Comprobamos la extensión Y el tipo MIME real. La extensión la elige el
     * usuario al poner nombre al archivo; el MIME lo saca PHP leyendo el
     * contenido, así que un .exe renombrado a .pdf no pasa.
     */
    $tiposPermitidos = [
        'pdf'  => 'application/pdf',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
    ];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($archivo['tmp_name']);

    if (!isset($tiposPermitidos[$extension]) || $tiposPermitidos[$extension] !== $mime) {
        $errores['justificante'] = 'Solo se admiten archivos PDF, JPG o PNG.';
        return null;
    }

    // Nombre único: DNI + marca de tiempo. Nunca usamos el nombre original.
    $destino = 'uploads/pago_' . $dni . '_' . time() . '.' . $extension;

    // El archivo está en una carpeta temporal; move_uploaded_file lo lleva a uploads/
    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        $errores['justificante'] = 'No se ha podido guardar el archivo.';
        return null;
    }

    return $destino;
}

/*
 * Muestra la ficha del jugador. Recibe un array asociativo con todos sus
 * datos. Las posiciones y los días son a su vez arrays, así que se
 * recorren con foreach para pintarlos como lista.
 */
function mostrarFicha(array $jugador): void
{
    echo "<h2>Ficha del jugador</h2>";
    echo "<p><strong>Nombre:</strong> " . htmlspecialchars($jugador['nombre'] . ' ' . $jugador['apellidos']) . "</p>";
    echo "<p><strong>DNI:</strong> " . htmlspecialchars($jugador['dni']) . "</p>";
    echo "<p><strong>Fecha de nacimiento:</strong> " . htmlspecialchars($jugador['fecha_nacimiento']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($jugador['email']) . "</p>";
    echo "<p><strong>Teléfono:</strong> " . htmlspecialchars($jugador['telefono']) . "</p>";
    echo "<p><strong>Categoría:</strong> " . htmlspecialchars($jugador['categoria']) . "</p>";
    echo "<p><strong>Pie dominante:</strong> " . htmlspecialchars($jugador['pie']) . "</p>";

    echo "<p><strong>Posiciones:</strong></p><ul>";
    foreach ($jugador['posiciones'] as $posicion) {
        echo "<li>" . htmlspecialchars($posicion) . "</li>";
    }
    echo "</ul>";

    echo "<p><strong>Días de entrenamiento:</strong></p><ul>";
    foreach ($jugador['dias'] as $dia) {
        echo "<li>" . htmlspecialchars($dia) . "</li>";
    }
    echo "</ul>";

    echo "<p><strong>Justificante de pago:</strong> "
        . "<a href=\"" . htmlspecialchars($jugador['justificante']) . "\" target=\"_blank\">ver archivo</a></p>";
}
