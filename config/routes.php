<?php

use Bramus\Router\Router;

return static function (Router $router): void {
    $router->get('/', 'App\Controllers\HomeController@index');

    $router->get('/courses/', 'App\Controllers\CourseController@index');
    $router->get('/my-courses/', 'App\Controllers\MyCoursesController@index');
    $router->get('/favorites/', 'App\Controllers\FavoriteController@index');
    $router->get('/archive/', 'App\Controllers\ArchiveController@index');

    $router->set404(function () {
        http_response_code(404);
        echo 'Страница не найдена';
    });
};
