<?php
declare(strict_types=1);

require_once 'Carrito.php';

// Añade los productos de ejemplo
Carrito::agregarProducto('Teclado', 25, 'teclado.png');
Carrito::agregarProducto('Ratón', 15, 'raton.png');
Carrito::agregarProducto('Monitor', 120, 'monitor.png');

// Guarda en variables los datos que necesita la vista:
// $productos, $numProductos, $subtotal, $iva y $total

$productos = Carrito::obtenerProductos();
$numProductos = Carrito::contarProductos();
$subtotal = Carrito::obtenerSubtotal();
$iva = Carrito::obtenerIVA();
$total = Carrito::obtenerTotalConIVA();

// Carga la vista vistas/vista_carrito.php
require 'vistas/vista_carrito.php';
