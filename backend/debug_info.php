<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/db_connect.php';

$info = [
  'file'        => __FILE__,
  'cwd'         => getcwd(),
  'script'      => $_SERVER['SCRIPT_FILENAME'] ?? '',
];

try {
  $r = $conn->query("SELECT DATABASE() AS db, @@hostname AS host, NOW() AS now");
  $row = $r->fetch_assoc();
  $info['db']   = $row['db'] ?? null;
  $info['host'] = $row['host'] ?? null;
  $info['now']  = $row['now'] ?? null;
} catch (Throwable $e) {
  $info['db_error'] = $e->getMessage();
}

try {
  $r = $conn->query("SHOW COLUMNS FROM usuarios");
  $cols = [];
  while ($c = $r->fetch_assoc()) $cols[] = $c['Field'];
  $info['usuarios_columns'] = $cols;
} catch (Throwable $e) {
  $info['usuarios_columns_error'] = $e->getMessage();
}

echo json_encode($info, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
