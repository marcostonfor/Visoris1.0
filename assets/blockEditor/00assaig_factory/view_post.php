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
    <?php
    $publisher = Article_component::create('view');
    echo $publisher->new_article();
    ?>
</body>

</html>