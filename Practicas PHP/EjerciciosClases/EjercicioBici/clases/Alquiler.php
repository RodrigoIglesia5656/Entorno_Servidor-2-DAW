<?php
class Alquiler{
    const HORAS_MAXIMAS = 8;

    const TARIFAS = ['General', 'Estudiante'];

    const PRECIOS_HORA = [
        'Paseo' => 6.0, 
        'Montaña' => 9.0,
        'Eléctrica' => 15.0];

    const EXTRAS = [
        'Casco' => 2.0, 
        'Candado' => 1.5, 
        'Cesta' => 1.0, 
        'Silla Infantil' => 4.0,];

    private const DESCUENTO_ESTUDIANTE = 0.20;
    private $nombre;
    private $fecha;
    private $horas;
    private $tipoBici;
    private $extras; 
    private $estudiante;

// CONSTRUCTOR, GETTERS Y SETTERS

    public function __construct(
        string $nombre,
        string $fecha,
        int $horas,
        string $tipoBici,
        array $extras,
        bool $estudiante
    ) {
        $this -> nombre = $nombre;
        $this -> fecha = $fecha;
        $this -> horas = $horas;
        $this -> tipoBici = $tipoBici;
        $this -> extras = $extras;
        $this -> estudiante = $estudiante;
    }
     
    public function getNombre():string{
        return $this -> nombre;
    }

    public function getHoras():int{
        return $this -> horas;
    }

    public function getTipoBici():string{
        return $this -> tipoBici;
    }

    public function getExtras():array{
        return $this -> extras;
    }

    public function esEstudiante():bool{
        return $this -> estudiante;
    }

    public function getFechaFormateada():string{
        $partes = explode ('-', $this -> fecha);
        return "{$partes[2]}/{$partes[1]}/{$partes[0]}";
    }



// 3. METODOS DE CALCULO

public function getPrecioHora():int{
    return self::PRECIOS_HORA[$this -> tipoBici];
}

public function calcularPrecioBici():float{
    return $this -> getPrecioHora() * $this -> horas;
}

public function calcularPrecioExtras(): float{
    $totalExtras = 0.0;

        foreach ($this->extras as $extra) {
            $totalExtras += self::EXTRAS[$extra];
        }

        return $totalExtras;
}

public function calcularSubtotal(): float{
    return $this -> getPrecioHora() + $this -> calcularPrecioBici();
}

public function calcularDescuento(): float{
    if ($this -> esEstudiante()) {
         return $this -> calcularSubtotal() * self::DESCUENTO_ESTUDIANTE;
    } else {
        return 0.0;
    }
}

public function calcularTotal(): float{
    return $this -> calcularSubtotal() - $this -> calcularDescuento();
}
}?>