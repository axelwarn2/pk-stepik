<?php

namespace App\Controllers;

use App\Core\View;

class MyCoursesController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages/education');
        echo $view->render('my-courses');
    }
}
