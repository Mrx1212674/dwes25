<?php
$palabra = "HolaMundo";

function posicionImpar($palabra) : String {
    $resultado = "";
    for ($i=0; $i < strlen($palabra); $i++) { 
        if ($i % 2 != 0) {
            $resultado .= $palabra[$i];
        }
    }
    return $resultado;
}

echo $palabra;
echo posicionImpar($palabra);
?>