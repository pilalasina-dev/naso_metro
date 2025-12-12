<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

// Ambil data
$id = $input['id'] ?? '';
$name = $input['name'] ?? 'Pelanggan';
$phone = $input['phone'] ?? '';
$table = $input['table'] ?? '';
$note = $input['note'] ?? '';
$cart = $input['cart'] ?? [];
$total = (int)($input['total'] ?? 0);
$time = $input['time'] ?? date('Y-m-d H:i:s');
$status = $input['status'] ?? 'pending';

// Validasi ID wajib
if (!$id) {
    echo json_encode(['success' => false, 'error' => 'Order ID required']);
    exit;
}

// Coba encode cart ke JSON (pakai opsi aman)
$cartJson = json_encode($cart, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($cartJson === false) {
    // Jika gagal, simpan sebagai string kosong atau fallback
    $cartJson = '{}';
    // Opsional: log error ke file
    error_log("JSON encode cart failed for order $id");
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders (id, name, phone, `table`, note, cart, total, time, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            phone = VALUES(phone),
            `table` = VALUES(`table`),
            note = VALUES(note),
            cart = VALUES(cart),
            total = VALUES(total),
            time = VALUES(time),
            status = VALUES(status)
    ");
    
    $success = $stmt->execute([$id, $name, $phone, $table, $note, $cartJson, $total, $time, $status]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Order saved']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database insert failed']);
    }

} catch (PDOException $e) {
    error_log("save_order.php error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>