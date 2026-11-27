<?php
declare(strict_types=1);

// APARTADO 5: carga la clase (clases/Alquiler.php) y funciones.php con require_once
require_once 'clases/Alquiler.php';
require_once 'funciones.php';

// Valores iniciales: la primera vez el formulario sale vacío
$nombre = $fecha = $horas = $tipo = $tarifa = '';
$extras = [];
$errores = [];
$alquiler = null;

// APARTADO 5: si el formulario se ha enviado por POST...
//   1. Recoge los datos con $_POST, trim() y ??
//   2. Valida con validarAlquiler()
//   3. Si no hay errores, crea el objeto Alquiler en $alquiler
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    //1.Recogemos datos con $_POST y trim() y ??
    $nombre = trim ($_POST['nombre'] ?? '');
    $fecha = trim ($_POST['fecha'] ?? '');
    $horas = trim ($_POST['horas'] ?? '');
    $tipo = ($_POST['tipo'] ?? '');
    $tarifa = ($_POST['tarifa'] ?? '');
    $extras=  ($_POST['extras'] ?? []);

$datos = [
    'nombre' => $nombre,
    'fecha' => $fecha,
    'horas' => $horas,
    'tipo' => $tipo,
    'tarifa' => $tarifa,
    'extras' => $extras,
];

$errores = validarAlquiler($datos);

//Si no hay errores se crea el objeto Alquiler en $alquiler
if(empty($errores)) {
    $alquiler = New Alquiler(
        $nombre,
        $fecha,
        (int) $horas,
        $tipo,
        $extras,
        $tarifa ==='Estudiante'
    );
}
}


// index.php no muestra nada: carga la vista
require 'vistas/pagina.php';
