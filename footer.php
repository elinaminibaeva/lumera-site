<?php /** @var array $site, $nav */ ?>
<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      <p class="footer__logo"><?= e($site['name']) ?></p>
      <p class="footer__slogan">Путешествия особенного уровня.</p>
    </div>
    <div>
      <p class="footer__label">Навигация</p>
      <p class="footer__links">
        <?php
        $links = array_filter($nav, fn($n) => $n['title'] !== 'О нас');
        $isHomePage = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php';
        $last = array_key_last($links);
        foreach ($links as $k => $item): ?>
          <a href="<?= e(str_starts_with($item['href'], '#') && !$isHomePage ? 'index.php' . $item['href'] : $item['href']) ?>"><?= e($item['title']) ?></a><?php if ($k !== $last): ?><span aria-hidden="true">·</span><?php endif; ?>
        <?php endforeach; ?>
      </p>
    </div>
    <div>
      <p class="footer__label">Свяжитесь с нами</p>
      <p class="footer__links"><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
    </div>
  </div>
  <p class="container footer__copy">© <?= (int)$site['year'] ?> <?= e($site['name']) ?>.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="js/main.js?v=20261127-1"></script>
</body>
</html>
