<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Noticias políticas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <?php
        $seccion = "Negociaciones internacionales";
        $titulo = "Ni guerra ni paz: Irán y EEUU entran en una nueva fase de tensión";
        $subtitulo = "Las negociaciones continúan bloqueadas tras varias semanas de alto el fuego, sin avances claros hacia una solución definitiva.";

        $imagen = "imagenes/img.webp";
        $pieImagen = "Representantes internacionales mantienen una reunión diplomática.";

        $autor = "Omar El Yamani";
        $ciudad = "Madrid";
        $fecha = "28 de abril de 2026";
        $hora = "12:30";

        $parrafo1 = "La situación entre Irán y Estados Unidos continúa marcada por la incertidumbre. Aunque no se han producido nuevos ataques importantes, las conversaciones diplomáticas no han conseguido desbloquear el conflicto.";

        $parrafo2 = "Los países implicados mantienen posiciones alejadas y los mediadores internacionales intentan evitar una nueva escalada. La región sigue pendiente de cualquier movimiento político o militar.";

        $parrafo3 = "Por ahora, el escenario se mantiene en una especie de guerra fría, donde no existe una paz real, pero tampoco un enfrentamiento directo abierto.";

        $numeroComentarios = 5;
        $visitas = 2480;
    ?>

    <header class="cabecera">
        <p class="cabecera__seccion"><?php echo $seccion; ?></p>

        <h1 class="cabecera__titulo"><?php echo $titulo; ?></h1>

        <p class="cabecera__subtitulo"><?php echo $subtitulo; ?></p>
    </header>

    <main class="noticia">
        <section class="noticia__imagen">
            <img class="noticia__foto" src="<?php echo $imagen; ?>" alt="Imagen de la noticia">
            <p class="noticia__pie"><?php echo $pieImagen; ?></p>
        </section>

        <article class="contenido">
            <p class="contenido__parrafo"><?php echo $parrafo1; ?></p>
            <p class="contenido__parrafo"><?php echo $parrafo2; ?></p>
            <p class="contenido__parrafo"><?php echo $parrafo3; ?></p>
        </article>

        <section class="estadisticas">
            <p class="estadisticas__dato">Visitas: <?php echo $visitas; ?></p>
            <p class="estadisticas__dato">Comentarios: <?php echo $numeroComentarios; ?></p>
        </section> 
        
        <section class="autor">
            <p class="autor__nombre"><?php echo $autor; ?></p>
            <p class="autor__datos">
                <?php echo $ciudad; ?> | <?php echo $fecha; ?> | <?php echo $hora; ?>
            </p>
        </section>
        
    </main>

</body>
</html>


