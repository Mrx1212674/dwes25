<?php
$palabra = "AinfEi";

$respuesta = 0;

for ($i=0; $i < strlen($palabra); $i++) { 
    if ($palabra[$i] == "/[A,E,I,O,U],[a,e,i,o,u]/") {
        $respuesta ++;
    }
}

echo "Hay ".$respuesta." vocales.";
?>