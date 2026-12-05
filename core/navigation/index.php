<?php
require_once __DIR__ . '/Sitemenu/menuRecursivo.php';

function tryMenu() {
    $MENU = new MenuRecursivo();
    return $MENU->getMenu();
}
tryMenu();