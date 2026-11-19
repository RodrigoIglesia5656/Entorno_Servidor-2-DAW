<?php

require_once 'opciones.php';
require_once 'funciones.php';

// Valores iniciales: el formulario sale vacío la primera vez
$nombre = $apellidos = $dni = $fechaNacimiento = $email = $telefono = '';
$categoria = $pie = '';
$posiciones = [];
$dias = [];
$normas = false;

$errores = [];
$jugador = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Recogida de datos. "?? ''" evita el warning si el campo no llega.
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $dni = strtoupper(trim($_POST['dni'] ?? ''));
    $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $pie = $_POST['pie'] ?? '';
    $normas = isset($_POST['normas']);

    /*
     * Si no se marca ningún checkbox, posiciones[] NO se envía, así que
     * $_POST['posiciones'] no existe. Con ?? [] tenemos siempre un array.
     */
    $posiciones = $_POST['posiciones'] ?? [];
    $dias = $_POST['dias'] ?? [];

    // 2. Validación de los campos simples
    if (mb_strlen($nombre) < 2) {
        $errores['nombre'] = 'El nombre es obligatorio (mínimo 2 caracteres).';
    }
    if (mb_strlen($apellidos) < 2) {
        $errores['apellidos'] = 'Los apellidos son obligatorios (mínimo 2 caracteres).';
    }
    if (!dniValido($dni)) {
        $errores['dni'] = 'DNI no válido (8 números y la letra correcta).';
    }
    if ($fechaNacimiento === '') {
        $errores['fecha_nacimiento'] = 'La fecha de nacimiento es obligatoria.';
    } else {
        /*
         * No calculamos la edad: las fechas AAAA-MM-DD se comparan bien como
         * texto. Basta con mirar que la fecha esté entre la de hace 45 años
         * y la de hace 6 años.
         */
        $fechaMin = (date('Y') - 45) . date('-m-d'); // nacidos como muy pronto hace 45 años
        $fechaMax = (date('Y') - 6) . date('-m-d');  // nacidos como muy tarde hace 6 años

        if ($fechaNacimiento < $fechaMin || $fechaNacimiento > $fechaMax) {
            $errores['fecha_nacimiento'] = 'El jugador debe tener entre 6 y 45 años.';
        }
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Email no válido.';
    }
    if (!preg_match('/^[6789][0-9]{8}$/', $telefono)) {
        $errores['telefono'] = 'Teléfono no válido (9 dígitos, empieza por 6, 7, 8 o 9).';
    }
    if (!in_array($categoria, $categorias, true)) {
        $errores['categoria'] = 'Elige una categoría.';
    }
    if (!in_array($pie, $piesPosibles, true)) {
        $errores['pie'] = 'Elige el pie dominante.';
    }
    if (!$normas) {
        $errores['normas'] = 'Tienes que aceptar las normas del club.';
    }

    // 3. Validación de los campos múltiples (se recorren con foreach en valoresPermitidos)
    if (!is_array($posiciones) || count($posiciones) < 1 || count($posiciones) > 2) {
        $errores['posiciones'] = 'Marca 1 o 2 posiciones.';
        $posiciones = is_array($posiciones) ? $posiciones : [];
    } elseif (!valoresPermitidos($posiciones, $posicionesPosibles)) {
        $errores['posiciones'] = 'Hay alguna posición no válida.';
    }

    if (!is_array($dias) || count($dias) < 2) {
        $errores['dias'] = 'Elige al menos 2 días de entrenamiento.';
        $dias = is_array($dias) ? $dias : [];
    } elseif (!valoresPermitidos($dias, $diasPosibles)) {
        $errores['dias'] = 'Hay algún día no válido.';
    }

    // 4. Subida del archivo: solo si el resto del formulario está bien
    if (empty($errores)) {
        $rutaJustificante = subirJustificante($_FILES['justificante'], $dni, $errores);

        // 6. Todo correcto: guardamos los datos del jugador en un array asociativo
        if ($rutaJustificante !== null) {
            $jugador = [
                'nombre'           => $nombre,
                'apellidos'        => $apellidos,
                'dni'              => $dni,
                'fecha_nacimiento' => $fechaNacimiento,
                'email'            => $email,
                'telefono'         => $telefono,
                'categoria'        => $categoria,
                'posiciones'       => $posiciones,
                'pie'              => $pie,
                'dias'             => $dias,
                'justificante'     => $rutaJustificante,
            ];
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CD Los Pinos - Alta de jugadores</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body>
    <h1>CD Los Pinos</h1>

<?php if ($jugador !== null): ?>

    <p>Alta realizada correctamente.</p>
    <?php mostrarFicha($jugador); ?>
    <p><a href="index.php">Dar de alta a otro jugador</a></p>

<?php else: ?>

    <?php require 'formulario.php'; ?>

<?php endif; ?>
</body>
</html>
