<?php

declare (strict_types=1);
class Producto {

    const IVA = 0.23;
    private static int $numProductos = 0;
    private static array $productosPorTipo=[];
    private string $nombre;
    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;

    
        self::$numProductos++;

    
        if (isset(self::$productosPorTipo[$nombre])) {

            self::$productosPorTipo[$nombre]++;
        } else {
            self::$productosPorTipo[$nombre] = 1;
        }

        echo "Producto '$this->nombre' creado. Número total de productos: " . self::$numProductos . "<br>";
    }

    public static function inicializarTipo(): void {
    self::$productosPorTipo = [];
}
public static function inicializarProductos(): void {
    self::$numProductos = 0;
}


public static function getNumProductos(): int {
    return self::$numProductos;
}

public static function getProductosPorTipo(): array {
    return self::$productosPorTipo;
}

public function getNombre(): string {
    return $this->nombre;
}
}
// Mostramos el valor de la constante IVA
echo "El IVA es: " . Producto::IVA . "<br><br>";
// Creamos varios objetos de la clase Producto
$producto1 = new Producto("Portátil"); // Producto 1
$producto2 = new Producto("Teléfono"); // Producto 2
$producto3 = new Producto("Portátil"); // Producto 3 (otro del mismo tipo)
$producto4 = new Producto("Tablet"); // Producto 4
$producto5 = new Producto("Teléfono"); // Producto 5 (otro del mismo tipo)
// Mostramos el número total de productos
echo "<br>Número total de productos creados: " . Producto::getNumProductos() . "<br>";
// Mostramos el número total de productos desde una instancia
echo "Valor número total de productos en un objeto: " . $producto1->getNumProductos() . "<br>";
// Mostramos cuántos productos hay de cada tipo
echo "<br>Productos por tipo:<br>";
foreach (Producto::getProductosPorTipo() as $tipo => $cantidad) {
echo "Tipo: $tipo, Cantidad: $cantidad<br>";
}
//Inicializar el número de productos de la propiedad estática
Producto::inicializarProductos();
Producto::inicializarTipo();
echo "<br>Número total de productos creados: " . Producto::getNumProductos() . "<br>";
echo "<br>Productos por tipo:<br>";
foreach (Producto::getProductosPorTipo() as $tipo => $cantidad) {
echo "Tipo: $tipo, Cantidad: $cantidad<br>";
}

