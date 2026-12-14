
<?php

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recogemos el número introducido
    $entrada = trim($_POST["numero"] ?? "");

    // 2. Validamos que sea un número entero positivo
    $numero = filter_var($entrada, FILTER_VALIDATE_INT);

    if ($entrada === "" || $numero === false || $numero < 1) {

        $resultado = "Introduce un número entero positivo.";

    } else {

        // 3. Inicializamos el acumulador de sumas
        $suma = 0;

        // Array para guardar las operaciones realizadas
        $operaciones = [];

        // 4. Recorremos los números hacia adelante
        for ($i = 1; $i <= $numero; $i++) {

            // Acumulamos cada número
            $suma += $i;

            // Guardamos el número sumado
            $operaciones[] = $i;
        }

        // 5. Construimos el resultado
        $resultado = "Suma de los " . $numero . " primeros números: ";

        $resultado .= implode(" + ", $operaciones);

        $resultado .= " = " . $suma;

    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Suma de números naturales</title>
</head>

<body>

    <h1>Sumando de números naturales</h1>

    <form method="POST" action="">

        <label>Introduce un número entero positivo:</label>

        <input type="number" name="numero"
               min="1" step="1" required>

        <br><br>

        <input type="submit" value="Calcular resultado">

    </form>

    <?php if ($resultado != ""): ?>

        <h2>Resultado</h2>

        <p><?= htmlspecialchars($resultado) ?></p>

    <?php endif; ?>

</body>

</html>
