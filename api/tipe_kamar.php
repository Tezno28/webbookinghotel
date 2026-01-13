<?php
// api/tipe_kamar.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); // Izinkan akses dari domain manapun
header("Access-Control-Allow-Methods: GET");

require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT id_tipe, nama_tipe, deskripsi, harga FROM tipe_kamar");
    $tipe_kamar = $stmt->fetchAll();
    echo json_encode($tipe_kamar);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>