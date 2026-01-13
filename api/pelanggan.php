<?php
// api/pelanggan.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once 'db.php';

 $data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_pelanggan) && !empty($data->nama) && !empty($data->alamat) && !empty($data->umur)) {
    
    try {
        $sql = "INSERT INTO pelanggan (id_pelanggan, nama, alamat, umur) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            htmlspecialchars(strip_tags($data->id_pelanggan)),
            htmlspecialchars(strip_tags($data->nama)),
            htmlspecialchars(strip_tags($data->alamat)),
            htmlspecialchars(strip_tags($data->umur))
        ]);

        http_response_code(201);
        echo json_encode(['message' => 'Pelanggan berhasil ditambahkan.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['message' => 'Data tidak lengkap.']);
}
?>