<?php
require_once __DIR__ . '/parser/Parsedown.php';

$postsDir = __DIR__ . '/posts';
$archivos = array_filter(scandir($postsDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');

$parser = new Parsedown(); // Parser Markdown -> HTML
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Publicaciones</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown-dark.css">
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            background: #f4f4f4;
        }

        article {
            width: 48%;
            margin: 0 auto;
            background-color: darkcyan;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 0 5px #ccc;
        }

        h2 {
            margin-top: 0;
        }

        .markdown-body {
            background: #fdfdfd;
            padding: 15px;
        }
    </style>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown.min.css">
</head>

<body>

    <section>
        <h2>Publicaciones en Markdown</h2>

        <?php foreach ($archivos as $archivo): ?>
            <?php
            $ruta = $postsDir . '/' . $archivo;
            $contenido = file_get_contents($ruta);
            $html = $parser->text($contenido);
            ?>
            <article>
                <h2><?= htmlspecialchars($archivo) ?></h2>
                <div class="markdown-body">
                    <?= $html ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</body>

</html>