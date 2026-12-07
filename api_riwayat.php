<?php
header("Content-Type: application/json");
require "koneksi.php";

$query = "SELECT id, DATE_FORMAT(waktu, '%H:%i:%s') as jam, waktu, suhu, kelembapan_udara, soil_moisture, status_pompa, status_traffic 
          FROM log_irigasi ORDER BY id DESC LIMIT 15";
$result = mysqli_query($conn, $query);

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
}
echo json_encode(array_reverse($rows));
?>