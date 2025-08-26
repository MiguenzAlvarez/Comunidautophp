<?php
$autos = array(
    array("marca" => "Ford", "modelo" => "Fiesta", "precio" => 8500),
    array("marca" => "Toyota", "modelo" => "Corolla", "precio" => 14500),
    array("marca" => "Chevrolet", "modelo" => "Onix", "precio" => 9800),
    array("marca" => "Honda", "modelo" => "Civic", "precio" => 25000),
    array("marca" => "Renault", "modelo" => "Kwid", "precio" => 12000),
);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Comunidauto</title>
        <script src="script.js" defer></script>
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <input type="text" id="txtSearch" placeholder="Buscar..." onkeyup="searchTable()">
        <table id="tabla">
            <thead>
                <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    //el foreach recorre la primera dimension del array y la variable los valores
                    foreach ($autos as $auto) {
                        echo "<tr>";
                        echo "<td>" . $auto['marca'] . "</td>";
                        echo "<td>" . $auto['modelo'] . "</td>";
                        echo "<td>$" . number_format($auto['precio'], 0, ',', '.') . "</td>";
                        echo "</tr>\n";
                    }
                ?>
            </tbody>
        </table>
    </body>
</html>