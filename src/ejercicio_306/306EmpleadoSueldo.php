<?php
class Empleado {
    private static $sueldoTope = 3333;

    public function __construct(protected string $nombre = "",
                                protected string $apellido = "",
                                private float $sueldo = 1000,
                                private array $telefono = [])
    {}

    public function getSueldoTope() : float {
        return self::$sueldoTope;
    }

    public function setSueldoTope(float $sueldoT) : float {
        return self::$sueldoTope = $sueldoT;
    }

    public function getNombre() : string {
        return $this -> nombre;
    }

    public function getApellido() : string {
        return $this -> apellido;
    }

    public function setSueldo(float $suel) {
        $this -> sueldo = $suel;
    }

    public function getSueldo() : float {
        return $this -> sueldo;
    }

    public function setTelefono(array $tel) {
        $this -> telefono = $tel;
    }

    public function getTelefono() : array {
        return $this -> telefono;
    }

    function getNombreCompleto() : string {
    return $this -> getNombre()." ".$this -> getApellido();
    }

    

    function debePagarImpuestos(): bool{
        if ($this -> getSueldo() > $this -> getSueldoTope()) {
            return true;
        } else {
            return false;
        }
        
    }

    public function anyadirTelefono(int $telefono) : void{
        $this -> telefono[] = $telefono;
    }

    public function listarTelefonos(): string{
        $lista = "";
        for ($i=0; $i < count($this -> getTelefono()); $i++) { 
            $lista += $this -> telefono[$i];
        }
        return $lista;
    }

    public function vaciarTelefonos(): void{
        $array = [];
        $this -> setTelefono($array);
    }

}

?>