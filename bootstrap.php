<?php
declare(strict_types=1);
ob_start();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__.'/data.php';
$DB_HOST='localhost'; $DB_NAME='lumera'; $DB_USER='root'; $DB_PASS='';
$pdo=null; $dbError='';
try { $pdo=new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",$DB_USER,$DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(Throwable $ex){ $dbError='База данных пока не подключена. Импортируйте database.sql через phpMyAdmin.'; }
function db(): PDO { global $pdo; if(!$pdo) throw new RuntimeException('Нет подключения к базе данных. Импортируйте database.sql через phpMyAdmin.'); return $pdo; }
function logged(): bool { return !empty($_SESSION['user']); }
function admin(): bool { return logged() && (($_SESSION['user']['role']??'')==='admin'); }
function need_login(): void { if(!logged()){ header('Location: login.php'); exit; } }
function need_admin(): void { if(!admin()){ http_response_code(403); exit('Доступ запрещён'); } }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',(string)($_POST['csrf']??''))) { http_response_code(400); exit('Ошибка проверки формы. Обновите страницу.'); } }
function flash(string $m): void { $_SESSION['flash']=$m; }
function show_flash(): void { if(!empty($_SESSION['flash'])){echo '<div class="notice">'.e($_SESSION['flash']).'</div>';unset($_SESSION['flash']);} }
function setting(string $key,string $default=''): string { return $default; }


// Дополняем демонстрационный каталог при наличии подключения к базе.
function ensure_lumera_demo_tours(): void {
    try {
        $items = [
            ['Мальдивы: бирюзовая лагуна','Мальдивы','Острова',8,189000,'img/tour-maldives.jpg','Виллы над прозрачной водой, белый песок и спокойный отдых на островах.'],
            ['Португалия: океан и скалы','Португалия','Европа',7,95000,'img/tour-algarve.jpg','Атлантическое побережье, золотые скалы, уютные города и морская кухня.'],
            ['Шри-Ланка: островной ритм','Шри-Ланка','Азия',10,82000,'img/tour-bali.jpg','Зелёные сады, океанские берега и неспешные дни среди тропической природы.'],
            ['Таиланд: острова Андаманского моря','Таиланд','Азия',9,112000,'img/tour-thailand.jpg','Пляжи с мягким песком, лодочные прогулки и бирюзовые бухты.'],
            ['Греция: белые домики Санторини','Греция','Европа',7,146000,'img/tour-greece.jpg','Белоснежные улочки, виды на кальдеру и вечера у Эгейского моря.'],
            ['Япония: цветение сакуры','Япония','Азия',9,178000,'img/tour-japan.jpg','Традиционные кварталы, сады, панорамы Фудзи и современный Токио.'],
            ['Италия: Амальфитанское побережье','Италия','Европа',8,159000,'img/tour-italy.jpg','Красочные прибрежные городки, прогулки над морем и итальянская кухня.'],
            ['Бали: вилла среди пальм','Индонезия','Азия',10,134000,'img/tour-bali.jpg','Тропические виллы, рисовые террасы и отдых у бассейна среди зелени.'],
            ['Швейцария: альпийские озёра','Швейцария','Европа',8,192000,'img/tour-switzerland.jpg','Горные панорамы, прозрачные озёра и уютные альпийские деревни.'],
            ['Египет: Красное море','Египет','Острова',8,108000,'img/tour-egypt.jpg','Солнечное побережье, морские прогулки и отдых в комфортном отеле.'],
            ['Португалия: побережье Алгарве','Португалия','Европа',6,89000,'img/tour-algarve.jpg','Живописные бухты, длинные пляжи и маршруты вдоль Атлантики.'],
            ['Таиланд: тропический отдых','Таиланд','Азия',11,126000,'img/tour-thailand.jpg','Неспешный отдых у моря, зелёные острова и экскурсии на лодке.'],
        ];
        $check = db()->prepare('SELECT id FROM tours WHERE name = ? LIMIT 1');
        $insert = db()->prepare('INSERT INTO tours (name,country,region,duration,price,image,description,active) VALUES (?,?,?,?,?,?,?,1)');
        foreach ($items as $item) {
            $check->execute([$item[0]]);
            if (!$check->fetchColumn()) $insert->execute($item);
        }
        $update = db()->prepare('UPDATE tours SET image=? WHERE name=?');
        $update->execute(['img/tour-maldives.jpg','Мальдивы: бирюзовая лагуна']);
        $update->execute(['img/tour-algarve.jpg','Португалия: океан и скалы']);
        $update->execute(['img/tour-bali.jpg','Шри-Ланка: островной ритм']);
    } catch (Throwable $e) { /* Сайт остаётся доступен, если БД ещё не настроена. */ }
}
if ($pdo instanceof PDO) {
    ensure_lumera_demo_tours();
    // Минимальная статистика просмотров без сохранения IP-адресов.
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS visit_stats (id BIGINT AUTO_INCREMENT PRIMARY KEY, page VARCHAR(190) NOT NULL, session_key CHAR(64) NOT NULL, visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_visit_date (visited_at), INDEX idx_visit_page (page)) ENGINE=InnoDB");
        $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && !str_starts_with($script, 'admin') && !str_starts_with($script, 'api')) {
            $visit = $pdo->prepare('INSERT INTO visit_stats(page,session_key) VALUES(?,?)');
            $visit->execute([$script ?: 'index.php', hash('sha256', session_id())]);
        }
    } catch (Throwable $e) { /* Статистика не должна мешать работе сайта. */ }
}
