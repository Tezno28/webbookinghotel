<?php
// api/search.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

$q = trim($_GET['destination'] ?? '');
$qLike = "%$q%";

$stmt = $conn->prepare("SELECT k.kd_kamar, COALESCE(k.tipe, tk.nama_tipe) AS nama, tk.deskripsi, tk.harga, k.biaya
                        FROM kamar k
                        LEFT JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
                        WHERE k.tipe LIKE ? OR tk.nama_tipe LIKE ?
                        LIMIT 50");
$stmt->bind_param("ss", $qLike, $qLike);
$stmt->execute();
$res = $stmt->get_result();
$rows = $res->fetch_all(MYSQLI_ASSOC);

echo json_encode($rows);
$stmt->close();
$conn->close();
?>
