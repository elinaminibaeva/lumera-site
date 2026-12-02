<?php /** @var array $site, $nav */ ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap&subset=cyrillic" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css?v=20261127-1">
  <link rel="stylesheet" href="css/extra.css?v=20261127-1">
</head>
<body>

<header class="header" id="top">
  <div class="header__inner">
    <a href="index.php#top" class="logo" aria-label="<?= e($site['name']) ?> — на главную">
      <svg class="logo__icon" width="38" height="28" viewBox="0 0 38 28" fill="none" aria-hidden="true">
        <path d="M2 11c4-7 8-7 12 0s8 7 12 0 6-5 10-2" stroke="#164b57" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M2 21c4-7 8-7 12 0s8 7 12 0 6-5 10-2" stroke="#5bb7bb" stroke-width="3.2" stroke-linecap="round"/>
      </svg>
      <span class="logo__text">
        <span class="logo__name"><?= e($site['name']) ?></span>
        <span class="logo__tag"><?= e($site['tag']) ?></span>
      </span>
    </a>

    <nav class="nav" id="nav" aria-label="Основное меню">
      <?php $isHomePage = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php'; ?>
      <?php foreach ($nav as $i => $item): ?>
        <?php $navHref = str_starts_with($item['href'], '#') && !$isHomePage ? 'index.php' . $item['href'] : $item['href']; ?>
        <a href="<?= e($navHref) ?>" class="nav__link<?= ($isHomePage && $i === 0) ? ' is-active' : '' ?>"><?= e($item['title']) ?></a>
      <?php endforeach; ?>
      <a href="tours.php" class="btn btn--dark nav__cta">Подобрать путешествие</a>
      <?php if (logged()): ?><a class="nav__link" href="account.php">Кабинет</a><?php if(admin()): ?><a class="nav__link" href="admin.php">Админ</a><?php endif; ?><form class="nav-logout" method="post" action="logout.php"><input type="hidden" name="csrf" value="<?=csrf()?>"><button class="nav__link" type="submit">Выйти</button></form><?php else: ?><a class="nav__link" href="login.php">Войти</a><?php endif; ?>
    </nav>

    <button class="burger" id="burger" aria-label="Открыть меню" aria-expanded="false" aria-controls="nav">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
