<?php
require __DIR__.'/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$q = trim((string)($_GET['q'] ?? ''));
try {
    $sql = 'SELECT id,name,country,price,image,duration FROM tours WHERE active=1';
    $params = [];
    if ($q !== '') { $sql .= ' AND (name LIKE ? OR country LIKE ? OR region LIKE ?)'; $like='%'.$q.'%'; $params=[$like,$like,$like]; }
    $sql .= ' ORDER BY id ASC LIMIT 50';
    $st=db()->prepare($sql); $st->execute($params);
    echo json_encode($st->fetchAll(), JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) { http_response_code(503); echo json_encode(['error'=>'Поиск временно недоступен']); }
