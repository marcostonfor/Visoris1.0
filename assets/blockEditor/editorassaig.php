<?php
    // editor.php

    $draftDir     = __DIR__ . '/Draft';
    $publishedDir = __DIR__ . '/posts';

    $drafts    = array_filter(scandir($draftDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');
    $published = array_filter(scandir($publishedDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');

    // $draftDir = __DIR__ . '/Draft';

    // Asegurarse de que el directorio exista
    if (! is_dir($draftDir)) {
    mkdir($draftDir, 0777, true);
    }

    // Listar archivos .md
    $archivos = array_filter(
    scandir($draftDir),
    fn($f) =>
    pathinfo($f, PATHINFO_EXTENSION) === 'md' && is_file($draftDir . '/' . $f)
    );

    $contenido     = '';
    $nombreArchivo = '';

    if (isset($_GET['archivo'])) {
    $archivoSolicitado = basename($_GET['archivo']);
    $rutaSolicitada    = dirname($_GET['archivo']); // Draft o Published
    $rutaArchivo       = __DIR__ . '/' . $rutaSolicitada . '/' . $archivoSolicitado;

    if (file_exists($rutaArchivo)) {
        $contenido     = file_get_contents($rutaArchivo);
        $nombreArchivo = $rutaSolicitada . '/' . $archivoSolicitado;
    }
    }

    // Si se pasa un archivo por GET, cargarlo
    /* if (isset($_GET['archivo'])) {
    $archivoSolicitado = basename($_GET['archivo']);
    $rutaArchivo = $draftDir . '/' . $archivoSolicitado;

    if (file_exists($rutaArchivo)) {
        $contenido = file_get_contents($rutaArchivo);
        $nombreArchivo = $archivoSolicitado;
    }
} */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor de archivos markdown</title>
        <style>
        #editor {
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            font-family: sans-serif;
            padding: 20px;
        }

        #markdownForm {
            width: 48%;
        }

        textarea {
            width: 100%;
            height: 400px;
        }

        #preview {
            width: 30rem;
            height: 540px;
            border: 1px solid #ccc;
            padding: 10px;
            overflow-y: scroll;
        }

        input[type="text"] {
            width: 100%;
            padding: 5px;
        }

        select {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
        }

        #recientes {
            width: 13%;
            padding: 5px;
            border: 3px solid black;
        }

        #recientes menu {
            display: none;
        }

        #recientes:hover menu {
            display: block;
        }

        #recientes select {
            display: block;
        }
    </style>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown-dark.css">
</head>
<body>
    <main>
        <header>
            <div id="headings">
                <h1>Editor Markdown</h1>
            </div>
            <hr class="topmenuapp">
            <form id="recientes" action="#">
            <label><small>RECÍENTES</small></label>
                <menu>
            <select onchange="location = this.value">
                <option value="Archivos recíentes">-- Archivos recíentes --</option>

                <optgroup label="Borradores">
                    <?php foreach ($drafts as $archivo): ?>
                        <option value="?archivo=<?php echo urlencode('Draft/' . $archivo) ?>" <?php echo $nombreArchivo === 'Draft/' . $archivo ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($archivo) ?>
                        </option>
                    <?php endforeach; ?>
                </optgroup>

                <optgroup label="Publicados">
                    <?php foreach ($published as $archivo): ?>
                        <option value="?archivo=<?php echo urlencode('Published/' . $archivo) ?>" <?php echo $nombreArchivo === 'Published/' . $archivo ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($archivo) ?>
                        </option>
                    <?php endforeach; ?>
                </optgroup>
            </select>
                </menu>
            </form>
        </header>
    </main>
</body>
</html>
