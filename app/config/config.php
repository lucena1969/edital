<?php
declare(strict_types=1);

// (Dev) mostre erros enquanto montamos
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
error_reporting(E_ALL);

// Caminhos absolutos
define('BASE_PATH', dirname(__DIR__, 2));          // .../verticalizador
define('APP_PATH',  BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH  . '/views');
define('CTRL_PATH', APP_PATH  . '/controllers');
define('MODEL_PATH',APP_PATH  . '/models');
define('HELPER_PATH',APP_PATH . '/helpers');

// Autoload do Composer (apenas 1x)
require_once BASE_PATH . '/vendor/autoload.php';

// DB
define('DB_HOST', 'localhost');
define('DB_NAME', 'verticalizador');
define('DB_USER', 'root');
define('DB_PASS', '');

// Sessão (precisa pro CSRF)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Autoload simples do app (com caminhos absolutos)
spl_autoload_register(function (string $class): void {
    $map = [
        CTRL_PATH . "/{$class}.php",
        MODEL_PATH . "/{$class}.php",
        HELPER_PATH . "/{$class}.php",
    ];
    foreach ($map as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
