<?php
require_once dirname(dirname(__DIR__)) . '/header.php';

$APPLICATION->SetTitle('Контакты');
?>

<section class="contacts-hero">
    <p class="contacts-hero__text">
        Есть вопрос по обучению, оплате или сотрудничеству? Напишите нам удобным способом —
        отвечаем в течение рабочего дня. Если вопрос про курс, сначала загляните в раздел
        «Вопросы и ответы»: возможно, ответ там уже есть.
    </p>
</section>

<section class="contacts-section contacts-section--channels">
    <div class="contacts-channels">
        <article class="contacts-channel">
            <div class="contacts-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/>
                </svg>
            </div>
            <h2 class="contacts-channel__title">Почта</h2>
            <p class="contacts-channel__text">Общие вопросы, сотрудничество и пресса.</p>
            <a href="mailto:hello@example.com" class="contacts-channel__link">hello@example.com</a>
        </article>

        <article class="contacts-channel">
            <div class="contacts-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.3 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.3 1Z"/>
                </svg>
            </div>
            <h2 class="contacts-channel__title">Телефон</h2>
            <p class="contacts-channel__text">Пн–Пт с 10:00 до 19:00 по Москве.</p>
            <a href="tel:+74951234567" class="contacts-channel__link">+7 (495) 123-45-67</a>
        </article>

        <article class="contacts-channel">
            <div class="contacts-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9.8 15.6 9.6 18c.4 0 .6-.2.9-.4l2.2-2.1 4.5 3.3c.8.4 1.4.2 1.6-.8l2.9-13.6c.3-1.2-.4-1.7-1.3-1.4L2.1 9.7c-1.2.5-1.2 1.2-.2 1.5l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2z"/>
                </svg>
            </div>
            <h2 class="contacts-channel__title">Телеграм</h2>
            <p class="contacts-channel__text">Быстрые ответы на короткие вопросы.</p>
            <a href="https://t.me/" class="contacts-channel__link" target="_blank" rel="noopener">@stepik_support</a>
        </article>

        <article class="contacts-channel">
            <div class="contacts-channel__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5Z"/>
                </svg>
            </div>
            <h2 class="contacts-channel__title">Офис</h2>
            <p class="contacts-channel__text">Встречи — по предварительной договорённости.</p>
            <a href="#office" class="contacts-channel__link">Как добраться</a>
        </article>
    </div>
</section>

<section class="contacts-section contacts-section--office" id="office">
    <div class="contacts-office">
        <div class="contacts-office__info">
            <h2 class="contacts-office__title">Офис и реквизиты</h2>
            <p class="contacts-office__text">
                Приходите в гости: покажем, как устроена платформа изнутри, и познакомим с командой.
                Пожалуйста, предупредите о визите заранее — так мы сможем уделить вам время.
            </p>

            <dl class="contacts-office__list">
                <div class="contacts-office__row">
                    <dt class="contacts-office__term">Адрес</dt>
                    <dd class="contacts-office__value">Москва, ул. Ленинская Слобода, 19, офис 402</dd>
                </div>
                <div class="contacts-office__row">
                    <dt class="contacts-office__term">Часы работы</dt>
                    <dd class="contacts-office__value">Пн–Пт, 10:00–19:00 (МСК)</dd>
                </div>
                <div class="contacts-office__row">
                    <dt class="contacts-office__term">Юридическое лицо</dt>
                    <dd class="contacts-office__value">ООО «Степик», ИНН 7712345678</dd>
                </div>
                <div class="contacts-office__row">
                    <dt class="contacts-office__term">Для документов</dt>
                    <dd class="contacts-office__value">
                        <a href="mailto:legal@example.com" class="contacts-office__link">legal@example.com</a>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="contacts-office__map" role="img" aria-label="Схема расположения офиса на карте">
            <span class="contacts-office__map-pin">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5Z"/>
                </svg>
            </span>
            <span class="contacts-office__map-label">Ленинская Слобода, 19</span>
        </div>
    </div>
</section>

<section class="contacts-section contacts-section--cta">
    <div class="contacts-cta">
        <h2 class="contacts-cta__title">Не нашли ответ?</h2>
        <p class="contacts-cta__text">Загляните в раздел «Вопросы и ответы» или напишите в поддержку.</p>

        <div class="contacts-cta__actions">
            <a href="/help/support/" class="contacts-cta__btn">Перейти в поддержку</a>
            <a href="/help/faq/" class="contacts-cta__btn contacts-cta__btn--ghost">Вопросы и ответы</a>
        </div>
    </div>
</section>

<?php
require_once dirname(dirname(__DIR__)) . '/footer.php';
