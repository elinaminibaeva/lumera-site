<?php require __DIR__.'/includes/bootstrap.php';
$tourId=(int)($_GET['tour']??$_POST['tour_id']??0); $tour=null;
try{$st=db()->prepare('SELECT id,name FROM tours WHERE id=? AND active=1');$st->execute([$tourId]);$tour=$st->fetch();}catch(Throwable $e){}
if(!$tour){http_response_code(404);$tourName='Направление не найдено';}else{$tourName=$tour['name'];}
if($_SERVER['REQUEST_METHOD']==='POST' && $tour){
 try{check_csrf();$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$date=(string)($_POST['travel_date']??'');$guests=(int)($_POST['guests']??2);$comment=trim((string)($_POST['comment']??''));
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$guests<1||$guests>12||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||$date<date('Y-m-d')) throw new RuntimeException('Проверьте имя, email, дату и количество путешественников.');
 $st=db()->prepare("INSERT INTO bookings(user_id,tour_id,tour_name,customer_name,email,travel_date,guests,comment,status) VALUES(?,?,?,?,?,?,?,?,'Новая')");
 $st->execute([logged()?$_SESSION['user']['id']:null,$tourId,$tourName,$name,$email,$date,$guests,$comment]);flash('Заявка принята! Это демонстрационное бронирование, оплата не производится.');header('Location: '.(logged()?'account.php':'tours.php'));exit;
 }catch(Throwable $e){$formError=$e->getMessage();}
}
$pageTitle='LUMERA — Бронирование';$pageDescription='Оставьте заявку на путешествие LUMERA.';require __DIR__.'/includes/header.php'; ?>
<main class="site-main"><?php show_flash(); ?><h1 class="page-title">Заявка на путешествие</h1><p class="lead">Это демонстрационное бронирование: реальные платежи не принимаются.</p>
<?php if(!$tour):?><p class="empty">Тур не найден. <a href="tours.php">Вернуться в каталог</a>.</p><?php else:?>
<?php if(!empty($formError)):?><div class="notice error"><?=e($formError)?></div><?php endif;?>
<form class="form-card" method="post"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="tour_id" value="<?=(int)$tour['id']?>"><label>Выбранный тур</label><input value="<?=e($tourName)?>" disabled><label>Имя</label><input name="name" required maxlength="120" value="<?=logged()?e($_SESSION['user']['name']):e($_POST['name']??'')?>"><label>Email</label><input type="email" name="email" required maxlength="190" value="<?=logged()?e($_SESSION['user']['email']):e($_POST['email']??'')?>"><label>Дата поездки</label><input type="date" name="travel_date" min="<?=date('Y-m-d')?>" required value="<?=e($_POST['travel_date']??'')?>"><label>Количество путешественников</label><input type="number" name="guests" min="1" max="12" value="<?=e((string)($_POST['guests']??'2'))?>" required><label>Комментарий</label><textarea name="comment" maxlength="2000"><?=e($_POST['comment']??'')?></textarea><button class="submit-btn" type="submit">Отправить заявку</button></form><?php endif;?></main><?php require __DIR__.'/includes/footer.php'; ?>
