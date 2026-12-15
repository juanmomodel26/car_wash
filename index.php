<?php
// Front controller: the only entry point. It loads classes and calls the controller.

spl_autoload_register(function (string $class): void {
    foreach (['Config', 'Model', 'Controller'] as $dir) {
        $file = __DIR__ . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// Escapes text before it is printed in HTML (protects against XSS).
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

(new AccueilController())->index();
