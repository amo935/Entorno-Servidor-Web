
<?php

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recogida y validación de datos
    $datos = [
        "a" => $_POST["a"] ?? null,
        "b" => $_POST["b"] ?? null,
        "c" => $_POST["c"] ?? null
    ];

    $valido = true;

    foreach ($datos as $valor) {
        if (!is_string($valor) ||
            trim($valor) === "" ||
            !is_numeric($valor)) {

            $valido = false;
            break;
        }
    }

    if (!$valido) {

        $resultado = "Error: introduce tres valores numéricos válidos.";

    } else {

        // 2. Conversión a números decimales
        $a = (float) $datos["a"];
        $b = (float) $datos["b"];
        $c = (float) $datos["c"];

        // 3. Comprobación de valores finitos
        if (!is_finite($a) ||
            !is_finite($b) ||
            !is_finite($c)) {

            $resultado = "Error: los valores introducidos son demasiado grandes.";

        } else {

            // 4. Resolución de la ecuación

            // CASO 1: a = 0
            if ($a == 0) {

                // Ecuación lineal: bx + c = 0
                if ($b != 0) {

                    $x = -$c / $b;

                    if (is_finite($x)) {
                        $resultado = "Ecuación de primer grado.<br>";
                        $resultado .= "Solución: x = " . $x;
                    } else {
                        $resultado = "Error: resultado fuera de rango.";
                    }

                } else {

                    // CASO 1.1: a = 0 y b = 0
                    if ($c == 0) {

                        $resultado = "La ecuación tiene infinitas soluciones.";

                    } else {

                        $resultado = "La ecuación no tiene solución.";
                    }
                }

            } else {

                // CASO 2: a != 0

                // CASO 2.1: b = 0
                if ($b == 0) {

                    $radicando = -$c / $a;

                    if (!is_finite($radicando)) {

                        $resultado = "Error: operación fuera de rango.";

                    } elseif ($radicando < 0) {

                        $resultado = "La ecuación no tiene soluciones reales.";

                    } else {

                        $raiz = sqrt($radicando);

                        if ($raiz == 0) {

                            $resultado = "Una única solución real:<br>";
                            $resultado .= "x = 0";

                        } else {

                            $x1 = -$raiz;
                            $x2 = $raiz;

                            $resultado = "Dos soluciones reales:<br>";
                            $resultado .= "x1 = " . $x1 . "<br>";
                            $resultado .= "x2 = " . $x2;
                        }
                    }

                }

                // CASO 2.2: c = 0
                elseif ($c == 0) {

                    $x1 = 0;
                    $x2 = -$b / $a;

                    if (is_finite($x2)) {

                        if ($x2 == 0) {

                            $resultado = "Una única solución real:<br>";
                            $resultado .= "x = 0";

                        } else {

                            $resultado = "Dos soluciones reales:<br>";
                            $resultado .= "x1 = " . $x1 . "<br>";
                            $resultado .= "x2 = " . $x2;
                        }

                    } else {

                        $resultado = "Error: resultado fuera de rango.";
                    }

                }

                // CASO 2.3: fórmula general
                else {

                    $discriminante = pow($b, 2) - 4 * $a * $c;

                    if (!is_finite($discriminante)) {

                        $resultado = "Error: discriminante fuera de rango.";

                    } elseif ($discriminante < 0) {

                        $resultado = "La ecuación no tiene soluciones reales.";

                    } elseif ($discriminante == 0) {

                        $x = -$b / (2 * $a);

                        if (is_finite($x)) {
                            $resultado = "Una única solución real:<br>";
                            $resultado .= "x = " . $x;
                        } else {
                            $resultado = "Error: resultado fuera de rango.";
                        }

                    } else {

                        $raiz = sqrt($discriminante);

                        $x1 = (-$b + $raiz) / (2 * $a);
                        $x2 = (-$b - $raiz) / (2 * $a);

                        if (is_finite($x1) && is_finite($x2)) {

                            $resultado = "Dos soluciones reales:<br>";
                            $resultado .= "x1 = " . $x1 . "<br>";
                            $resultado .= "x2 = " . $x2;

                        } else {

                            $resultado = "Error: resultado fuera de rango.";
                        }
                    }
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ecuaciones de segundo grado</title>
</head>

<body>

    <h1>Calculadora de ecuaciones</h1>

    <p>Introduce los coeficientes de la ecuación ax² + bx + c = 0</p>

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

    <?php if ($resultado != ""): ?>

        <h2>Resultado</h2>
        <p><?= $resultado ?></p>

    <?php endif; ?>

</body>
</html>
