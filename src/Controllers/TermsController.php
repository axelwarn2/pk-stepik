<?php

namespace App\Controllers;

use App\Core\View;

class TermsController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages/documents');
        echo $view->render('terms');
    }
}
