<?php

$cantidad = $_GET["cant"];

for ($i = 0; $i < $cantidad; $i++) {
    $nombre = $_GET["nombre$i"];
    $coste = $_GET["coste$i"];

    $productos[] = [
        "nombre" => $nombre,
        "coste" => $coste
    ];
}

?>