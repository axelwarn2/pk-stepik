<?php
require_once dirname(dirname(__DIR__)) . '/header.php';

$APPLICATION->SetTitle('Поддержка');
?>

<section class="support-hero">
    <p class="support-hero__text">
        Не нашли ответ на свой вопрос? Мы поможем. Выберите удобный способ связи
        или посмотрите ответы на частые вопросы — обычно отвечаем в течение 24 часов.
    </p>
</section>

<section class="support-section support-section--channels">
    <div class="support-channels">
        <article class="support-channel">
            <div class="support-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/>
                </svg>
            </div>
            <h3 class="support-channel__title">Почта</h3>
            <p class="support-channel__text">Для любых вопросов по обучению и сертификатам.</p>
            <a href="mailto:support@example.com" class="support-channel__link">support@example.com</a>
        </article>

        <article class="support-channel">
            <div class="support-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9.8 15.6 9.6 18c.4 0 .6-.2.9-.4l2.2-2.1 4.5 3.3c.8.4 1.4.2 1.6-.8l2.9-13.6c.3-1.2-.4-1.7-1.3-1.4L2.1 9.7c-1.2.5-1.2 1.2-.2 1.5l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2z"/>
                </svg>
            </div>
            <h3 class="support-channel__title">Телеграм</h3>
            <p class="support-channel__text">Оперативные ответы на короткие вопросы.</p>
            <a href="https://t.me/" class="support-channel__link" target="_blank" rel="noopener">@stepik_support</a>
        </article>

        <article class="support-channel">
            <div class="support-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 15h-2v-2h2Zm0-4h-2V7h2Z"/>
                </svg>
            </div>
            <h3 class="support-channel__title">База знаний</h3>
            <p class="support-channel__text">Готовые ответы на частые вопросы по платформе.</p>
            <a href="/help/faq/" class="support-channel__link">Перейти в раздел</a>
        </article>
    </div>
</section>

<section class="support-section support-section--faq">
    <header class="support-section__header">
        <h2 class="support-section__title">Частые вопросы</h2>
        <p class="support-section__subtitle">Коротко о том, что спрашивают чаще всего.</p>
    </header>

    <div class="support-faq">
        <details class="support-faq__item">
            <summary class="support-faq__question">Как записаться на курс?</summary>
            <div class="support-faq__answer">
                <p>Откройте каталог курсов, выберите подходящий и нажмите «Записаться». Курс появится в разделе «Мои курсы».</p>
            </div>
        </details>

        <details class="support-faq__item">
            <summary class="support-faq__question">Как получить сертификат?</summary>
            <div class="support-faq__answer">
                <p>Сертификат выдаётся после завершения курса с результатом не ниже порога, указанного автором. Проверить прогресс можно в профиле.</p>
            </div>
        </details>

        <details class="support-faq__item">
            <summary class="support-faq__question">Что делать, если не проходит оплата?</summary>
            <div class="support-faq__answer">
                <p>Проверьте лимиты карты и попробуйте другой способ оплаты. Если проблема сохраняется — напишите нам на почту, приложив скриншот ошибки.</p>
            </div>
        </details>

        <details class="support-faq__item">
            <summary class="support-faq__question">Можно ли вернуть деньги за курс?</summary>
            <div class="support-faq__answer">
                <p>Да, если с момента покупки прошло не более 14 дней и вы не прошли больше 20% курса. Напишите на почту поддержки с номером заказа.</p>
            </div>
        </details>

        <details class="support-faq__item">
            <summary class="support-faq__question">Как сменить почту или пароль?</summary>
            <div class="support-faq__answer">
                <p>Зайдите в «Настройки» в меню профиля. Там можно изменить email, пароль и привязанные соцсети.</p>
            </div>
        </details>
    </div>
</section>

<?php
require_once dirname(dirname(__DIR__)) . '/footer.php';