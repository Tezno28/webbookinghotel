<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Email dan password diperlukan'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id_pelanggan, nama, password 
     FROM pelanggan 
     WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id_pel, $nama, $hash);

if ($stmt->fetch()) {
    if (password_verify($password, $hash)) {

        $_SESSION['user_id']   = $id_pel;
        $_SESSION['user_name'] = $nama;

        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Password salah'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Email tidak ditemukan'
    ]);
}

$stmt->close();
$conn->close();
