<?php
require_once __DIR__.'/../config/config.php'; require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_admin();
header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="youth-for-youth-members-'.date('Y-m-d').'.csv"');
$out=fopen('php://output','w'); fputcsv($out,['Full name','Email','Phone','County','Constituency','Gender','Interest','Message','Registered']);
foreach($pdo->query('SELECT full_name,email,phone,county,constituency,gender,interest,message,created_at FROM members ORDER BY created_at DESC') as $row) { foreach($row as &$v) { $v=(string)$v; if (preg_match('/^[=+@\-]/',$v)) $v="'".$v; } unset($v); fputcsv($out,$row); } fclose($out); exit;
