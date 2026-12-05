<?php
require_once __DIR__ . '/parser/Parsedown.php';

class Publish_view implements Post_publish_interface
{
    public function new_article(): string
    {
        $postsDir = __DIR__ . '/posts';
        $archivos = array_filter(scandir($postsDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');

        $parser = new Parsedown(); // Markdown -> HTML

        $html = "<section>\n<h2>Publicaciones en Markdown</h2>\n";

        if (empty($archivos)) {
            $html .= "<p>No hay publicaciones.</p>\n";
        } else {
            foreach ($archivos as $archivo) {
                $ruta = $postsDir . '/' . $archivo;
                $contenido = file_get_contents($ruta);
                $htmlContenido = $parser->text($contenido);
                $htmlArchivo = htmlspecialchars($archivo);

                $html .= <<<HTML
<article>
    <h2>{$htmlArchivo}</h2>
    <div class="markdown-body">
        {$htmlContenido}
    </div>
</article>

HTML;
            }
        }
        if (empty($html)) {
            echo "<p><strong>Advertencia:</strong> El método <code>new_article</code> no devolvió nada.</p>";
        } else {
            echo $html;
        }

        $html .= "</section>";
        return $html;
    }
}
/* 

 */
/*  public function new_article(): string
   {

       $postsDir = __DIR__ . '/posts';
       $archivos = array_filter(scandir($postsDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'md');

       $parser = new Parsedown(); // Parser Markdown -> HTML

       foreach ($archivos as $archivo) {
           $ruta = $postsDir . '/' . $archivo;
           $contenido = file_get_contents($ruta);
           $html = $parser->text($contenido);
           return <<<HTML
<section>
       <h2>Publicaciones en Markdown</h2>

           <article>
               <h2>{$archivo}</h2>
               <div class="markdown-body">
                   {$html}
               </div>
           </article>
   </section>
HTML;
       }

       return "";

   } */