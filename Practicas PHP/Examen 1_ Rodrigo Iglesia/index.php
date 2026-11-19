<?php

// =====================================================
// APARTADO A2: datos de la aplicación
// =====================================================

$listaTurnos = ["Mañana", "Tarde", "Noche"];

// Array asociativo: nombre de la sala => aforo máximo
$listaSalas = [
    "Sala de videojuegos"      => 8,
    "Sala de cine"             => 20,
    "Sala de música"           => 10,
    "Sala de realidad virtual" => 6
];

$listaActividades = ["Karaoke", "Futbolín", "Billar", "Juegos de mesa", "Máquina recreativa"];

$listaServicios = ["Bebidas", "Snacks", "Decoración", "Fotomatón"];

// Inicializamos variables (así no hay warnings la primera vez)
$nombre = "";
$fecha = "";
$personas = "";
$turno = "";
$sala = "";
$actividades = [];
$servicios = [];
$errores = [];

// =====================================================
// APARTADO B1: recogida de datos (solo si llega por POST)
// =====================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Textos con trim(). Con ?? damos un valor por defecto
    // a los campos que no llegan si no se marcan (radio, select...)
    $nombre   = trim($_POST["nombre"] ?? "");
    $fecha    = trim($_POST["fecha"] ?? "");
    $personas = trim($_POST["personas"] ?? "");
    $turno    = $_POST["turno"] ?? "";
    $sala     = $_POST["sala"] ?? "";

    // Actividades y servicios se guardan siempre como array
    // (el if protege por si alguien envía un texto en lugar de un array)
    $actividades = $_POST["actividades"] ?? [];
    if (!is_array($actividades)) {
        $actividades = [];
    }

    $servicios = $_POST["servicios"] ?? [];
    if (!is_array($servicios)) {
        $servicios = [];
    }

    // =================================================
    // APARTADO B2 y B3: validaciones
    // =================================================

    // Nombre (mb_strlen cuenta bien las letras con tilde y la ñ)
    if (empty($nombre)) {
        $errores[] = "Debe introducir su nombre.";
    } elseif (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 40) {
        $errores[] = "El nombre debe tener entre 3 y 40 caracteres.";
    }

    // Fecha: date("Y-m-d") devuelve la fecha de hoy en el mismo formato
    // que el campo date (aaaa-mm-dd), así que se comparan como cadenas
    if (empty($fecha)) {
        $errores[] = "Debe seleccionar una fecha.";
    } elseif ($fecha < date("Y-m-d")) {
        $errores[] = "La fecha no puede ser anterior a hoy.";
    }

    // Número de personas: ctype_digit() comprueba que solo haya dígitos
    if (empty($personas)) {
        $errores[] = "Debe indicar el número de personas.";
    } elseif (!ctype_digit($personas) || (int) $personas <= 0) {
        $errores[] = "El número de personas debe ser un número entero mayor que 0.";
    } elseif (array_key_exists($sala, $listaSalas) && (int) $personas > $listaSalas[$sala]) {
        $errores[] = "El aforo máximo de la sala elegida es de " . $listaSalas[$sala] . " personas.";
    }

    // Turno
    if (empty($turno)) {
        $errores[] = "Debe seleccionar un turno.";
    } elseif (!in_array($turno, $listaTurnos)) {
        $errores[] = "El turno seleccionado no es válido.";
    }

    // Sala
    if (empty($sala)) {
        $errores[] = "Debe seleccionar una sala.";
    } elseif (!array_key_exists($sala, $listaSalas)) {
        $errores[] = "La sala seleccionada no es válida.";
    }

    // Actividades (al menos 1, como máximo 3 y que existan)
    if (empty($actividades)) {
        $errores[] = "Debe seleccionar al menos una actividad.";
    } else {
        if (count($actividades) > 3) {
            $errores[] = "Puede elegir como máximo 3 actividades.";
        }

        foreach ($actividades as $actividad) {
            if (!in_array($actividad, $listaActividades)) {
                $errores[] = "Alguna de las actividades seleccionadas no es válida.";
                break;
            }
        }
    }

    // Servicios: son opcionales, pero si llegan deben existir
    foreach ($servicios as $servicio) {
        if (!in_array($servicio, $listaServicios)) {
            $errores[] = "Alguno de los servicios seleccionados no es válido.";
            break;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reserva de sala de ocio</title>

    <link rel="stylesheet" href="css/styles.css">
    <!-- APARTADO A1: favicon -->
    <link rel="icon" type="img/png" href="img/favicon.png">
</head>

<body>

    <header>
        <h1>Reserva de sala de ocio</h1>
        <p>Completa el formulario para realizar una reserva.</p>
    </header>

    <main>

        <section>

            <!-- APARTADO A3 y C: formulario dinámico que recuerda los datos -->
            <form action="index.php" method="post">

                <label for="nombre">Nombre:</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="<?= htmlspecialchars($nombre); ?>"
                >

                <label for="fecha">Fecha:</label>
                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    value="<?= htmlspecialchars($fecha); ?>"
                >

                <label for="personas">Número de personas:</label>
                <input
                    type="number"
                    id="personas"
                    name="personas"
                    value="<?= htmlspecialchars($personas); ?>"
                >

                <fieldset>
                    <legend>Turno</legend>

                    <?php foreach ($listaTurnos as $opcion): ?>

                        <label>
                            <input
                                type="radio"
                                name="turno"
                                value="<?= $opcion; ?>"
                                <?= $turno === $opcion ? "checked" : ""; ?>
                            >
                            <?= $opcion; ?>
                        </label>

                    <?php endforeach; ?>

                </fieldset>

                <label for="sala">Tipo de sala:</label>

                <select id="sala" name="sala">
                    <option value="" disabled <?= $sala === "" ? "selected" : ""; ?>>Elige una opción</option>

                    <?php foreach ($listaSalas as $nombreSala => $aforo): ?>

                        <option
                            value="<?= $nombreSala; ?>"
                            <?= $sala === $nombreSala ? "selected" : ""; ?>
                        >
                            <?= $nombreSala; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="actividades">Actividades adicionales:</label>

                <select id="actividades" name="actividades[]" multiple>

                    <?php foreach ($listaActividades as $opcion): ?>

                        <option
                            value="<?= $opcion; ?>"
                            <?= in_array($opcion, $actividades) ? "selected" : ""; ?>
                        >
                            <?= $opcion; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <fieldset>
                    <legend>Servicios adicionales</legend>

                    <?php foreach ($listaServicios as $opcion): ?>

                        <label>
                            <input
                                type="checkbox"
                                name="servicios[]"
                                value="<?= $opcion; ?>"
                                <?= in_array($opcion, $servicios) ? "checked" : ""; ?>
                            >
                            <?= $opcion; ?>
                        </label>

                    <?php endforeach; ?>

                </fieldset>

                <!-- APARTADO A1: botones operativos -->
                <div>
                    <input type="submit" value="Reservar">
                    <input type="reset" value="Borrar">
                </div>

            </form>

            <!-- APARTADO B4: errores (solo si los hay) -->
            <?php if (!empty($errores)): ?>

                <div class="errores">

                    <h2>Errores</h2>

                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= $error; ?></li>
                        <?php endforeach; ?>
                    </ul>

                </div>

            <?php endif; ?>

        </section>

        <!-- APARTADO D: resumen de la reserva (solo si no hay errores) -->
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)): ?>

            <section>

                <h2>Resumen de la reserva</h2>

                <table>

                    <thead>
                        <tr>
                            <th>Dato</th>
                            <th>Información</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <th>Nombre</th>
                            <td><?= htmlspecialchars($nombre); ?></td>
                        </tr>
                        <tr>
                            <th>Fecha</th>
                            <td><?= htmlspecialchars($fecha); ?></td>
                        </tr>
                        <tr>
                            <th>Personas</th>
                            <td><?= htmlspecialchars($personas); ?></td>
                        </tr>
                        <tr>
                            <th>Turno</th>
                            <td><?= htmlspecialchars($turno); ?></td>
                        </tr>
                        <tr>
                            <th>Sala</th>
                            <td><?= htmlspecialchars($sala); ?></td>
                        </tr>
                        <tr>
                            <th>Actividades</th>
                            <td>
                                <?php
                                // Recorremos las actividades y ponemos ", " entre ellas
                                $primero = true;

                                foreach ($actividades as $actividad) {

                                    if (!$primero) {
                                        echo ", ";
                                    }

                                    echo htmlspecialchars($actividad);
                                    $primero = false;
                                }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Servicios</th>
                            <td>
                                <?php
                                // Si no hay servicios mostramos "Ninguno"
                                if (empty($servicios)) {
                                    echo "Ninguno";
                                } else {
                                    $primero = true;

                                    foreach ($servicios as $servicio) {

                                        if (!$primero) {
                                            echo ", ";
                                        }

                                        echo htmlspecialchars($servicio);
                                        $primero = false;
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </section>

        <?php endif; ?>

    </main>

    <footer>
        <p>Reserva de sala de ocio</p>
    </footer>

</body>

</html>