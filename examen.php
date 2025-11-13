<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Servidor</title>
</head>

<body>
    <?php
    // Creación de las variables y sus respectivos datos
    $nombre_alumno = "Alejandro Gálvez Guerra";
    $modulo = "Desarrollo Web en Entorno Servidor";
    $nota_media = 7.5;
    $es_matriculado = true;
    //Mostrar por pantalla los datos de cada variable
    echo "<h1>$nombre_alumno</h1>";
    echo "<h2>$modulo</h2>";
    echo "Mi nota media actual es: $nota_media <br>";
    //Mostrar con comillas simples
    echo 'Mi nota media actual es: $nota_media<br>';
    //Bucle if, else if para comprobar si la nota media es Sobresaliente, Notable, Aprobado o Suspenso
    if ($nota_media >= 9) {
        echo "<p> Sobresaliente </p>";
    } else if ($nota_media >= 7 && $nota_media < 9) {
        echo "<p> Notable </p>";
    } else if ($nota_media >= 5 && $nota_media < 7) {
        echo "<p> Aprobado </p>";
    } else {
        echo "<p> Suspenso </p>";
    }
    //Comprobación de si el alumno está matriculado
    if ($es_matriculado) {
        echo "<p> Estado: Alumno matriculado </p>";
    }
    //Creo variable contador para comparar 
    $contador = 1;
    //Creación de la tabla con bucle while
    echo "<table border = '1'>";
    while ($contador <= 5) {
        echo "<tr>
        <td> Fila número: </td>
        <td> $contador </td>
        </tr>";
        $contador++;
    }
    echo "</table>";
    ?>
</body>

</html>