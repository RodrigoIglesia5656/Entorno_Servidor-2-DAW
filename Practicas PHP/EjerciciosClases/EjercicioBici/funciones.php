<?php
declare(strict_types=1);

// Da formato de precio: 24 -> 24,00 €  (ya está hecha)
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

// APARTADO 5: validarAlquiler(array $datos): array
// Recibe los datos del formulario y devuelve un array con los mensajes de error.

function validarAlquiler(array $datos): array{
    $errores = [];

    //1. Nombre
  if (empty($datos['nombre'])) {
        $errores[] = 'Debe introducir su nombre.';
    } elseif (mb_strlen($datos['nombre']) < 3 || mb_strlen($datos['nombre']) > 40) {
        $errores[] = 'El nombre debe tener entre 3 y 40 caracteres.';
    }

    // 2. Fecha
    if (empty($datos['fecha'])) {
        $errores[] = 'Debe seleccionar una fecha.';
    } elseif ($datos['fecha'] < date('Y-m-d')) {
        $errores[] = 'La fecha no puede ser anterior a hoy.';
    }

    // 3. Horas
    if (empty($datos['horas'])) {
        $errores[] = 'Debe indicar el número de horas.';
    } elseif (
        !ctype_digit($datos['horas']) ||
        (int) $datos['horas'] < 1 ||
        (int) $datos['horas'] > Alquiler::HORAS_MAXIMAS
    ) {
        $errores[] = 'Las horas deben ser un número entero entre 1 y 8.';
    }

    // 4. Tipo de bicicleta
    if (empty($datos['tipo'])) {
        $errores[] = 'Debe elegir un tipo de bicicleta.';
    } elseif (!array_key_exists($datos['tipo'], Alquiler::PRECIOS_HORA)) {
        $errores[] = 'El tipo de bicicleta no es válido.';
    }

    // 5. Tarifa
    if (empty($datos['tarifa'])) {
        $errores[] = 'Debe elegir una tarifa.';
    } elseif (!in_array($datos['tarifa'], Alquiler::TARIFAS, true)) {
        $errores[] = 'La tarifa no es válida.';
    }

    // 6. Extras (opcionales)
    foreach ($datos['extras'] as $extra) {
        if (!array_key_exists($extra, Alquiler::EXTRAS)) {
            $errores[] = 'Hay algún extra que no es válido.';
            break;
        }
    }

    return $errores;
}