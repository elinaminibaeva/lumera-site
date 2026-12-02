<?php
require __DIR__.'/includes/bootstrap.php';
need_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Используйте форму добавления в избранное.'); }
check_csrf();
$id=(int)($_POST['id']??0);
$st=db()->prepare('SELECT id FROM tours WHERE id=? AND active=1'); $st->execute([$id]);
if (!$st->fetchColumn()) { flash('Такого тура нет в каталоге.'); header('Location: tours.php'); exit; }
$st=db()->prepare('INSERT IGNORE INTO favorites(user_id,tour_id) VALUES(?,?)');
$st->execute([$_SESSION['user']['id'],$id]);
flash('Тур добавлен в избранное.');
header('Location: favorites.php'); exit;
