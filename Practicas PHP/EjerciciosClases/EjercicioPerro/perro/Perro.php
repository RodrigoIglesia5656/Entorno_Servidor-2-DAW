<?php
    class Perro {

        private const EDAD_MAXIMA = 25;
        private string $nombre;
        private string $raza;
        private int $edad;

        public function setNombre(string $nombre):bool {
            $nombreLimpio = trim($nombre);

            if($nombreLimpio === '' ){
                return false;
            }

            $this -> nombre = $nombreLimpio;
            return true;
        }

        public function setRaza(string $raza):bool{
            $razaLimpia = trim($raza);

            if($razaLimpia === ''){
                return false;
            }

            $this -> raza = $razaLimpia;
            return true;
        }

        public function setEdad(int $edad):bool{

           if($edad < 0 || $edad > self::EDAD_MAXIMA) {
              return false;
           }

            $this -> edad = $edad;
            return true;
        }

        public function getNombre(): string {
            return $this->nombre;
        }

        public function getRaza(): string {
            return $this->raza;
        }

        public function getEdad(): int {
            return $this->edad;
        }

        public function ladrar(): string
        {
            return "{$this->nombre} dice: ¡Guau guau!";
        }

        public function edadHumana(): int
        {
            if ($this->edad <= 2) {
                return $this->edad * 12;
            }

            return 24 + ($this->edad - 2) * 4;
        }

         public function getInformacion(): string
        {
            return "{$this->nombre} ({$this->raza}, {$this->edad} años) -> " .$this->edadHumana(). " años humanos";

            
        }

        public function cumplirAnios(): bool
        {
            return $this->setEdad($this->edad + 1);
        }
    }
?>