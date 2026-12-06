<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require_once __DIR__ . '/../../router.php';
    require_once __DIR__ . '/Parsedown.php';
    require_once __DIR__ . '/previewer.php';
    // Crear una instancia de Parsedown
    $parser = new Parsedown();

    // Markdown inicial (puede estar vacío si solo se usa el archivo)
    $mdInicial = "";

    // Crear una instancia de Previewer
    $previewer = new Previewer($parser, $mdInicial);
    $previewer->setArchivo('README.md');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
    
        <header>
            <figure>
                <img src="./img/house.svg" alt="home">
                <figcaption><small>
                    <a href="./README.md">HOME</a>
                </small></figcaption>
            </figure>
        </header>
        <main id="main">
            <section id="navigation">
                <nav id="mySidenav" class="sidenav">
                    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                    <?php require_once __DIR__ . '/../navigation/index.php'; ?>
                </nav>
                <span onclick="openNav()">open</span>
            </section>
            <section class="previewermd markdown-body">
                <?php
                    try {
                        $archivo = isset($_GET['md']) ? 'MD/' . ltrim($_GET['md'], '/') : 'README.md';
                        $previewer->setArchivo($archivo);
                        // 1. Obtenemos el contenido crudo del archivo Markdown.
                        $markdown_raw = $previewer->rendermd($archivo);
                        // 2. (EL CAMBIO) Reemplazamos el placeholder por la URL base real.
                        $markdown_procesado = str_replace('{{BASE_URL}}', BASE_URL, $markdown_raw);
                        // 3. Pasamos el contenido ya procesado al parser.
                        echo $parser->text($markdown_procesado);
                    } catch (Exception $e) {
                        echo "Error: " . $e->getMessage();
                    }
                ?>
            </section>
        </main>
</body>
</html>