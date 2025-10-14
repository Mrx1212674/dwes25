<?php
class Empleado {
    private string $nombre;
    private string $apellido;
    private float $sueldo;

    public function setNombre(string $nom) {
        $this -> nombre = $nom;
    }

    public function getNombre() : string {
        return $this -> nombre;
    }

    public function setApellido(string $ape) {
        $this -> apellido = $ape;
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

    function getNombreCompleto() : string {
    return $this -> getNombre()." ".$this -> getApellido();
    }

    function debePagarImpuestos(): bool{
        if ($this -> getSueldo() > 3333) {
            return true;
        } else {
            return false;
        }
        
    }
}

?>