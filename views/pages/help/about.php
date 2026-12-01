<?php
$hiddenMainTitle = true;
require_once dirname(dirname(__DIR__)) . '/header.php';

$APPLICATION->SetTitle('О платформе');
?>

<section class="about-hero">
    <h1 class="about-hero__badge">О платформе</h1>
    <p class="about-hero__text">
        Stepik — это образовательная платформа, где собраны курсы по программированию,
        дизайну, аналитике, менеджменту и десяткам других направлений. Проходите уроки,
        решайте задачи, следите за прогрессом и получайте подтверждённые сертификаты.
    </p>
</section>

<section class="about-stats">
    <div class="about-stats__item">
        <div class="about-stats__value">500+</div>
        <div class="about-stats__label">курсов в каталоге</div>
    </div>
    <div class="about-stats__item">
        <div class="about-stats__value">30 000+</div>
        <div class="about-stats__label">активных учеников</div>
    </div>
    <div class="about-stats__item">
        <div class="about-stats__value">120 000+</div>
        <div class="about-stats__label">выдано сертификатов</div>
    </div>
    <div class="about-stats__item">
        <div class="about-stats__value">98%</div>
        <div class="about-stats__label">довольны обучением</div>
    </div>
</section>

<section class="about-section about-section--features">
    <header class="about-section__header">
        <h2 class="about-section__title">Почему учатся у нас</h2>
        <p class="about-section__subtitle">Всё, что нужно для комфортного и результативного обучения — в одном месте.</p>
    </header>

    <div class="about-features">
        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm0 2v2h16V7H4Zm0 4v6h16v-6H4Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Структурированные курсы</h3>
            <p class="about-feature__text">Курсы разбиты на модули, уроки и шаги. Каждый шаг — короткий и с практикой, чтобы двигаться без перегрузки.</p>
        </article>

        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 2 9l10 6 8-4.8V15h2V9L12 3Zm-6 9v4.5c0 .8 2.7 3 6 3s6-2.2 6-3V12l-6 3.6L6 12Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Практика и задачи</h3>
            <p class="about-feature__text">После теории — задачи с автопроверкой. Знания и репутация растут вместе с количеством решённых задач.</p>
        </article>

        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 15h-2v-2h2Zm0-4h-2V7h2Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Прозрачный прогресс</h3>
            <p class="about-feature__text">Видно, сколько шагов пройдено, сколько осталось и сколько дней вы учитесь без перерыва.</p>
        </article>

        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2 9.2 8.3 2 9l5.4 4.6L5.8 21 12 17.3 18.2 21l-1.6-7.4L22 9l-7.2-.7L12 2Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Сертификаты</h3>
            <p class="about-feature__text">Завершите курс с нужным результатом — и получите сертификат, который можно приложить к резюме или портфолио.</p>
        </article>

        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm-8 0a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-2.7 0-8 1.3-8 4v3h10v-3c0-1 .4-1.9 1-2.6A12.4 12.4 0 0 0 8 13Zm8 0c-1.1 0-2.4.1-3.6.4a5 5 0 0 1 1.6 3.6v3h10v-3c0-2.7-5.3-4-8-4Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Сообщество</h3>
            <p class="about-feature__text">Комментарии к шагам, обсуждения и отзывы о курсах помогают разобраться в сложных темах и найти единомышленников.</p>
        </article>

        <article class="about-feature">
            <div class="about-feature__icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2 4 6v6c0 5 3.4 9.4 8 10 4.6-.6 8-5 8-10V6l-8-4Zm0 4 5 2.5V12c0 3.6-2.2 6.9-5 7.7-2.8-.8-5-4.1-5-7.7V8.5L12 6Z"/>
                </svg>
            </div>
            <h3 class="about-feature__title">Безопасность и приватность</h3>
            <p class="about-feature__text">Данные аккаунта под защитой. Управляйте видимостью профиля, соцсетей и сертификатов в настройках.</p>
        </article>
    </div>
</section>

<section class="about-section about-section--steps">
    <header class="about-section__header">
        <h2 class="about-section__title">Как проходит обучение</h2>
        <p class="about-section__subtitle">Четыре простых шага от регистрации до сертификата.</p>
    </header>

    <ol class="about-steps">
        <li class="about-step">
            <span class="about-step__num">01</span>
            <h3 class="about-step__title">Выберите курс</h3>
            <p class="about-step__text">В каталоге можно фильтровать курсы по направлению, цене и дате. Добавляйте интересное в избранное.</p>
        </li>
        <li class="about-step">
            <span class="about-step__num">02</span>
            <h3 class="about-step__title">Учитесь по шагам</h3>
            <p class="about-step__text">Каждый урок состоит из коротких шагов: теория, задачи, разборы. Двигайтесь в своём темпе.</p>
        </li>
        <li class="about-step">
            <span class="about-step__num">03</span>
            <h3 class="about-step__title">Следите за прогрессом</h3>
            <p class="about-step__text">В профиле видно пройденные шаги, решённые задачи, репутацию и серию дней без перерыва.</p>
        </li>
        <li class="about-step">
            <span class="about-step__num">04</span>
            <h3 class="about-step__title">Получите сертификат</h3>
            <p class="about-step__text">Наберите нужный балл — и сертификат появится в разделе «Сертификаты» с уникальной ссылкой.</p>
        </li>
    </ol>
</section>

<?php
require_once dirname(dirname(__DIR__)) . '/footer.php';