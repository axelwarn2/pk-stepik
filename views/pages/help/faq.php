<?php
require_once dirname(dirname(__DIR__)) . '/header.php';

$APPLICATION->SetTitle('Вопросы и ответы');
?>

<section class="faq-hero">
    <p class="faq-hero__text">
        Здесь собраны ответы на самые популярные вопросы о платформе, обучении,
        оплате и сертификатах. Если не нашли нужную информацию — загляните в раздел «Поддержка».
    </p>
</section>

<section class="faq-section">

    <div class="faq-group">
        <h2 class="faq-group__title">Начало работы</h2>
        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-item__question">Как зарегистрироваться на платформе?</summary>
                <div class="faq-item__answer">
                    <p>Нажмите кнопку «Регистрация» в шапке сайта. Укажите имя, email и пароль — или войдите через одну из подключённых соцсетей.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Как записаться на курс?</summary>
                <div class="faq-item__answer">
                    <p>Откройте каталог курсов, выберите подходящий и нажмите «Записаться». Курс появится в разделе «Мои курсы».</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Можно ли учиться с телефона?</summary>
                <div class="faq-item__answer">
                    <p>Да, платформа адаптирована под мобильные устройства. Проходить шаги, решать задачи и смотреть прогресс можно с любого браузера.</p>
                </div>
            </details>
        </div>
    </div>

    <div class="faq-group">
        <h2 class="faq-group__title">Обучение и прогресс</h2>
        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-item__question">Как устроен курс?</summary>
                <div class="faq-item__answer">
                    <p>Курс состоит из модулей и уроков. Каждый урок разбит на шаги: теория, практика, задачи с автопроверкой. Двигайтесь в своём темпе.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Что такое «дни без перерыва»?</summary>
                <div class="faq-item__answer">
                    <p>Это счётчик дней подряд, в которые вы заходили на платформу и проходили хотя бы один шаг. Помогает поддерживать привычку учиться регулярно.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Как считается репутация и знания?</summary>
                <div class="faq-item__answer">
                    <p>Знания начисляются за пройденные шаги и решённые задачи. Репутация растёт за активность в сообществе: полезные комментарии, отзывы и помощь другим ученикам.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Можно ли приостановить обучение?</summary>
                <div class="faq-item__answer">
                    <p>Да. Вы можете вернуться к курсу в любой момент — прогресс сохраняется. Если курс стал неактуальным, отправьте его в «Архив».</p>
                </div>
            </details>
        </div>
    </div>

    <div class="faq-group">
        <h2 class="faq-group__title">Оплата и сертификаты</h2>
        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-item__question">Как получить сертификат?</summary>
                <div class="faq-item__answer">
                    <p>Сертификат выдаётся после завершения курса с результатом не ниже порога, указанного автором. Проверить прогресс и скачать сертификат можно в разделе «Сертификаты».</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Что делать, если не проходит оплата?</summary>
                <div class="faq-item__answer">
                    <p>Проверьте лимиты карты и попробуйте другой способ оплаты. Если проблема сохраняется — напишите нам на почту поддержки, приложив скриншот ошибки.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Можно ли вернуть деньги за курс?</summary>
                <div class="faq-item__answer">
                    <p>Да, если с момента покупки прошло не более 14 дней и вы не прошли больше 20% курса. Напишите на почту поддержки с номером заказа.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Есть ли скидки на курсы?</summary>
                <div class="faq-item__answer">
                    <p>Периодически мы запускаем акции и промокоды. Следите за обновлениями в рассылке и социальных сетях платформы.</p>
                </div>
            </details>
        </div>
    </div>

    <div class="faq-group">
        <h2 class="faq-group__title">Аккаунт и безопасность</h2>
        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-item__question">Как сменить почту или пароль?</summary>
                <div class="faq-item__answer">
                    <p>Зайдите в «Настройки» в меню профиля. Там можно изменить email, пароль и привязанные соцсети.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Как удалить аккаунт?</summary>
                <div class="faq-item__answer">
                    <p>В настройках профиля есть раздел «Удаление аккаунта». Обратите внимание: после удаления прогресс и сертификаты восстановить не получится.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-item__question">Кто видит мой профиль?</summary>
                <div class="faq-item__answer">
                    <p>По умолчанию профиль виден другим ученикам. Скрыть статистику, соцсети или сертификаты можно в настройках приватности.</p>
                </div>
            </details>
        </div>
    </div>

    <div class="faq-cta">
        <h2 class="faq-cta__title">Не нашли ответ?</h2>
        <p class="faq-cta__text">Напишите нам — специалисты поддержки помогут разобраться.</p>
        <a href="/help/support/" class="faq-cta__btn">Перейти в поддержку</a>
    </div>

</section>

<?php
require_once dirname(dirname(__DIR__)) . '/footer.php';