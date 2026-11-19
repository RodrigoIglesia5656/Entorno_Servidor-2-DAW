<?php 
    class Persona {

    protected string $nombre; 
    protected int $edad;


    public function __construct(string $nombre, int $edad){
        $this->nombre = $nombre;
        $this->edad = $edad;
    }
    public function mostrar(): void{
        echo "<p>Nombre:" . $this->$nombre . "</p>";
    }
}

$pe1 = new Persona();
$p1 -> setNombre("Rodrigo");
$p1 -> setEdad("22");
