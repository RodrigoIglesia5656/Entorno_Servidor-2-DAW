<?php
declare(strict_types=1);

class Carrito
{
    private const IVA = 0.21;

    private static $productos = [];
    private static $rutaImagenes = 'img/';
    
    public static function getRutaImagenes() : string 
    {
        return self::$rutaImagenes;
    }

    public static function agregarProducto(string $nombre, float $precio, string $archivoImagen) : void
    {
        self::$productos [] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $archivoImagen,
        ];
    }
    
    public static function obtenerProductos(): array{
        $resultado = [];

        foreach(self::$productos as $producto){
            $resultado[] = [
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'imagen' => self::getRutaImagenes() . $producto['imagen'],
            ];
        }

        return $resultado;
    }

    public static function contarProductos(): int{
        return count(self::$productos);
    }
     public static function vaciar(): void{
        self::$productos = [];
    }
 public static function obtenerSubtotal(): float
{
    $subtotal = 0.0;

    foreach (self::$productos as $producto) {
        $subtotal += $producto['precio'];
    }

    return $subtotal;
}

    public static function obtenerIVA(): float{

        return self::obtenerSubtotal()  * self::IVA;

    }

    public static function obtenerTotalConIVA(): float{

        return self::obtenerSubtotal() + self::obtenerIVA();
    }

   
}
