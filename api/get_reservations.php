<?php
// api/get_reservations.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT r.id_reservasi, r.kd_kamar, r.tgl_checkin, r.tgl_checkout, r.status, k.tipe
                        FROM reservasi r
                        LEFT JOIN kamar k ON r.kd_kamar = k.kd_kamar
                        WHERE r.id_pelanggan = ?
                        ORDER BY r.created_at DESC");
$stmt->bind_param("s", $userId);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
$stmt->close();
$conn->close();
?>
