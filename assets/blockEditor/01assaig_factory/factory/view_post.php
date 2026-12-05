<?php
require_once __DIR__ . '/article_component.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicaciones</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown-dark.css">
    <style>
        @import url('https://fonts.cdnfonts.com/css/frijole');
        body {
            font-family: sans-serif;
            padding: 20px;
            background:hsl(34, 96.50%, 77.50%);
        }

        .post {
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
            padding: 15px;
        }

        .prueba_grid {

            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .paginacion {
            width: fit-content;
            margin: 0.5rem auto;
            padding: 0.2rem 0.3rem;
            border: 0.1rem solid black;
            background-color: #f0d;
            color: black;
            text-shadow: 0 0 20px aliceblue;
            font-family: 'Frijole', sans-serif;
        }

        .paginacion a {
            color: dodgerblue;
        }

        .paginacion small {
            background-color: #ffe !important;
        }
    </style>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown.min.css">
</head>

<body>
    <?php
    $publisher = Article_component::create('view');
    echo $publisher->new_article();
    ?>
</body>

</html>