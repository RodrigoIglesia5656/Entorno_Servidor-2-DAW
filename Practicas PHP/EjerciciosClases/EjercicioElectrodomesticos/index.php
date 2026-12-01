<?php
declare(strict_types=1);
require_once 'clases/Electrodomestico.php';
// Carga aquí las tres clases con require_once


// Valores entre los que se elige al azar
$pruebas = [
    [new Electrodomestico('NEGRO', 'a'), 120],
    [new Electrodomestico('verde', 'x', 200, 35, 40), 380],
    [new Electrodomestico('azul', 'e', 300, 60, 30), 480],
];
foreach($pruebas as [$e, $esperado]){
    $precio = $e -> getPrecioFinal();
    $ok = $precio == $esperado ? 'OK' : 'REVISAR';
    echo "<p>Color: {$e -> getColor()} | Consumo: {$e -> getConsumoEnergetico()}</p>";
    echo "<p>Precio final: {$e -> getPrecioFinal()} €  |  (Precio esperado: $esperado €) | {$ok}</p>";
}

// 1. Crea un array con 10 objetos elegidos al azar entre las tres clases.
//    Usa mt_rand(min, max) para elegir la clase, el color, el consumo,
//    el precio base (100-1000), el peso (5-100) y los datos propios
//    de cada clase (carga 1-60, pulgadas 14-85, TDT sí/no).


// 2. Recorre el array. Para cada objeto guarda en $filas sus datos
//    (tipo, color, consumo, peso, precio base, precio final y extra)
//    y suma en $totales la cantidad y el precio final por clase.
//    Usa instanceof para saber de qué clase es cada objeto.


// 3. Carga la vista
require 'vistas/vista.php';