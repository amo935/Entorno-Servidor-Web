
<?php
$relaciones = [
    [
        "numero" => 1,
        "titulo" => "Relación 1",
        "descripcion" => "",
        "total" => 9,
        "estado" => "Disponible",
        "archivo" => "relación1/index.php"
    ],
    [
        "numero" => 2,
        "titulo" => "Relación 2",
        "descripcion" => "",
        "total" => 8,
        "estado" => "Pendiente",
        "archivo" => ""
    ],
    [
        "numero" => 3,
        "titulo" => "Relación 3",
        "descripcion" => "",
        "total" => 6,
        "estado" => "Pendiente",
        "archivo" => ""
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Repositorio personal de ejercicios de programación PHP.">

    <title>Mis Ejercicios | Programación PHP</title>

    <!-- Hoja de estilos principal -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="cabecera">
    <nav class="navbar contenedor" aria-label="Navegación principal">

        <a href="index.php" class="logo">
            <span>Ejercicios</span>
        </a>

        <div class="navegacion">
            <a href="index.php" class="activo">Inicio</a>
            <a href="#relaciones">Relaciones PHP</a>
        </div>

    </nav>
</header>

<main>

    <!-- PORTADA PRINCIPAL -->
    <section class="hero">

        <h1>
            Aprende PHP.
            <br>
            Ejercicio a ejercicio.
        </h1>

        <p>
            Un espacio para recopilar, organizar y consultar
            las prácticas de programación que voy realizando
            durante el curso.
        </p>

        <a class="boton boton-secundario" href="#relaciones">
            Explorar relaciones ↓
        </a>

        <pre><code>&lt;?php

$aprendizaje = "constante";

echo "¡Hola, PHP!";

?&gt;</code></pre>

        <p>
            <strong>PHP 8+</strong> · Practicando y mejorando
        </p>

    </section>

    <!-- RELACIONES DE EJERCICIOS -->
    <section id="relaciones">

        <div class="titulo-seccion">
            <h2>Mis relaciones de ejercicios</h2>

            <p class="subtitulo-seccion">
                Selecciona una relación para consultar sus ejercicios.
            </p>

            <span class="badge">
                <?= count($relaciones) ?> relaciones
            </span>
        </div>

        
        <div class="grid-relaciones">

            <?php foreach ($relaciones as $relacion): ?>

                <article class="tarjeta">

                    <h3>
                        <?php if ($relacion["estado"] === "Disponible"): ?>

                            <a href="<?= htmlspecialchars($relacion["archivo"], ENT_QUOTES, "UTF-8") ?>">
                                <?= htmlspecialchars($relacion["titulo"], ENT_QUOTES, "UTF-8") ?>
                            </a>

                        <?php else: ?>

                            <?= htmlspecialchars($relacion["titulo"], ENT_QUOTES, "UTF-8") ?>

                        <?php endif; ?>
                    </h3>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<!-- PIE DE PÁGINA -->
<footer class="pie">

    <p>
        © <?= date("Y") ?> MisEjercicios PHP · Hecho para aprender.
    </p>

</footer>

</body>
</html>
