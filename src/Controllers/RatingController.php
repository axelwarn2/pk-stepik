<?php

namespace App\Controllers;

use App\Core\View;

class RatingController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages/community');
        echo $view->render('rating');
    }
}
