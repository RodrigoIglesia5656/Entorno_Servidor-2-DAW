<?php 
    declare(strict_types=1);

    class Electrodomestico {
        //Valores por defecto
        public const COLOR_DEFECTO = "blanco";
        public const PRECIO_BASE_DEFECTO = 100.0;
        public const CONSUMO_DEFECTO = 'F';
        public const PESO_DEFECTO = 5.0;

        // Valores permitidos
        public const COLORES_PERMITIDOS = [
        'blanco',
        'negro',
        'rojo',
        'azul',
        'gris',
        ];
    public const PRECIOS_CONSUMO = [
        'A' => 100.0,
        'B' => 80.0,
        'C' => 60.0,
        'D' => 50.0,
        'E' => 30.0,
        'F' => 10.0,
        ];

    protected float $precioBase;
    protected string $color;
    protected string $consumoEnergetico;
    protected float $peso;

    public function __construct(
        string $color = self::COLOR_DEFECTO,
        string $consumoEnergetico,
        float $precioBase = self::PRECIO_BASE_DEFECTO,
        float $peso = self::PESO_DEFECTO
    ) {
        $this-> color = $this->comprobarColor($color);
        $this-> consumoEnergetico = $this->comprobarConsumoEnergetico($consumoEnergetico);
        $this-> precioBase = $precioBase > 0 ? $precioBase : self::PRECIO_BASE_DEFECTO;
        $this-> peso = $peso > 0 ? $peso : self::PESO_DEFECTO;
    }
    private function comprobarColor(string $color): string
    {
        $colorMinusculas = mb_strtolower(trim($color));

        if (in_array($colorMinusculas, self::COLORES_PERMITIDOS, true)) {
            return $colorMinusculas;
        }

        return self::COLOR_DEFECTO;
    }

    private function comprobarConsumoEnergetico(string $letra): string
    {
        $letraMayusculas = mb_strtoupper(trim($letra));

        if (array_key_exists($letraMayusculas, self::PRECIOS_CONSUMO)) {
            return $letraMayusculas;
        }

        return self::CONSUMO_DEFECTO;
    }

    public function getPrecioBase(): float
    {
        return $this->precioBase;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getConsumoEnergetico(): string
    {
        return $this->consumoEnergetico;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function getprecioFinal(): float
    {
        $incrementoConsumo = self::PRECIOS_CONSUMO [$this->consumoEnergetico];

        if ($this->peso < 20) {
            $incrementoPeso = 10.0;
        } elseif ($this-> peso < 50) {
            $incrementoPeso = 50.0;
        } elseif ($this-> peso < 80) {
            $incrementoPeso = 80.0;
        } else {
            $incrementoPeso = 100.0;
        }

        return $this -> precioBase + $incrementoPeso + $incrementoConsumo;
    }
    }
    
?>