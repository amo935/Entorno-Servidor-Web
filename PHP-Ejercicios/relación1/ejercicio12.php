
<?php

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recogemos la nota introducida
    $nota = $_POST["nota"] ?? "";

    // Validamos que sea un número entero entre 1 y 10
    if (filter_var($nota, FILTER_VALIDATE_INT) === false ||
        $nota < 1 || $nota > 10) {

        $resultado = "Error: introduce una nota entera entre 1 y 10.";

    } else {

        // Clasificamos la nota mediante switch
        switch ($nota) {

            case 9: case 10:
                $resultado = "Sobresaliente";
                break;

            case 7: case 8:
                $resultado = "Notable";
                break;

            case 6:
                $resultado = "Bien";
                break;

            case 5:
                $resultado = "Suficiente";
                break;

            case 1: case 2: case 3: case 4:
                $resultado = "Suspenso";
                break;

            default:
                $resultado = "Nota no válida.";
                break;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Calificación de notas</title>
</head>

<body>

    <h1>Calificaciones</h1>

    <form method="POST" action="">

        <label>Introduce una nota (1-10):</label>

        <input type="number" name="nota"
               min="1" max="10" step="1" required>

        <br><br>

        <input type="submit" value="Consultar resultado">

    </form>

    <?php if ($resultado != ""): ?>

        <h2>Resultado:</h2>

        <p><?= htmlspecialchars($resultado) ?></p>

    <?php endif; ?>

</body>

</html>
