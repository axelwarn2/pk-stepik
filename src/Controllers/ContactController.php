<?php

namespace App\Controllers;

use App\Core\View;

class ContactController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages/help');
        echo $view->render('contacts');
    }
}
