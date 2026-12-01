<?php

namespace App\Controllers;

use App\Core\View;

class ArchiveController
{
    public function index(): void
    {
        $view = new View(dirname(__DIR__, 2) . '/views/pages');
        echo $view->render('archive');
    }
}
