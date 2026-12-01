<?php

use Bramus\Router\Router;

return static function (Router $router): void {
    // Главная
    $router->get('/', 'App\Controllers\HomeController@index');

    // Шапка
    $router->get('/courses/', 'App\Controllers\CourseController@index');
    $router->get('/my-courses/', 'App\Controllers\MyCoursesController@index');
    $router->get('/favorites/', 'App\Controllers\FavoriteController@index');
    $router->get('/archive/', 'App\Controllers\ArchiveController@index');

    // Подвал: Обучение
    $router->get('/certificates/', 'App\Controllers\CertificateController@index');

    // Подвал: Сообщество
    $router->get('/reviews/', 'App\Controllers\ReviewController@index');
    $router->get('/authors/', 'App\Controllers\AuthorController@index');
    $router->get('/rating/', 'App\Controllers\RatingController@index');
    $router->get('/comments/', 'App\Controllers\CommentController@index');

    // Подвал: Помощь
    $router->get('/about/', 'App\Controllers\AboutController@index');
    $router->get('/support/', 'App\Controllers\SupportController@index');
    $router->get('/faq/', 'App\Controllers\FaqController@index');
    $router->get('/contacts/', 'App\Controllers\ContactController@index');

    // Подвал: Документы
    $router->get('/terms/', 'App\Controllers\TermsController@index');
    $router->get('/privacy/', 'App\Controllers\PrivacyController@index');
    $router->get('/offer/', 'App\Controllers\OfferController@index');
    $router->get('/cookies/', 'App\Controllers\CookieController@index');

    $router->set404(function () {
        http_response_code(404);
        echo (new \App\Core\View(dirname(__DIR__) . '/views'))->render('404');
    });
};
