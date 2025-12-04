<?php
// backend/db_connect.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";             // XAMPP por defecto
$db   = "syncwork_db";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");