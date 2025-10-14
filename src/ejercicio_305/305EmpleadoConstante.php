<?php
class Empleado {
    const SUELDO_TOPE = 3333;

    public function __construct(protected string $nombre = "",
                                protected string $apellido = "",
                                private float $sueldo = 1000,
                                private array $telefono = [])
    {}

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
        if ($this -> getSueldo() > self::SUELDO_TOPE) {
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