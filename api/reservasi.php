<?php

fetch("api/reservasi.php", {
    method: "POST",
    body: new URLSearchParams({ kd_kamar: kd, checkin, checkout }),
    credentials: "include"
});

// api/reservasi.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Harus login terlebih dahulu']);
    exit;
}

$userId = $_SESSION['user_id'];
$kd_kamar = $_POST['kd_kamar'] ?? '';
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';

// Validasi dasar
if (!$kd_kamar || !$checkin || !$checkout) {
    echo json_encode(['status'=>'error','message'=>'Field reservasi tidak lengkap']);
    exit;
}

// Masukkan reservasi
$stmt = $conn->prepare("INSERT INTO reservasi (id_pelanggan, kd_kamar, tgl_checkin, tgl_checkout, status) VALUES (?, ?, ?, ?, 'dibooking')");
$stmt->bind_param("ssss", $userId, $kd_kamar, $checkin, $checkout);
if ($stmt->execute()) {
    $id_res = $conn->insert_id;

    // Buat notifikasi sederhana
    $msg = "Reservasi baru (#$id_res) oleh $userId untuk kamar $kd_kamar";
    $n = $conn->prepare("INSERT INTO notifikasi_reservasi (id_reservasi, pesan, status) VALUES (?, ?, 'belum_dibaca')");
    $n->bind_param("is", $id_res, $msg);
    $n->execute();
    $n->close();

    echo json_encode(['status'=>'success','message'=>'Reservasi tersimpan','id_reservasi'=>$id_res]);
} else {
    echo json_encode(['status'=>'error','message'=>'Gagal menyimpan reservasi: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
