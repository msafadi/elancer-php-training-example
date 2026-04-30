<?php

spl_autoload_register(function ($classname) {
    if (str_starts_with($classname, 'App\\')) {
        $classname = lcfirst($classname);
        $path = __DIR__ . '/' . str_replace('\\', '/', $classname) . '.php';
        if (file_exists($path)) {
            include_once $path;
            return;
        }
    }
});
