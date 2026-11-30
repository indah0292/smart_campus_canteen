<?php
require 'koneksi.php';

$action = $_GET['action'] ?? '';

// 1. Ambil Semua Kantin
if ($action === 'tenants') {
    $stmt = $pdo->query("SELECT * FROM tenants");
    echo json_encode($stmt->fetchAll());
}

// 2. Ambil Menu Berdasarkan Tenant ID
elseif ($action === 'menus') {
    $tenantId = $_GET['tenant_id'] ?? 1;
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE tenant_id = ? AND tersedia = 1");
    $stmt->execute([$tenantId]);
    echo json_encode($stmt->fetchAll());
}

// 3. Proses Checkout Pesanan Baru
elseif ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $userId = $_SESSION['user']['id'] ?? 1; // Default ID 1 (Indah) jika belum login
    $tenantId = $data['tenant_id'];
    $metode = $data['metode_bayar'];
    $items = $data['items']; // [{menu_id, qty, price}]

    // Hitung nomor antrean hari ini
    $countStmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()");
    $nextNum = $countStmt->fetch()['total'] + 1;
    $antrean = str_pad($nextNum, 2, '0', STR_PAD_LEFT);
    $kodeOrder = 'ORD-' . date('Y') . '-' . $antrean;

    $totalHarga = 0;
    foreach ($items as $item) {
        $totalHarga += $item['price'] * $item['qty'];
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (kode_pesanan, nomor_antrean, user_id, tenant_id, total_harga, metode_bayar, status) VALUES (?, ?, ?, ?, ?, ?, 'baru')");
        $stmt->execute([$kodeOrder, $antrean, $userId, $tenantId, $totalHarga, $metode]);
        $orderId = $pdo->lastInsertId();

        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_id, qty, subtotal) VALUES (?, ?, ?, ?)");
        foreach ($items as $item) {
            $itemStmt->execute([$orderId, $item['menu_id'], $item['qty'], $item['price'] * $item['qty']]);
        }

        $pdo->commit();
        echo json_encode([
            'status' => 'success',
            'order_id' => $orderId,
            'kode_pesanan' => $kodeOrder,
            'nomor_antrean' => $antrean,
            'total_harga' => $totalHarga
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// 4. Riwayat & Pesanan Aktif Mahasiswa
elseif ($action === 'my_orders') {
    $userId = $_SESSION['user']['id'] ?? 1;
    $stmt = $pdo->prepare("
        SELECT o.*, t.nama_kantin 
        FROM orders o 
        JOIN tenants t ON o.tenant_id = t.id 
        WHERE o.user_id = ? 
        ORDER BY o.id DESC
    ");
    $stmt->execute([$userId]);
    echo json_encode($stmt->fetchAll());
}
?>