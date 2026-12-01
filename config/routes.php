<?php

use Bramus\Router\Router;

return static function (Router $router): void {
    // Главная
    $router->get('/', 'App\Controllers\HomeController@index');

    // Раздел "Обучение"
    $router->get('/education/courses/', 'App\Controllers\CourseController@index');
    $router->get('/education/my-courses/', 'App\Controllers\MyCoursesController@index');
    $router->get('/education/favorites/', 'App\Controllers\FavoriteController@index');
    $router->get('/education/archive/', 'App\Controllers\ArchiveController@index');
    $router->get('/education/certificates/', 'App\Controllers\CertificateController@index');

    // Раздел "Сообщество"
    $router->get('/community/reviews/', 'App\Controllers\ReviewController@index');
    $router->get('/community/authors/', 'App\Controllers\AuthorController@index');
    $router->get('/community/rating/', 'App\Controllers\RatingController@index');
    $router->get('/community/comments/', 'App\Controllers\CommentController@index');

    // Раздел "Помощь"
    $router->get('/help/about/', 'App\Controllers\AboutController@index');
    $router->get('/help/support/', 'App\Controllers\SupportController@index');
    $router->get('/help/faq/', 'App\Controllers\FaqController@index');
    $router->get('/help/contacts/', 'App\Controllers\ContactController@index');

    // Раздел "Документы"
    $router->get('/documents/terms/', 'App\Controllers\TermsController@index');
    $router->get('/documents/privacy/', 'App\Controllers\PrivacyController@index');
    $router->get('/documents/offer/', 'App\Controllers\OfferController@index');
    $router->get('/documents/cookies/', 'App\Controllers\CookieController@index');

    $router->set404(function () {
        http_response_code(404);
        echo (new \App\Core\View(dirname(__DIR__) . '/views'))->render('404');
    });
};
