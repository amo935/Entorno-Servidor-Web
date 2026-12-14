
<?php

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recogemos el número introducido
    $entrada = trim($_POST["numero"] ?? "");

    // 2. Validamos que sea un número entero
    $numero = filter_var($entrada, FILTER_VALIDATE_INT);

    if ($entrada === "" || $numero === false || $numero < 0) {

        $resultado = "Error: introduce un número entero positivo o cero.";

    } else {

        // 3. Inicializamos el acumulador y el recorrido
        $factorial = 1;
        $contador = [];
        $overflow = false;

        // 4. Calculamos el factorial recorriendo hacia atrás
        for ($i = $numero; $i >= 1; $i--) {

            // Comprobamos si la multiplicación provocaría overflow
            if ($factorial > intdiv(PHP_INT_MAX, $i)) {

                $overflow = true;
                break;

            }

            // Acumulamos el producto
            $factorial *= $i;

            // Guardamos cada multiplicación realizada
            $contador[] = $i;
        }

        // 5. Mostramos los resultados
        if ($overflow) {

            $resultado = "Error: se ha producido un overflow.<br>";
            $resultado .= "El factorial supera el valor entero máximo permitido por PHP.<br>";

            if (!empty($contador)) {
                $resultado .= "Cálculos realizados: " .
                    implode(" × ", $contador);
            }

        } else {

            $resultado = "Factorial de " . $numero . ":<br>";

            if ($numero == 0) {

                $resultado .= "0! = 1";

            } else {
                $resultado .= implode(" × ", $contador);
                $resultado .= " = " . $factorial;

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cálculo del factorial</title>
</head>

<body>

    <h1>Calculadora de factoriales</h1>

    <form method="POST" action="">

        <label>Introduce un número natural:</label>

        <input type="number" name="numero"
               min="0" step="1" required>

        <br><br>

        <input type="submit" value="Calcular factorial">

    </form>

    <?php if ($resultado != ""): ?>

        <h2>Resultado</h2>

        <p><?= $resultado ?></p>

    <?php endif; ?>

</body>

</html>
