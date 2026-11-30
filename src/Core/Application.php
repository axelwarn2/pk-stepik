<?php

namespace App\Core;

class Application
{
    use \App\Traits\Singleton;

    private string $title = '';
    private array $cssPaths = [];
    private array $jsPaths = [];
    private bool $bufferStarted = false;

    public function SetTitle(string $title): void
    {
        $this->title = $title;
    }

    private function startBuffer(): void
    {
        if (!$this->bufferStarted) {
            $this->bufferStarted = true;
            ob_start();
            
            register_shutdown_function(function() {
                $buffer = ob_get_clean();

                $buffer = str_replace(
                    '<!--APP_TITLE_PLACEHOLDER-->',
                    htmlspecialchars($this->title ?: 'Заголовок'),
                    $buffer
                );

                foreach ($this->cssPaths as $id => $cssPath) {
                    $buffer = str_replace(
                        "<!--$id-->",
                        "<link rel='stylesheet' href='{$cssPath}'>",
                        $buffer
                    );
                }

                foreach ($this->jsPaths as $id => $jsPath) {
                    $buffer = str_replace(
                        "<!--$id-->",
                        "<script src='{$jsPath}'></script>",
                        $buffer
                    );
                }

                echo $buffer;
            });
        }
    }

    public function ShowTitle(): void
    {
        $this->startBuffer();
        echo '<!--APP_TITLE_PLACEHOLDER-->';
    }

    public function addCss(string $cssPath): void
    {
        $this->startBuffer();

        $placeholder = 'APP_CSS' . count($this->cssPaths) . '_PLACEHOLDER';
        $this->cssPaths[$placeholder] = $cssPath;

        echo "<!--{$placeholder}-->";
    }

    public function addJs(string $jsPath): void
    {
        $this->startBuffer();

        $uniplaceholderqueIdJsPath = 'APP_JS' . count($this->jsPaths) . '_PLACEHOLDER';
        $this->jsPaths[$placeholder] = $jsPath;

        echo "<!--{$placeholder}-->";
    }
}