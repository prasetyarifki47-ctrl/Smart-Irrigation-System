<?php
error_reporting(0);
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "username_db_kamu";
$pass = "password_db_kamu";
$db   = "db_irigasi_iot";

$conn = @mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "pesan" => "Database belum terhubung"]);
    exit;
}
?>