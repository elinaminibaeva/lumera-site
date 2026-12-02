<?php
require __DIR__.'/../includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
try { $rows=db()->query('SELECT id,name,country,price,duration,description FROM tours WHERE active=1 ORDER BY id')->fetchAll(); }
catch(Throwable $e) { http_response_code(503); exit('<?xml version="1.0" encoding="UTF-8"?><error>Каталог временно недоступен</error>'); }
$xml=new DOMDocument('1.0','UTF-8');$xml->formatOutput=true;$root=$xml->createElement('tours');$xml->appendChild($root);
foreach($rows as $row){$tour=$xml->createElement('tour');foreach(['id','name','country','price','duration','description'] as $field){$node=$xml->createElement($field);$node->appendChild($xml->createTextNode((string)$row[$field]));$tour->appendChild($node);}$root->appendChild($tour);}
echo $xml->saveXML();
