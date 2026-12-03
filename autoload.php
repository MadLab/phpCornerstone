<?php
declare(strict_types=1);

// For bundled downloads. Composer users use vendor/autoload.php instead.
spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'Cornerstone\\')) {
        $file = __DIR__ . '/src/' . substr($class, strlen('Cornerstone\\')) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});
require_once __DIR__ . '/src/functions.php';
