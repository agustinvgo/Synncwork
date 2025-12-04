<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/db_connect.php';

try {
  $res = $conn->query("SELECT NOW() AS servidor_hora, DATABASE() AS base_datos, USER() AS usuario_mysql");
  $data = $res->fetch_assoc();
  echo json_encode(["success"=>true,"message"=>"Conexión OK","data"=>$data], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  echo json_encode(["success"=>false,"message"=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
}
