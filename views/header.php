<?php
$currentUser = [
    'id' => 1,
    'full_name' => 'Петр Васильев',
    'avatar' => 'https://example.com/avatar4.jpg',
    'reputation' => 75,
    'knowledge' => 150,
    'days_without_break' => 8,
    'is_active' => true,
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/images/favicon.ico" sizes="any">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <?php $APPLICATION->addCss('/css/root.css'); ?>
    <?php $APPLICATION->addCss('/css/header.css'); ?>
    <?php $APPLICATION->addCss('/css/pages.css'); ?>
    <?php $APPLICATION->addCss('/css/footer.css'); ?>
</head>

<body>
<header class="header">
    <div class="header__inner">
        <a href="/" class="header__logo">
            <span class="header__logo-mark">S</span>
            <span class="header__logo-text">Stepik</span>
        </a>

        <nav class="header__nav nav">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="/education/courses/" class="nav__link">Каталог курсов</a>
                </li>
                <li class="nav__item">
                    <a href="/education/my-courses/" class="nav__link">Мои курсы</a>
                </li>
                <li class="nav__item">
                    <a href="/education/favorites/" class="nav__link">Избранное</a>
                </li>
                <li class="nav__item">
                    <a href="/education/archive/" class="nav__link">Архив</a>
                </li>
            </ul>
        </nav>

        <form class="header__search search" role="search" action="/search/" method="get">
            <label class="search__label">
                <svg class="search__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10 4a6 6 0 1 0 3.9 10.6l4.3 4.3 1.4-1.4-4.3-4.3A6 6 0 0 0 10 4Zm0 2a4 4 0 1 1 0 8 4 4 0 0 1 0-8Z"/>
                </svg>
                <input
                    class="search__input"
                    type="search"
                    name="q"
                    placeholder="Поиск курсов..."
                    autocomplete="off"
                >
            </label>
        </form>

        <div class="header__actions">
            <?php if ($currentUser['is_active']): ?>
                <div class="user-menu">
                    <button class="user-menu__trigger" type="button" aria-label="Меню профиля" aria-expanded="false">
                        <img
                            class="user-menu__avatar"
                            src="<?= $currentUser['avatar'] ?>"
                            alt="<?= $currentUser['full_name'] ?>"
                            width="36"
                            height="36"
                        >
                        <span class="user-menu__name"><?= $currentUser['full_name'] ?></span>
                        <svg class="user-menu__chevron" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </button>

                    <div class="user-menu__dropdown" role="menu">
                        <div class="user-menu__stats">
                            <div class="user-menu__stat">
                                <span class="user-menu__stat-value"><?= (int)$currentUser['reputation'] ?></span>
                                <span class="user-menu__stat-label">репутация</span>
                            </div>
                            <div class="user-menu__stat">
                                <span class="user-menu__stat-value"><?= (int)$currentUser['knowledge'] ?></span>
                                <span class="user-menu__stat-label">знания</span>
                            </div>
                            <div class="user-menu__stat">
                                <span class="user-menu__stat-value"><?= (int)$currentUser['days_without_break'] ?></span>
                                <span class="user-menu__stat-label">дней без перерыва</span>
                            </div>
                        </div>

                        <ul class="user-menu__list" role="none">
                            <li role="none"><a href="/profile/" class="user-menu__link" role="menuitem">Профиль</a></li>
                            <li role="none"><a href="/certificates/" class="user-menu__link" role="menuitem">Сертификаты</a></li>
                            <li role="none"><a href="/reviews/" class="user-menu__link" role="menuitem">Отзывы</a></li>
                            <li role="none"><a href="/settings/" class="user-menu__link" role="menuitem">Настройки</a></li>
                            <li role="none"><a href="/logout/" class="user-menu__link user-menu__link--danger" role="menuitem">Выйти</a></li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <button class="header__btn header__btn--ghost" type="button">Войти</button>
                <button class="header__btn header__btn--primary" type="button">Регистрация</button>
            <?php endif; ?>
        </div>

        <button
            class="header__burger burger"
            type="button"
            aria-label="Открыть меню"
            aria-controls="mobile-menu"
            aria-expanded="false"
            data-js="burger-toggle"
        >
            <span class="burger__line"></span>
            <span class="burger__line"></span>
            <span class="burger__line"></span>
        </button>
    </div>
</header>

<div class="mobile-menu" id="mobile-menu" data-js="mobile-menu" aria-hidden="true">
    <div class="mobile-menu__backdrop" data-js="mobile-menu-backdrop"></div>

    <aside class="mobile-menu__panel" role="dialog" aria-modal="true" aria-label="Меню навигации">
        <div class="mobile-menu__header">
            <a href="/" class="header__logo">
                <span class="header__logo-mark">S</span>
                <span class="header__logo-text">Stepik</span>
            </a>
            <button
                class="mobile-menu__close"
                type="button"
                aria-label="Закрыть меню"
                data-js="mobile-menu-close"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" width="20" height="20">
                    <path d="M6 6l12 12M18 6l-12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <form class="mobile-menu__search search" role="search" action="/search/" method="get">
            <label class="search__label">
                <svg class="search__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10 4a6 6 0 1 0 3.9 10.6l4.3 4.3 1.4-1.4-4.3-4.3A6 6 0 0 0 10 4Zm0 2a4 4 0 1 1 0 8 4 4 0 0 1 0-8Z"/>
                </svg>
                <input class="search__input" type="search" name="q" placeholder="Поиск курсов..." autocomplete="off">
            </label>
        </form>

        <nav class="mobile-menu__nav nav nav--vertical">
            <ul class="nav__list">
                <li class="nav__item"><a href="/education/courses/" class="nav__link">Каталог курсов</a></li>
                <li class="nav__item"><a href="/education/my-courses/" class="nav__link">Мои курсы</a></li>
                <li class="nav__item"><a href="/education/favorites/" class="nav__link">Избранное</a></li>
                <li class="nav__item"><a href="/education/archive/" class="nav__link">Архив</a></li>
            </ul>
        </nav>

        <?php if ($currentUser['is_active']): ?>
            <div class="mobile-menu__user">
                <div class="mobile-menu__user-head">
                    <img class="user-menu__avatar" src="<?= $currentUser['avatar'] ?>" alt="<?= $currentUser['full_name'] ?>" width="48" height="48">
                    <div>
                        <div class="mobile-menu__user-name"><?= $currentUser['full_name'] ?></div>
                        <div class="mobile-menu__user-stats">
                            <?= (int)$currentUser['reputation'] ?> реп. · <?= (int)$currentUser['knowledge'] ?> знаний · <?= (int)$currentUser['days_without_break'] ?> дн.
                        </div>
                    </div>
                </div>

                <ul class="user-menu__list">
                    <li><a href="/profile/" class="user-menu__link">Профиль</a></li>
                    <li><a href="/profile//certificates/" class="user-menu__link">Сертификаты</a></li>
                    <li><a href="/profile//reviews/" class="user-menu__link">Отзывы</a></li>
                    <li><a href="/profile/settings/" class="user-menu__link">Настройки</a></li>
                    <li><a href="/profile/logout/" class="user-menu__link user-menu__link--danger">Выйти</a></li>
                </ul>
            </div>
        <?php else: ?>
            <div class="mobile-menu__auth">
                <button class="header__btn header__btn--ghost" type="button">Войти</button>
                <button class="header__btn header__btn--primary" type="button">Регистрация</button>
            </div>
        <?php endif; ?>
    </aside>
</div>

<main class="main">
    <?php if (!isset($hiddenMainTitle) || !$hiddenMainTitle): ?>
    <h1 class="main__title">
        <?php $APPLICATION->ShowTitle(); ?>
    </h1>
    <?php endif; ?>