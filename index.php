<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

// обработка заявок и сохраняем их в CSV на сервере XAMPP.
$formStatus = '';
$formError = '';
$selectedTour = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'tour_request') {
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $tour = trim((string)($_POST['tour'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    $selectedTour = $tour;
    if ($name === '' || $phone === '') {
        $formError = 'Пожалуйста, укажите имя и телефон для связи.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Проверьте правильность адреса электронной почты.';
    } else {
        $storageDir = __DIR__ . '/storage';
        if (!is_dir($storageDir)) { mkdir($storageDir, 0755, true); }
        $file = $storageDir . '/leads.csv';
        $isNew = !file_exists($file);
        $fp = fopen($file, 'ab');
        if ($fp) {
            if (flock($fp, LOCK_EX)) {
                if ($isNew) { fputcsv($fp, ['Дата', 'Имя', 'Телефон', 'Email', 'Направление', 'Комментарий'], ';'); }
                fputcsv($fp, [date('Y-m-d H:i:s'), $name, $phone, $email, $tour, $message], ';');
                fflush($fp);
                flock($fp, LOCK_UN);
                $formStatus = 'Спасибо, ' . $name . '! Заявка сохранена. Мы свяжемся с вами.';
            } else { $formError = 'Не удалось сохранить заявку. Попробуйте ещё раз.'; }
            fclose($fp);
        } else { $formError = 'Не удалось открыть файл заявок. Проверьте права папки сайта.'; }
    }
}

$pageTitle       = 'LUMERA — путешествия особенного уровня';
$pageDescription = 'LUMERA — продуманные маршруты, исключительный сервис и места, в которые хочется возвращаться. Подберём путешествие под ваш ритм жизни.';

require __DIR__ . '/includes/header.php';
?>

<main>
  <div class="top-bg">

    <section class="hero" aria-labelledby="hero-title">
      <div class="hero__card">
        <div class="hero__content">
          <p class="hero__eyebrow">Путешествия особенного уровня</p>
          <h1 class="hero__title" id="hero-title">Откройте мир <em>по-новому</em></h1>
          <p class="hero__text">Продуманные маршруты, исключительный сервис<br> и места, в которые хочется возвращаться.</p>
          <a href="#directions" class="btn btn--white hero__btn">Выбрать путешествие →</a>
        </div>

        <div class="hero-discover" data-hero-slider aria-label="Подборка направлений">
          <div class="hero-discover__top"><span>Куда отправимся?</span><span class="hero-discover__count"><b data-slide-current>01</b> / 03</span></div>
          <div class="hero-discover__slides">
            <a class="hero-slide is-active" href="#directions" data-hero-slide aria-hidden="false">
              <img src="img/dest-maldives.jpg" alt="Бирюзовая лагуна Мальдив" class="hero-slide__img">
              <span class="hero-slide__shade"></span><span class="hero-slide__copy"><small>ОСТРОВНОЙ ПОБЕГ</small><strong>Мальдивы</strong><em>От 189 000 ₽ · 7 ночей</em></span>
            </a>
            <a class="hero-slide" href="#directions" data-hero-slide aria-hidden="true" tabindex="-1">
              <img src="img/dest-portugal.jpg" alt="Побережье Португалии" class="hero-slide__img">
              <span class="hero-slide__shade"></span><span class="hero-slide__copy"><small>ЕВРОПЕЙСКОЕ ЛЕТО</small><strong>Португалия</strong><em>От 95 000 ₽ · 7 ночей</em></span>
            </a>
            <a class="hero-slide" href="#directions" data-hero-slide aria-hidden="true" tabindex="-1">
              <img src="img/dest-srilanka.jpg" alt="Тропический берег Шри-Ланки" class="hero-slide__img">
              <span class="hero-slide__shade"></span><span class="hero-slide__copy"><small>ТРОПИКИ И ПРИКЛЮЧЕНИЯ</small><strong>Шри-Ланка</strong><em>От 82 000 ₽ · 10 ночей</em></span>
            </a>
          </div>
          <div class="hero-discover__bottom"><div class="hero-discover__dots" role="group" aria-label="Выбрать направление"><button type="button" class="is-active" data-slide-to="0" aria-label="Мальдивы" aria-pressed="true"></button><button type="button" data-slide-to="1" aria-label="Португалия" aria-pressed="false"></button><button type="button" data-slide-to="2" aria-label="Шри-Ланка" aria-pressed="false"></button></div><div class="hero-discover__arrows"><button type="button" data-slide-prev aria-label="Предыдущее направление">←</button><button type="button" data-slide-next aria-label="Следующее направление">→</button></div></div>
          <a class="hero-discover__link" href="#directions">Смотреть все направления <span>↗</span></a>
        </div>
      </div>
    </section>

    <section class="about" id="about" aria-labelledby="about-title">
      <div class="container about__grid">
        <div class="about__photos">
          <img src="img/about-turtle.jpg" alt="Морская черепаха над коралловым рифом" class="about__photo about__photo--turtle" width="300" height="270">
          <img src="img/about-hut.jpg" alt="Бунгало на берегу океана на закате" class="about__photo about__photo--hut" width="348" height="270">
          <img src="img/about-sunset.jpg" alt="Друзья встречают закат на пляже" class="about__photo about__photo--sunset" width="668" height="240">
        </div>
        <div class="about__text">
          <h2 class="about__title" id="about-title">Путешествия с заботой <em>и вниманием к деталям</em></h2>
          <p>От первой идеи до возвращения домой — мы продумываем каждую деталь. Находим особенные места, выбираем лучшие отели и создаём маршруты, которые отражают именно ваш ритм жизни.</p>
        </div>
      </div>
    </section>

  </div>

  <section class="banner" role="img" aria-label="LUMERA — водопад в тропическом лесу"></section>

  <div class="main-bg">

    <section class="why container" aria-labelledby="why-title">
      <p class="eyebrow">Почему LUMERA</p>
      <h2 class="h2" id="why-title">Комфорт в каждой детали</h2>
      <ul class="why__list">
        <?php foreach ($features as $f): ?>
          <li class="why__card">
            <?= $f['icon'] /* доверенный SVG из data.php */ ?>
            <h3><?= e($f['title']) ?></h3>
            <p><?= e($f['text']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="dest container" id="directions" aria-labelledby="dest-title">
      <div class="dest__info">
        <p class="eyebrow">Избранные направления</p>
        <h2 class="h2 dest__title" id="dest-title">Направления,<br> которые<br> стоит увидеть</h2>
        <p class="dest__text">От тропических островов до тихих европейских побережий — выберите настроение, а мы позаботимся об остальном.</p>

        <div class="chips" role="group" aria-label="Фильтр направлений">
          <?php foreach ($regions as $key => $label): ?>
            <button class="chip<?= $key === 'all' ? ' is-active' : '' ?>" type="button" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
          <?php endforeach; ?>
        </div>

        <a href="#tours" class="dest__all">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M8 2l5 5-5 5" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Смотреть все маршруты
        </a>
      </div>

      <div class="dest__grid">
        <?php foreach ($destinations as $d): ?>
          <a href="#contacts" class="dcard<?= $d['big'] ? ' dcard--big' : '' ?>" data-region="<?= e($d['region']) ?>" data-tour="<?= e($d['title']) ?>" data-meta="<?= e($d['meta']) ?>">
            <img src="<?= e($d['img']) ?>" alt="<?= e($d['alt']) ?>" loading="lazy">
            <span class="dcard__body">
              <span class="dcard__title"><?= e($d['title']) ?></span>
              <span class="dcard__meta"><?= e($d['meta']) ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="story container" id="tours" aria-labelledby="story-title">
      <p class="eyebrow eyebrow--white">Больше, чем просто отдых</p>
      <h2 class="h2" id="story-title">Создайте свою историю</h2>
      <ul class="story__list">
        <?php foreach ($stories as $s): ?>
          <li><a href="#contacts" class="scard" data-tour="<?= e($s['title']) ?>" data-meta="<?= e($s['meta']) ?>">
            <img src="<?= e($s['img']) ?>" alt="<?= e($s['alt']) ?>" loading="lazy">
            <span class="scard__body"><span class="scard__title"><?= e($s['title']) ?></span><span class="scard__meta"><?= e($s['meta']) ?></span></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="cta-wrap" aria-labelledby="cta-title">
      <div class="cta">
        <div>
          <h2 class="cta__title" id="cta-title">Ваше следующее путешествие начинается здесь</h2>
          <p class="cta__text">Расскажите о своих мечтах — мы подберём маршрут.</p>
        </div>
        <a href="#contacts" class="btn btn--white cta__btn">Получить консультацию</a>
      </div>
    </section>

  </div>

  <section class="contact" id="contacts" aria-labelledby="contact-title">
    <div class="container contact__grid">
      <div>
        <p class="eyebrow">Связаться с LUMERA</p>
        <h2 class="contact__title" id="contact-title">Давайте спланируем ваше путешествие</h2>
        <p class="contact__intro">Оставьте контакты и расскажите, куда хотите отправиться. Мы подготовим идею маршрута и обсудим детали.</p>
        <div class="contact__details">
          <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
          <span>Ответим и поможем с выбором направления</span>
        </div>
      </div>
      <div>
        <?php if ($formStatus !== ''): ?><p class="form-status" role="status"><?= e($formStatus) ?></p><?php endif; ?>
        <?php if ($formError !== ''): ?><p class="form-status form-status--error" role="alert"><?= e($formError) ?></p><?php endif; ?>
        <form class="contact-form" method="post" action="#contacts">
          <input type="hidden" name="form_type" value="tour_request">
          <label>Ваше имя<input type="text" name="name" autocomplete="name" required maxlength="100" placeholder="Как к вам обращаться?"></label>
          <label>Телефон<input type="tel" name="phone" autocomplete="tel" required maxlength="40" placeholder="+7 (___) ___-__-__"></label>
          <label>Электронная почта <span>(необязательно)</span><input type="email" name="email" autocomplete="email" maxlength="150" placeholder="name@example.com"></label>
          <label>Направление<select name="tour" id="tour-select">
            <option value="">Пока не определились</option>
            <?php foreach ($destinations as $d): ?><option value="<?= e($d['title']) ?>"<?= $selectedTour === $d['title'] ? ' selected' : '' ?>><?= e($d['title']) ?></option><?php endforeach; ?>
            <?php foreach ($stories as $story): ?><option value="<?= e($story['title']) ?>"<?= $selectedTour === $story['title'] ? ' selected' : '' ?>><?= e($story['title']) ?></option><?php endforeach; ?>
          </select></label>
          <label>Пожелания<textarea name="message" maxlength="1500" placeholder="Когда планируете поездку, сколько будет путешественников?"></textarea></label>
          <button class="btn btn--dark" type="submit">Отправить заявку</button>
        </form>
      </div>
    </div>
  </section>
</main>

<dialog class="tour-dialog" id="tour-dialog" aria-labelledby="dialog-title">
  <div class="tour-dialog__inner">
    <button class="tour-dialog__close" type="button" aria-label="Закрыть окно">×</button>
    <p class="eyebrow">LUMERA · путешествия с характером</p>
    <h3 id="dialog-title">Направление</h3>
    <p id="dialog-meta"></p>
    <a href="#contacts" class="btn btn--dark" id="dialog-choose">Обсудить путешествие</a>
  </div>
</dialog>

<?php require __DIR__ . '/includes/footer.php'; ?>
