<?php
require_once dirname(dirname(__DIR__)) . '/header.php';

$APPLICATION->SetTitle('Cookie');
?>

<section class="legal-hero">
    <p class="legal-hero__text">
        Настоящий документ описывает, какие файлы cookie и метрические системы использует
        образовательная платформа, зачем они нужны, как долго хранятся и как вы можете ими
        управлять. Документ является дополнением к Политике конфиденциальности.
    </p>
</section>

<section class="legal-section">
    <nav class="legal-nav" aria-label="Содержание документа">
        <h2 class="legal-nav__title">Содержание</h2>
        <ol class="legal-nav__list">
            <li><a class="legal-nav__link" href="#p1">Что такое cookie</a></li>
            <li><a class="legal-nav__link" href="#p2">Какие бывают cookie</a></li>
            <li><a class="legal-nav__link" href="#p3">Какие cookie мы используем</a></li>
            <li><a class="legal-nav__link" href="#p4">Зачем используются cookie</a></li>
            <li><a class="legal-nav__link" href="#p5">Сроки хранения</a></li>
            <li><a class="legal-nav__link" href="#p6">Как управлять cookie</a></li>
            <li><a class="legal-nav__link" href="#p7">Согласие и изменения</a></li>
            <li><a class="legal-nav__link" href="#p8">Контакты</a></li>
        </ol>
    </nav>

    <div class="legal-content">
        <section class="legal-doc__section" id="p1">
            <h2 class="legal-doc__title">1. Что такое cookie</h2>
            <ol class="legal-doc__list">
                <li>Файлы cookie — это небольшие текстовые файлы, которые сайт сохраняет в браузере устройства пользователя при посещении Платформы.</li>
                <li>Cookie позволяют Платформе запоминать действия и настройки пользователя в течение определённого времени, например сохранять вход в аккаунт и выбранные параметры интерфейса.</li>
                <li>Cookie не являются программами и не могут получить доступ к файлам или иным данным на устройстве пользователя.</li>
                <li>Помимо cookie Платформа использует метрические системы — сервисы веб-аналитики, собирающие обезличенные сведения о посещениях.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p2">
            <h2 class="legal-doc__title">2. Какие бывают cookie</h2>
            <ol class="legal-doc__list">
                <li><strong>Сессионные</strong> — хранятся до закрытия браузера и удаляются после завершения сессии.</li>
                <li><strong>Постоянные</strong> — сохраняются на устройстве в течение указанного срока или до удаления пользователем.</li>
                <li><strong>Собственные (first-party)</strong> — устанавливаются доменом Платформы.</li>
                <li><strong>Сторонние (third-party)</strong> — устанавливаются сервисами, подключёнными к Платформе, например системами веб-аналитики.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p3">
            <h2 class="legal-doc__title">3. Какие cookie мы используем</h2>
            <p class="legal-doc__text">
                Ниже приведён перечень основных файлов cookie, используемых Платформой. Состав
                cookie может уточняться при изменении функционала сайта.
            </p>

            <div class="legal-table-wrap">
                <table class="legal-table">
                    <thead>
                        <tr>
                            <th scope="col">Категория</th>
                            <th scope="col">Название</th>
                            <th scope="col">Назначение</th>
                            <th scope="col">Срок</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Обязательные</td>
                            <td><code>stepik_session</code></td>
                            <td>Идентификация сессии и сохранение входа в аккаунт</td>
                            <td>До закрытия браузера</td>
                        </tr>
                        <tr>
                            <td>Обязательные</td>
                            <td><code>stepik_csrf</code></td>
                            <td>Защита форм от межсайтовой подделки запросов</td>
                            <td>До закрытия браузера</td>
                        </tr>
                        <tr>
                            <td>Функциональные</td>
                            <td><code>cookie_consent</code></td>
                            <td>Запоминание выбора в уведомлении об использовании cookie</td>
                            <td>1 год</td>
                        </tr>
                        <tr>
                            <td>Функциональные</td>
                            <td><code>stepik_theme</code></td>
                            <td>Сохранение выбранной темы оформления</td>
                            <td>1 год</td>
                        </tr>
                        <tr>
                            <td>Аналитические</td>
                            <td><code>_ga</code>, <code>_gid</code></td>
                            <td>Статистика посещаемости и поведения пользователей в обезличенном виде</td>
                            <td>До 2 лет</td>
                        </tr>
                        <tr>
                            <td>Аналитические</td>
                            <td><code>_ym_uid</code>, <code>_ym_d</code></td>
                            <td>Оценка производительности и улучшение работы Платформы</td>
                            <td>До 1 года</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="legal-doc__section" id="p4">
            <h2 class="legal-doc__title">4. Зачем используются cookie</h2>
            <ol class="legal-doc__list">
                <li>Для обеспечения работы Платформы: авторизация, сохранение сессии, защита форм и корректное отображение страниц.</li>
                <li>Для сохранения пользовательских настроек: тема оформления, параметры фильтров, язык интерфейса.</li>
                <li>Для аналитики: оценка количества посетителей, популярности курсов и производительности страниц в обезличенном виде.</li>
                <li>Для безопасности: выявление подозрительной активности и предотвращение злоупотреблений.</li>
                <li>Для улучшения сервиса: анализ того, какие разделы вызывают затруднения у пользователей.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p5">
            <h2 class="legal-doc__title">5. Сроки хранения</h2>
            <ol class="legal-doc__list">
                <li>Сессионные cookie удаляются автоматически после закрытия браузера.</li>
                <li>Постоянные cookie хранятся в течение срока, указанного в таблице раздела 3, либо до их удаления пользователем.</li>
                <li>По истечении срока хранения cookie удаляются или обновляются.</li>
                <li>Обезличенные данные метрических систем хранятся в соответствии с условиями соответствующих сервисов.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p6">
            <h2 class="legal-doc__title">6. Как управлять cookie</h2>
            <ol class="legal-doc__list">
                <li>Пользователь может отключить или удалить cookie в настройках браузера. Порядок действий зависит от браузера и его версии.</li>
                <li>Отключение обязательных cookie может привести к невозможности входа в аккаунт и потери части функционала Платформы.</li>
                <li>Для отказа от аналитических cookie можно воспользоваться настройками соответствующих сервисов веб-аналитики.</li>
                <li>Удаление cookie из браузера не отменяет согласие на обработку данных, ранее полученное на основании использования Платформы.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p7">
            <h2 class="legal-doc__title">7. Согласие и изменения</h2>
            <ol class="legal-doc__list">
                <li>Продолжая пользоваться Платформой после отображения уведомления об использовании cookie, пользователь соглашается с обработкой cookie в объёме, описанном в настоящем документе.</li>
                <li>Оператор вправе изменять настоящий документ, публикуя новую редакцию на Платформе. Актуальная редакция действует с момента опубликования.</li>
                <li>Вопросы, не урегулированные настоящим документом, регулируются Политикой конфиденциальности и законодательством Российской Федерации.</li>
            </ol>
        </section>

        <section class="legal-doc__section" id="p8">
            <h2 class="legal-doc__title">8. Контакты</h2>
            <p class="legal-doc__text">
                По вопросам, связанным с использованием файлов cookie и обработкой персональных
                данных, вы можете обратиться к Оператору.
            </p>
            <ul class="legal-doc__contacts">
                <li><strong>Наименование:</strong> ООО «Степик»</li>
                <li><strong>ИНН:</strong> 7712345678</li>
                <li><strong>Адрес:</strong> 115280, г. Москва, ул. Ленинская Слобода, 19, офис 402</li>
                <li><strong>Вопросы по cookie и данным:</strong> <a class="legal-doc__link" href="mailto:legal@example.com">legal@example.com</a></li>
                <li><strong>Поддержка:</strong> <a class="legal-doc__link" href="mailto:support@example.com">support@example.com</a></li>
                <li><strong>Политика конфиденциальности:</strong> <a class="legal-doc__link" href="/privacy/">/privacy/</a></li>
            </ul>
        </section>
    </div>
</section>

<?php
require_once dirname(dirname(__DIR__)) . '/footer.php';
