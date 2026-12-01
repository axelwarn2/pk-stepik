<?php

namespace App\Controllers;

use App\Core\View;

class AboutController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages/help');
        echo $view->render('about');
    }
}
