<?php

include("246preparaTiquetCompra.php");
include("../ejercicio_245/245euros.php");

$sumaTotal = 0;

echo "<table border=1>";

echo "
    <tr>
    <th>Producto</th>
    <th>Precio en €</th>
    <th>Precio en pesetas</th>
    </tr>
";

foreach ($productos as $producto) {
    echo "
        <tr>
            <td>".$producto["nombre"]."</td>
            <td>".$producto["coste"]." €</td>
            <td>".euros2pesetas($coste)." pts</td>
        </tr>
    ";

    $sumaTotal += $coste;
}


echo "<tr>
        <th>Tutotal es de: </th>
        <th>$sumaTotal €</th>
        <th>".euros2pesetas($sumaTotal)."</th>
    </tr>";

echo "</table>";

?>