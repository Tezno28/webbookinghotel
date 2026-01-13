<?php
// api/reservasi.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT");

require_once 'db.php';

 $method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Untuk admin: ambil semua reservasi dengan detail pelanggan dan kamar
    try {
        $sql = "SELECT r.id_reservasi, p.nama AS nama_pelanggan, k.tipe, r.tgl_checkin, r.tgl_checkout, r.status 
                FROM reservasi r
                JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan
                JOIN kamar k ON r.kd_kamar = k.kd_kamar
                ORDER BY r.created_at DESC";
        $stmt = $pdo->query($sql);
        $reservasi = $stmt->fetchAll();
        echo json_encode($reservasi);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
    }
}

if ($method == 'POST') {
    // Untuk tamu: buat reservasi baru
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->id_pelanggan) && !empty($data->kd_kamar) && !empty($data->tgl_checkin) && !empty($data->tgl_checkout)) {
        
        try {
            $sql = "INSERT INTO reservasi (id_pelanggan, kd_kamar, tgl_checkin, tgl_checkout) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                htmlspecialchars(strip_tags($data->id_pelanggan)),
                htmlspecialchars(strip_tags($data->kd_kamar)),
                htmlspecialchars(strip_tags($data->tgl_checkin)),
                htmlspecialchars(strip_tags($data->tgl_checkout))
            ]);

            http_response_code(201);
            echo json_encode(['message' => 'Reservasi berhasil dibuat!']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['message' => 'Data reservasi tidak lengkap.']);
    }
}

if ($method == 'PUT') {
    // Untuk admin: update status reservasi
    parse_str(file_get_contents("php://input"), $_PUT);
    $id_reservasi = $_GET['id'];
    $status = $_PUT['status'];

    if (!empty($id_reservasi) && !empty($status)) {
        try {
            $sql = "UPDATE reservasi SET status = ? WHERE id_reservasi = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status, $id_reservasi]);
            
            echo json_encode(['message' => 'Status reservasi berhasil diperbarui.']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['message' => 'ID atau status tidak boleh kosong.']);
    }
}
?>