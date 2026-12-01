<?php
declare(strict_types=1);

require_once 'Electrodomestico.php';

class Television extends Electrodomestico
{
    private float $carga;

    public function __construct(
        string $color,
        string $consumoEnergetico,
        float $precioBase = self::PRECIO_BASE_DEFECTO,
        float $peso = self::PESO_DEFECTO,
        float $pulgadas = self::CARGA_DEFECTO
    ) {
        parent::__construct($color, $consumoEnergetico, $precioBase, $peso);
        $this->carga = $carga > 0 ? $carga : self::CARGA_DEFECTO;
    }

    public function getPulgadas(): float
    {
        return $this -> pulgadas;
    }

    public function SintronizadorTdt(): float
    {
        return $this -> pulgadas;
    }

    public function precioFinal(): bool
    {
       

        if ($this -> pulgadas > 40) {
            $precio += (30 * precio) / 100;
        }

        if()

        return $precio;
    }
}
?>