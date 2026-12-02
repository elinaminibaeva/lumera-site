<?php
// Данные сайта LUMERA: меню, преимущества, направления, категории.

$site = [
    'name'  => 'LUMERA',
    'tag'   => 'Путешествия с характером',
    'email' => 'travel@lumera.ru',
    'year'  => date('Y'),
];

$nav = [
    ['href' => '#top',        'title' => 'Главная'],
    ['href' => '#directions', 'title' => 'Направления'],
    ['href' => '#tours',      'title' => 'Туры'],
    ['href' => '#about',      'title' => 'О нас'],
    ['href' => '#contacts',   'title' => 'Контакты'],
];

$features = [
    ['title' => 'Личный подход',  'text' => 'Маршрут под ваши желания',
     'icon'  => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true"><path d="M13 2c.8 5.6 5.4 10.2 11 11-5.6.8-10.2 5.4-11 11-.8-5.6-5.4-10.2-11-11C7.6 12.2 12.2 7.6 13 2Z" stroke="#66c0c3" stroke-width="1.6" stroke-linejoin="round"/></svg>'],
    ['title' => 'Лучшие отели',   'text' => 'Тщательно отобранные места',
     'icon'  => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true"><rect x="5" y="5" width="18" height="18" rx="2.5" transform="rotate(45 14 14)" stroke="#66c0c3" stroke-width="2.2"/></svg>'],
    ['title' => 'Забота 24/7',    'text' => 'Поддержка на всём пути',
     'icon'  => '<svg width="28" height="26" viewBox="0 0 28 26" fill="none" aria-hidden="true"><path d="M14 23.5 4.3 14.2C1.2 11.2 1.6 6.6 4.9 4.5c2.7-1.7 6-.9 7.9 1.5L14 7.4l1.2-1.4c1.9-2.4 5.2-3.2 7.9-1.5 3.3 2.1 3.7 6.7.6 9.7L14 23.5Z" stroke="#66c0c3" stroke-width="2" stroke-linejoin="round"/></svg>'],
    ['title' => 'Яркие эмоции',   'text' => 'Впечатления надолго',
     'icon'  => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true"><path d="M13 1c.9 6.2 5.8 11.1 12 12-6.2.9-11.1 5.8-12 12-.9-6.2-5.8-11.1-12-12C7.2 12.1 12.1 7.2 13 1Z" fill="#66c0c3"/></svg>'],
];

$popular = [
    'title' => 'Мальдивы', 'meta' => '7 ночей · от 189 000 ₽',
    'img' => 'img/maldives-card.jpg', 'alt' => 'Вилла на воде, Мальдивы',
];

$regions = ['all' => 'Все', 'asia' => 'Азия', 'europe' => 'Европа', 'oceania' => 'Океания'];

$destinations = [
    ['region' => 'oceania', 'big' => true,  'img' => 'img/dest-maldives.jpg', 'alt' => 'Бунгало на воде и бирюзовая лагуна, Мальдивы',
     'title' => 'Мальдивы · бирюзовая лагуна', 'meta' => 'Мальдивы · от 189 000 ₽'],
    ['region' => 'europe',  'big' => false, 'img' => 'img/dest-portugal.jpg', 'alt' => 'Побережье Алгарве, Португалия',
     'title' => 'Португалия · океан и скалы', 'meta' => 'Побережье Алгарве · от 95 000 ₽'],
    ['region' => 'asia',    'big' => false, 'img' => 'img/dest-srilanka.jpg', 'alt' => 'Скалы и пальмы на пляже, Шри-Ланка',
     'title' => 'Шри-Ланка · островной ритм', 'meta' => 'Пальмы, чайные холмы · от 82 000 ₽'],
];

$stories = [
    ['img' => 'img/story-cruise.jpg',    'alt' => 'Дайвинг с морской черепахой', 'title' => 'Морские круизы', 'meta' => 'Путешествия по побережьям'],
    ['img' => 'img/story-spa.jpg',       'alt' => 'Ужин на пляже на закате',     'title' => 'SPA и релакс',   'meta' => 'Время восстановить силы'],
    ['img' => 'img/story-adventure.jpg', 'alt' => 'Йога на пляже на закате',     'title' => 'Приключения',    'meta' => 'Откройте новые маршруты'],
    ['img' => 'img/story-food.jpg',      'alt' => 'Внедорожник на побережье',    'title' => 'Гастрономия',    'meta' => 'Вкусы, которые запомнятся'],
];

/** Безопасный вывод в HTML */
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
