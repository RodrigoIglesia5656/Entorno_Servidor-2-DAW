<?php
declare(strict_types=1);

require_once 'Electrodomestico.php';

class Lavadora extends Electrodomestico
{
    public const CARGA_DEFECTO = 5.0;

    private float $carga;

    public function __construct(
        string $color,
        string $consumoEnergetico,
        float $precioBase = self::PRECIO_BASE_DEFECTO,
        float $peso = self::PESO_DEFECTO,
        float $carga = self::CARGA_DEFECTO
    ) {
        parent::__construct($color, $consumoEnergetico, $precioBase, $peso);
        $this->carga = $carga > 0 ? $carga : self::CARGA_DEFECTO;
    }

    public function getCarga(): float
    {
        return $this -> carga;
    }

    public function precioFinal(): float
    {
        $precio = parent::precioFinal();

        if ($this -> carga > 30) {
            $precio += 50.0;
        }

        return $precio;
    }
}
?>