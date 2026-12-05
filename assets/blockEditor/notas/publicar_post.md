# ¡Por supuesto! Vamos a crear un **planteamiento claro y un script PHP funcional** que:

---

## ✅ OBJETIVO

* Escanee una carpeta llamada `posts/` (por ejemplo: `/var/www/html/posts/`).
* Detecte todos los archivos `.md` publicados.
* Los lea.
* Muestre su contenido (en bruto o convertido a HTML) en una página.

---

## 🧠 PLANTEAMIENTO

1. **Ubicación**: los archivos publicados estarán en la carpeta `/posts/`, por ejemplo:
   `posts/articulo1.md`, `posts/otra-noticia.md`, etc.

2. **Lectura de archivos**:

   * Usamos `scandir()` para obtener la lista.
   * Filtramos por extensión `.md`.

3. **Renderizado de contenido**:

   * Mostramos el contenido como texto plano.
   * (Opcional) Convertimos Markdown a HTML (con Showdown.js o una librería PHP como [Parsedown](https://parsedown.org/)).

---

## 🧪 EJEMPLO BÁSICO: `ver_publicados.php`

```php
<?php
$postsDir = __DIR__ . '/posts'; // Ruta a la carpeta con los archivos .md
$archivos = array_filter(scandir($postsDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Publicaciones</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        article { background: white; padding: 15px; margin-bottom: 20px; box-shadow: 0 0 5px #ccc; }
        h2 { margin-top: 0; }
        pre { background: #eee; padding: 10px; }
    </style>
</head>
<body>

    <h1>Publicaciones en Markdown</h1>

    <?php foreach ($archivos as $archivo): ?>
        <?php
            $ruta = $postsDir . '/' . $archivo;
            $contenido = file_get_contents($ruta);
        ?>
        <article>
            <h2><?= htmlspecialchars($archivo) ?></h2>
            <pre><?= htmlspecialchars($contenido) ?></pre>
        </article>
    <?php endforeach; ?>

</body>
</html>
```

---

## 🖼️ ¿Quieres mostrar el contenido convertido a HTML?

Puedes hacerlo con **JavaScript y Showdown** (desde CDN):

### ✏️ Sustituye este bloque:

```html
<pre><?= htmlspecialchars($contenido) ?></pre>
```

### Por este:

```html
<div class="markdown-body" id="md<?= md5($archivo) ?>"></div>
<script>
    fetch("<?= 'posts/' . rawurlencode($archivo) ?>")
        .then(res => res.text())
        .then(text => {
            const converter = new showdown.Converter();
            document.getElementById("md<?= md5($archivo) ?>").innerHTML = converter.makeHtml(text);
        });
</script>
```

Y agrega al `<head>`:

```html
<script src="https://cdn.jsdelivr.net/npm/showdown@2.1.0/dist/showdown.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown-dark.css">
```

---

## 🧼 Recomendación de estructura

```
/tu-proyecto/
├── ver_publicados.php
├── posts/
│   ├── hola-mundo.md
│   └── segundo-post.md
```

---

¿Quieres paginación, orden por fecha o estilo blog WordPress? Te puedo ayudar a dar esos pasos también.
