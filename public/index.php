<?php

require __DIR__ . '/../vendor/autoload.php';

use Bramus\Router\Router;

$router = new Router();

(require __DIR__ . '/../config/routes.php')($router);

$router->run();
