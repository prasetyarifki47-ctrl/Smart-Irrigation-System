<?php
header("Content-Type: application/json");
require "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['suhu'], $data['kelembapan_udara'], $data['soil_moisture'])) {
    $suhu   = floatval($data['suhu']);
    $hum    = floatval($data['kelembapan_udara']);
    $soil   = floatval($data['soil_moisture']);
    $pompa  = ($data['status_pompa'] ?? 'OFF') === 'ON' ? 'ON' : 'OFF';
    $lampu  = in_array($data['status_traffic'] ?? '', ['MERAH', 'KUNING', 'HIJAU']) 
              ? $data['status_traffic'] : 'HIJAU';

    $stmt = $conn->prepare("INSERT INTO log_irigasi (suhu, kelembapan_udara, soil_moisture, status_pompa, status_traffic) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("dddss", $suhu, $hum, $soil, $pompa, $lampu);

    if ($stmt->execute()) {
        echo json_encode(["status" => "sukses"]);
    } else {
        echo json_encode(["status" => "gagal", "error" => $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "invalid_payload"]);
}
?>