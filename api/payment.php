<?php
// api/payment.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Harus login']);
    exit;
}

$kd_pembayaran = 'pb' . rand(1000,99999);
$kd_kamar = $_POST['kd_kamar'] ?? '';
$id_pelanggan = $_SESSION['user_id'];
$id_pegawai = null; // jika ada pegawai yg handle, bisa diisi
$harga_kamar = $_POST['harga'] ?? '';
$jumlah = $_POST['amount'] ?? '';

$stmt = $conn->prepare("INSERT INTO pembayaran (kd_pembayaran, kd_kamar, id_pelanggan, id_pegawai, harga_kamar, jumlah_pembayaran) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssisss", $kd_pembayaran, $kd_kamar, $id_pelanggan, $id_pegawai, $harga_kamar, $jumlah);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success','message'=>'Pembayaran dicatat','kd_pembayaran'=>$kd_pembayaran]);
} else {
    echo json_encode(['status'=>'error','message'=>'Gagal simpan pembayaran: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
?>
