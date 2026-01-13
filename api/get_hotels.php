<?php
// api/get_hotels.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

// Join kamar <-> tipe_kamar untuk menampilkan harga numeric
$sql = "SELECT k.kd_kamar, COALESCE(k.tipe, tk.nama_tipe) AS nama, 
            COALESCE(tk.harga, NULL) AS harga, k.biaya
        FROM kamar k
        LEFT JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
        LIMIT 100";

$res = $conn->query($sql);
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
$conn->close();
?>
