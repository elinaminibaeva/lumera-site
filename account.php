<?php
require __DIR__ . '/includes/bootstrap.php';
need_login();

$pageTitle = 'LUMERA — Личный кабинет';
$pageDescription = 'Личный кабинет LUMERA: бронирования, избранное и данные профиля.';
$bookings = [];
$favoritesCount = 0;
try {
    $st = db()->prepare('SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC');
    $st->execute([$_SESSION['user']['id']]);
    $bookings = $st->fetchAll();
    $fav = db()->prepare('SELECT COUNT(*) FROM favorites WHERE user_id = ?');
    $fav->execute([$_SESSION['user']['id']]);
    $favoritesCount = (int)$fav->fetchColumn();
} catch (Throwable $e) {
    $accountError = 'Не удалось загрузить данные. Проверьте подключение к базе данных.';
}
require __DIR__ . '/includes/header.php';
?>
<main class="account-page">
  <div class="account-shell">
    <?php show_flash(); ?>
    <header class="account-heading">
      <div>
        <p class="account-heading__eyebrow">LUMERA · личное пространство</p>
        <h1>Ваши путешествия</h1>
      </div>
      <p class="account-heading__note">Здесь собраны ваши бронирования, сохранённые направления и всё для следующей поездки.</p>
      <a class="account-primary" href="tours.php">Открыть каталог <span aria-hidden="true">→</span></a>
    </header>
    <?php if (!empty($accountError)): ?><p class="notice error"><?= e($accountError) ?></p><?php endif; ?>
    <section class="account-stats" aria-label="Сводка аккаунта">
      <article class="account-stat"><span class="account-stat__icon">✦</span><span class="account-stat__label">Бронирования</span><strong><?= count($bookings) ?></strong><span class="account-stat__hint">Ваши заявки на путешествия</span></article>
      <article class="account-stat"><span class="account-stat__icon">♡</span><span class="account-stat__label">Избранное</span><strong><?= $favoritesCount ?></strong><span class="account-stat__hint">Направления, которые понравились</span></article>
      <article class="account-stat"><span class="account-stat__icon">◎</span><span class="account-stat__label">Ваш аккаунт</span><strong>Активен</strong><span class="account-stat__hint"><?= e((string)($_SESSION['user']['email'] ?? '')) ?></span></article>
    </section>
    <section class="account-content-grid">
      <div class="account-section" id="my-bookings">
        <div class="account-section__heading"><div><h2>Мои бронирования</h2></div><a href="tours.php">Выбрать поездку <span aria-hidden="true">→</span></a></div>
        <?php if (!$bookings): ?>
          <div class="account-empty"><span class="account-empty__symbol">✧</span><h3>Здесь появится ваша первая поездка</h3><p>Пока бронирований нет. Посмотрите направления и выберите путешествие, которое захочется сохранить в памяти.</p><a class="account-primary" href="tours.php">Посмотреть направления</a></div>
        <?php else: ?>
          <div class="booking-list">
            <?php foreach ($bookings as $b): ?>
              <article class="booking-row"><div class="booking-row__mark">✦</div><div class="booking-row__main"><h3><?= e((string)$b['tour_name']) ?></h3><p><?= e((string)$b['travel_date']) ?> · <?= (int)$b['guests'] ?> <?= ((int)$b['guests'] === 1 ? 'гость' : 'гостей') ?></p></div><span class="booking-status"><?= e((string)$b['status']) ?></span></article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <aside class="account-side">
        <div class="account-side-card"><p class="account-kicker">Навигация</p><h2>Быстрый доступ</h2><a href="favorites.php"><span>♡</span> Избранные направления <b>→</b></a><a href="tours.php"><span>⌕</span> Каталог путешествий <b>→</b></a><a href="contacts.php"><span>✉</span> Контакты и помощь <b>→</b></a></div>
        <div class="account-help"><span>Мы рядом</span><p>Если возник вопрос по заявке или выбору маршрута, команда LUMERA поможет.</p><a href="contacts.php">Связаться с нами →</a></div>
      </aside>
    </section>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
