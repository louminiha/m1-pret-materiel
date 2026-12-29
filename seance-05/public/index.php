<?php
session_start();

require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

$routes = require RACINE . '/config/routes.php';

$routeur = new Router();

$routeur->repartir(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    $routes
);
