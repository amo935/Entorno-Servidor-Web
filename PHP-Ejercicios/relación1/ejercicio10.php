
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recogemos los coeficientes
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    // Comprobamos que los campos no estén vacíos
    if ($a === "" || $b === "" || $c === "") {

        echo "Error: debes introducir los tres coeficientes.";

    } elseif (!is_numeric($a) || !is_numeric($b) || !is_numeric($c)) {

        echo "Todos los valores deben ser numéricos.";

    } else {

        // Convertimos los valores a números
        $a = (float)$a;
        $b = (float)$b;
        $c = (float)$c;

        // Comprobamos que sea una ecuación de segundo grado
        if ($a == 0) {

            echo "El coeficiente 'a' no puede ser cero.";

        } else {

            // Calculamos el discriminante
            $discriminante = pow($b, 2) - 4 * $a * $c;

            // Comprobamos el discriminante
            if ($discriminante < 0) {

                echo "La ecuación no tiene soluciones reales.";

            } elseif ($discriminante == 0) {

                // Una única solución real
                $x = -$b / (2 * $a);

                echo "La ecuación tiene una única solución real:<br>";
                echo "x = " . $x;

            } else {

                // Dos soluciones reales
                $raiz = sqrt($discriminante);

                $x1 = (-$b + $raiz) / (2 * $a);
                $x2 = (-$b - $raiz) / (2 * $a);

                echo "La ecuación tiene dos soluciones reales:<br>";
                echo "Primera: " . $x1 . "<br>";
                echo "Segunda: " . $x2;

            }
        }
    }
}

?>

<h2>Calculadora de ecuaciones de segundo grado</h2>

<form method="POST" action="">
    <label>Coeficiente a:</label>
    <input type="text" name="a" required>

    <br><br>

    <label>Coeficiente b:</label>
    <input type="text" name="b" required>

    <br><br>

    <label>Coeficiente c:</label>
    <input type="text" name="c" required>

    <br><br>

    <input type="submit" value="Calcular">
</form>
