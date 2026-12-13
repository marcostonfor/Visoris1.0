<?php
    /**
 * MenuRecursivo
 *
 * @param  mixed $directorio
 * @param  mixed $rutaRelativa
 * @param  mixed $isSubmenu
 * @return void
 */
    class MenuRecursivo
    {
    protected string $baseDir = "";

    public function setMenu($directorio, $rutaRelativa = '', $isSubmenu = false): string
    {
        if ($directorio === '' || ! is_dir($directorio)) {
            return '';
        }

        $ulClass = $isSubmenu ? ' class="submenu"' : '';
        $html    = "<ul$ulClass>";
        // Enlace al README de la raíz solo en el primer nivel del menú
        if (!$isSubmenu) {
            $html .= '<li class="home"><a href="./"><img src="./img/house.svg" alt="home"> Inicio</a></li>';
        }
        $items   = scandir($directorio);

        $carpetasAignorar = ['Subidasmd', 'Media'];

        foreach ($items as $item) {
            if (
                strpos($item, '.') === 0 ||
                ($directorio === $this->baseDir && in_array($item, $carpetasAignorar))
            ) {
                continue;
            }
            $rutaAbsoluta         = $directorio . '/' . $item;
            $rutaRelativaCompleta = ltrim($rutaRelativa . '/' . $item, '/');

            // var_dump($directorio, is_dir($directorio));
            if (is_dir($rutaAbsoluta)) {
                // Ocultar prefijo numérico si existe
                $nombreVisual  = preg_replace('/^\d{2}-/', '', $item);
                $html         .= "<li class='capitulo'>📁 $nombreVisual";
                $html         .= $this->setMenu($rutaAbsoluta, $rutaRelativaCompleta, true);
                $html         .= "</li>";
            } elseif (is_file($rutaAbsoluta)) {
                if (preg_match('/\.md$/i', $item)) {
                    $url       = '?md=' . urlencode($rutaRelativaCompleta);
                    $contenido = @file($rutaAbsoluta);
                    $titulo    = null;
                    if ($contenido) {
                        foreach ($contenido as $linea) {
                            if (stripos(trim($linea), 'title:') === 0) {
                                $titulo = trim(substr(trim($linea), strlen('title:')));
                                break;
                            }
                        }
                    }
                    $linkText = ! empty($titulo) ? $titulo : 'Sin título';
                    $html     .= "<li><a href=\"$url\">$linkText</a></li>";
                } else {
                    $url   = '?ruta=' . urlencode($rutaRelativaCompleta);
                    $html .= "<li><a href=\"$url\">$item</a></li>";
                }
            }
        }
        $html .= "</ul>";
        return $html;
    }

    public function __construct()
    {
        /**
         * Carpeta raíz donde están los .md
         * archivos .md son la base de las
         * publicacíones y páginas del blog
         * @var mixed
         */
        // $dir = trim($this->baseDir ?? '');
        $this->baseDir = $this->baseDir !== ''
            ? rtrim($this->baseDir, '/')
            : dirname(__DIR__, 3) . '/MD';

    }

    public function getMenu()
    {
        echo $this->setMenu($this->baseDir);
    }

    }
?>

<style>
    #navition nav ul li {
        cursor: pointer;
    }
    #navigation nav ul .submenu {
        display: none;
        cursor: pointer;
    }

    #navigation nav ul li:hover .submenu {
        display: block;
    }
</style>
