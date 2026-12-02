<?php
require __DIR__.'/includes/bootstrap.php';
try{$rows=db()->query('SELECT id,name,country,price,duration,description FROM tours WHERE active=1 ORDER BY id')->fetchAll();}catch(Throwable $e){$rows=[];}
$xml=new DOMDocument('1.0','UTF-8');$root=$xml->createElement('tours');$xml->appendChild($root);
foreach($rows as $row){$tour=$xml->createElement('tour');foreach(['id','name','country','price','duration','description'] as $field){$node=$xml->createElement($field);$node->appendChild($xml->createTextNode((string)$row[$field]));$tour->appendChild($node);}$root->appendChild($tour);}
$xsl=new DOMDocument();if(!$xsl->load(__DIR__.'/api/tours.xsl')){http_response_code(500);exit('Не удалось загрузить XSLT.');}
$proc=new XSLTProcessor();$proc->importStylesheet($xsl);echo $proc->transformToXML($xml);
