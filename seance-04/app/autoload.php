<?php
spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';                       // 1er blanc : App
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }

    $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
    //                                           ^ 2e blanc : /
    if (is_file($chemin)) {
        require $chemin;
    }
});