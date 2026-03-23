<?php

session_start([
    'cookie_lifetime' => 24 * 60 * 60,
    'gc_maxlifetime' => 24 * 60 * 60,
    'cookie_path' => '/',
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'lax'
]);

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . '/Core/functions.php';

// autoloading
spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    require base_path("{$class}.php");
});

require base_path('routes.php');

unflash();
