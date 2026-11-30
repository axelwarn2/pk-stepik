<?php

namespace App\Core;

use App\Core\Application;

class View
{
    private string $dirName;

    public function __construct(string $dirName)
    {
        $this->dirName = $dirName;
    }

    public function render(string $template, array $data = []): string
    {
        $APPLICATION = Application::getInstance();

        $filePath = rtrim($this->dirName, "/") . "/" . ltrim($template, "/") . ".php";

        if (!is_file($filePath)) {
            throw new \RuntimeException("Шаблон не найден: {$filePath}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $filePath;

        return (string)ob_get_clean();
    }
}
