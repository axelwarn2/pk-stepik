<?php

use Bramus\Router\Router;

return static function (Router $router): void {
    $router->get('/', 'App\Controllers\HomeController@index');

    $router->set404(function () {
        http_response_code(404);
        echo 'Страница не найдена';
    });
};