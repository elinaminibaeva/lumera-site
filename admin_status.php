<?php require __DIR__.'/includes/bootstrap.php'; $pageTitle='LUMERA — Статус заявки'; $pageDescription='Путешествия LUMERA — продуманные маршруты и забота о деталях.'; require __DIR__.'/includes/header.php'; ?>
<main class="site-main">
<?php show_flash(); ?>
<?php need_admin();if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$allowed=['Новая','В работе','Подтверждена','Отменена'];$status=$_POST['status']??'Новая';if(in_array($status,$allowed,true)){db()->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$status,(int)$_POST['id']]);flash('Статус заявки обновлён.');}}header('Location: admin.php');exit;?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>