<?php
require_once __DIR__ . '/parser/Parsedown.php';
require_once __DIR__ . '/explorer/file_explorer.php';
require_once __DIR__ . '/calendario/classCalendar.php';

$side_bar = new File_explorer();

$parser = new Parsedown();
$request = "";
$markdown = "";
$html = "";

$request = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['preview']);
$markdown = $_POST['markdown'];
if ($request) {
    $html = $parser->text($markdown);
    header('Content-Type: application/json');
    echo json_encode(['html' => $html]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interfaz de Administracíon</title>
    <link rel="stylesheet" href="./style/adminPanel.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown.min.css">
</head>

<body>
    <div class="linkPreview">
        <a href="factory/view_post.php" target="_blank">Página de posts</a>
    </div>
    <div id="master_body">

        <section id="navigation_admin">
            <nav>
                <button class="accordion"><small>TEXT EDITORS</small></button>
                <div class="panel">
                    <a href="editor.php" target="_blank">Editor markdown</a>
                </div>

                <button class="accordion"><small>FILE EXPLORER</small></button>
                <div class="panel">
                    <a href="explorer/view_files.php" target="_blank">Explorador de ficheros</a>
                </div>

                <button class="accordion">Section 3</button>
                <div class="panel">
                    <p>Lorem ipsum...</p>
                </div>
            </nav>
        </section>
        <section id="page_body">
            <h1>Administracíon rápida de todo.</h1>
            <hr>
            <div id="page_body_display">
                <aside id="mdEditor">
                    <h3>Editor para borradores rápidos
                        <hr>marckdown
                    </h3>
                    <section id="mdEditor-interface">
                        <form method="POST">
                            <fieldset>
                                <legend><small>Borrador markdown rápido</small></legend>
                                <button type="submit" class="guardarbtn">
                                    boton guardar
                                </button>
                            </fieldset>
                            <textarea id="markdown" name="markdown" rows="10"
                                cols="30"> <?php htmlspecialchars($markdown) ?> </textarea>
                            <button type="reset" class="limpiarbtn"><small>Limpiar borrador</small></button>
                        </form>
                        <div id="preview_box">
                            <div id="preview" class="markdown-body">
                                <?php $html ?>
                            </div>
                        </div>
                    </section>
                </aside>
                <section id="side_bar">
                    <?php echo $side_bar->explorer_body($side_bar->currentDir, $side_bar->items); ?>
                </section>
            </div>
            <aside id="calendar">
                <?php
                $calendario = new Calendar();
                echo $calendario->calendar();
                ?>
            </aside>
        </section>
    </div>
    <script>
        const textarea = document.getElementById('markdown');
        const preview = document.getElementById('preview');

        textarea.addEventListener('input', () => {
            fetch(window.location.href, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                // body: 'markdown=' + encodeURIComponent(textarea.value)
                body: 'markdown=' + encodeURIComponent(textarea.value) + '&preview=1'
            })
                .then(res => res.json())
                .then(data => {
                    preview.innerHTML = data.html;
                })
                .catch(err => {
                    preview.innerHTML = '<p style="color:red">Error en la vista previa</p>';
                    console.error(err);
                });
        });

        /////////////////////////////////////////////////////////////////////////////////////////////

        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function () {
                /* Toggle between adding and removing the "active" class,
                to highlight the button that controls the panel */
                this.classList.toggle("active");

                /* Toggle between hiding and showing the active panel */
                var panel = this.nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }
        console.log("✅ JavaScript cargado");
    </script>
</body>

</html>