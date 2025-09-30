
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=?, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "Hola mundo";
    ?>
    <div class="container">
        <h1>Arrays en php</h1>
        <p>Los arrays son estructuras de datos que permiten almacenar múltiples valores en una sola variable</p>
        <p><span>PHP</span> Existen tres tipos de arrays:</p>
        <ol>
            <li>Arrays indexados</li>
            <li>Arrays asociativos</li>
            <li>Arrays multidimensionales</li>
        </ol>
        <?php
            // ejemplo asociativo
            $alumno = [
                "nombre" => "David",
                "edad" => 18,
                "nota" => 1,
                "aprobado" => false
            ];
            $estaAprovado = "NO";
            if ($alumno["aprobado"]) {
                $estaAprovado = "No";
            }
            echo "El alumno $alumno[nombre] tiene $alumno[edad] ha sacado un $alumno[nota] y $estaAprovado está aprobado";

            // Ejemplo multidimensional
            $alumnos = [
                ["Juan", "Lopez", "Desarrollador"],
                ["Maria", "Gonzalez", "Diseñadora"],
                ["Alex", "Moya", "Culturista"],
                ["Javier", "Morilla", "Vividor"]
            ];

            echo "</br>";
            echo $alumnos[2][1];
            echo "</br>";

            foreach ($alumnos as $item) {
                echo "El alumno $item[0] $item[1] es $item[2]";
                echo "</br>";
            }

            $contactos = [
                "Juan" => "123 456 789",
                "Maria" => "321 654 987 ",
                "Javi" => "987 654 321"
            ];
            // Mostrar una tabla con la cabecera nombre y teléfono que muestre los elementos del array
        ?>
        <table border="1">
            <tr>
                <td>Nombre</td>
                <td>Teléfono</td>
            </tr>
            <?php
                foreach ($contactos as $clave => $valor) {
                    echo "<tr>
                        <td>$clave</td>
                        <td>$valor</td>
                    </tr>";
                }

                // funciones para los arrays
                $numeros = [2, 5.7, 8, 13, 45, 1];
                // Eliminar el primer elemento del array
                array_shift($numeros);
                // sort ordena de menor a mayor modificando el array
                sort($numeros);
                echo implode(", ", $numeros);
                // rsort ordena de mayor a menor, si el array es de strings lo ordena alfabéticamente

                // ordena un array asociativo por sus claves
                ksort($contactos);
                // krsort para ordenarlo al revés
                echo "</br>";
                echo implode(", ", array_keys($contactos));
            ?>
        </table>
    </div>
    
</body>
</html>