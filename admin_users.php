<?php require __DIR__.'/includes/bootstrap.php'; $pageTitle='LUMERA — Пользователи'; $pageDescription='Путешествия LUMERA — продуманные маршруты и забота о деталях.'; require __DIR__.'/includes/header.php'; ?>
<main class="site-main">
<?php show_flash(); ?>
<?php need_admin();$users=db()->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();?><h1 class="page-title">Пользователи</h1><div class="panel table-wrap"><table><tr><th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Создан</th></tr><?php foreach($users as $u):?><tr><td><?=$u['id']?></td><td><?=e($u['name'])?></td><td><?=e($u['email'])?></td><td><?=e($u['role'])?></td><td><?=e($u['created_at'])?></td></tr><?php endforeach;?></table></div>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>