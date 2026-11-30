<?php
require 'koneksi.php';

$action = $_GET['action'] ?? '';

// 1. Ambil Pesanan Masuk Kantin (atau Semua Pesanan untuk Admin)
if ($action === 'orders') {
    $tenantId = $_GET['tenant_id'] ?? null;
    $sql = "SELECT o.*, u.nama as nama_mahasiswa, t.nama_kantin 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            JOIN tenants t ON o.tenant_id = t.id";
    if ($tenantId) {
        $stmt = $pdo->prepare($sql . " WHERE o.tenant_id = ? ORDER BY o.id DESC");
        $stmt->execute([$tenantId]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY o.id DESC");
    }
    $orders = $stmt->fetchAll();

    // Sertakan rincian item tiap pesanan
    $itemStmt = $pdo->prepare("SELECT oi.*, m.nama_menu FROM order_items oi JOIN menus m ON oi.menu_id = m.id WHERE oi.order_id = ?");
    foreach ($orders as &$ord) {
        $itemStmt->execute([$ord['id']]);
        $ord['items'] = $itemStmt->fetchAll();
    }
    echo json_encode($orders);
}

// 2. Update Status Pesanan (Kantin)
elseif ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$data['status'], $data['order_id']]);
    echo json_encode(['status' => 'success']);
}

// 3. Tambah Menu Baru (Kantin)
elseif ($action === 'add_menu' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO menus (tenant_id, nama_menu, harga, kategori, emoji) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['tenant_id'] ?? 1,
        $data['nama_menu'],
        $data['harga'],
        $data['kategori'] ?? 'Makanan Berat',
        '🍽️'
    ]);
    echo json_encode(['status' => 'success', 'id' => $pdo->lastInsertId()]);
}

// 4. Hapus Menu (Kantin)
elseif ($action === 'delete_menu' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("DELETE FROM menus WHERE id = ?");
    $stmt->execute([$data['id']]);
    echo json_encode(['status' => 'success']);
}

// 5. Statistik Dashboard Admin
elseif ($action === 'admin_stats') {
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_harga), 0) FROM orders")->fetchColumn();
    $totalTenants = $pdo->query("SELECT COUNT(*) FROM tenants")->fetchColumn();
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $users = $pdo->query("SELECT id, nama, email, role FROM users")->fetchAll();

    echo json_encode([
        'total_orders' => $totalOrders,
        'total_revenue' => $totalRevenue,
        'total_tenants' => $totalTenants,
        'total_users' => $totalUsers,
        'users' => $users
    ]);
}
?>