<?php
class Coche
{
    public $ruedas;
    private $motor;
//Poner como modificador var está obsoleto.
//var $color;
    function __construct()
    {
        $this->ruedas = 4;
        $this->motor = 1600;
        $this->color = "";
    }
        function arrancar(){ 
            echo "estoy arrancando<br>";
        }

        static function girar() {
            echo "estoy en girar <br>";
        }

        function frenar(){
            echo "estoy frenando <br>";
        }

        function poner_color($pintar){
            $this->color = $pintar;
        }
        function elegir_motor($motor)

        {
        $this->motor= $motor;
        }
    }

$micoche = new Coche;
$mazda = new Coche();
$mazda->girar();
$mazda->frenar();
echo "el coche tiene " . $mazda->ruedas . ' ruedas<br>';
$micoche->poner_color("rojo");

$micoche->elegir_motor(2000);
var_dump($micoche);
?>
