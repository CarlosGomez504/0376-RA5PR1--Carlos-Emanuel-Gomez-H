<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de multiplicar</title>

    <style>
        /* Color para filas pares */
        .gris { background-color: lightgray; }

        /* Color para filas impares */
        .azul { background-color: lightblue; }
    </style>
</head>

<body>

<!-- Este es el formulario para que el usuario escriba un número -->
<form method="POST">
    <label>Introduce un número:</label>

    <!-- Aquí el usuario escribe el número -->
    <input type="number" name="aporte">

    <!-- Botón para enviar -->
    <button type="submit">Enviar</button>
</form>

<br>

<!-- Esta es la tabla donde se mostrará el resultado -->
<table border="1">

<?php
// aquí comprobamos si el usuario ha enviado algo
if (isset($_POST['aporte'])) {
    // Guardamos el número que ha escrito el usuario
    $input = $_POST['aporte'];
} else {
    // Si no ha escrito nada, ponemos un número por defecto
    $input = 7;
}

// aquí comprobamos que el número esté entre 1 y 12
if ($input >= 1 && $input <= 12) {

    // Bucle para hacer la tabla del 1 al 10
    for ($i = 1; $i <= 10; $i++) {

        // aquí multiplicamos el número por la posición
        $resultado = $i * $input;

        // Si el número es par ponemos gris
        if ($i % 2 == 0) {
            $clase = "gris";
        } else {
            // Si no, azul
            $clase = "azul";
        }

        // aquí mostramos cada fila de la tabla
        echo "<tr class='$clase'>";
        echo "<td>$input x $i</td>";
        echo "<td>$resultado</td>";
        echo "</tr>";
    }

} else {
    // Si el número no es válido, nos mostrará un error
    echo "<tr><td style='color:red;'>Número no válido (1-12)</td></tr>";
}
?>

</table>

</body>
</html>