<?php
    declare(strict_types=1);

    // Definición de la interfaz Mostrable
    interface Mostrable {
        public function mostrarResumen(): string ;
    }
    // Definición de la interfaz Mostrable
    //Todo que extiende la interfaz Mostrable
    interface MostrableTodo extends Mostrable {
        public function mostrarTodo(): string ;
    }
    // Definición de la interfaz Facturable
    interface Facturable {
    public function generarFactura(): string ;
    }

    class Producto implements MostrableTodo, Facturable {
        

        public function __construct($nombre, $precio){
            private string $nombre;
            private float $precio;
        }

        public function mostrarResumen(): string {
        return "Producto: {$this->nombre}, Precio: {$this->precio} €";
        }

        public function mostrarTodo(): string {
        return $this->mostrarResumen();
        }

        public function generarFactura(): string {
        return "Factura para el producto {$this->nombre}: {$this->precio} €";
        }
    }

    $miProducto = new Producto("Mesa", 50);
    // Llamar a los métodos de las interfaces
    echo $miProducto->mostrarResumen() . "<br>";
    echo $miProducto->mostrarTodo() . "<br>";
    echo $miProducto->generarFactura() . "<br>";
?>