
<?php
$carpetaEjercicios = __DIR__;

$archivos = glob($carpetaEjercicios . "/ejercicio*.php");

$ejercicios = [];

foreach ($archivos as $archivo) {
    $ejercicios[] = basename($archivo);
}

natsort($ejercicios);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relación 1 | Introducción a PHP</title>

    <link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="cabecera">
    <nav class="navbar contenedor">

        <a href="../index.php" class="logo">
            Mis<span>Ejercicios.</span>
        </a>

        <div class="navegacion">
            <a href="../index.php">Inicio</a>
            <a href="index.php" class="activo">Relación 1</a>
        </div>

    </nav>
</header>

<main>

    <section class="hero">

        <h1>Introducción a PHP</h1>

        <p>
            Primera relación de ejercicios de programación PHP.
            Aquí encontrarás las prácticas sobre variables,
            tipos de datos, arrays y operaciones.
        </p>

    </section>

    <section>

        <h2>Listado de ejercicios</h2>

        <p class="subtitulo-seccion">
            Selecciona un ejercicio para acceder a su contenido.
        </p>

        <div class="contenido-ejercicio">

            <?php if (count($ejercicios) > 0): ?>

                <ul class="lista-ejercicios">

                    <?php foreach ($ejercicios as $ejercicio): ?>

                        <li>
                            <a href="<?= htmlspecialchars($ejercicio, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(
                                    ucfirst(str_replace(
                                        [".php", "ejercicio"],
                                        ["", "Ejercicio "],
                                        $ejercicio
                                    )),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                                →
                            </a>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php else: ?>

                <p class="mensaje">
                    Todavía no hay ejercicios disponibles.
                </p>

            <?php endif; ?>

            <p>
                Total de ejercicios:
                <strong><?= count($ejercicios) ?></strong>
            </p>

        </div>

        <a href="../index.php" class="boton boton-secundario">
            ← Volver al inicio
        </a>

    </section>

</main>

<footer class="pie">
    <p>© <?= date("Y") ?> MisEjercicios PHP · Hecho para aprender.</p>
</footer>

</body>
</html>
