<?php
require 'koneksi.php';

$action = $_GET['action'] ?? '';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        echo json_encode(['status' => 'success', 'user' => $_SESSION['user']]);
    } else {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Email atau kata sandi salah!']);
    }
} elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['status' => 'success']);
} elseif ($action === 'me') {
    echo json_encode(['user' => $_SESSION['user'] ?? null]);
}
?>