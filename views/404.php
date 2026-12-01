<?php
require_once __DIR__ . '/header.php';

$APPLICATION->SetTitle('Страница не найдена');
?>

<section class="error-page">
    <div class="error-page__inner">

        <div class="error-page__code" aria-hidden="true">404</div>

        <h1 class="error-page__title">Страница не найдена</h1>

        <p class="error-page__text">
            Возможно, страница была удалена, переименована или вы ошиблись в адресе.
            Попробуйте вернуться на главную или воспользоваться поиском.
        </p>
    </div>
</section>

<?php
require_once __DIR__ . '/footer.php';