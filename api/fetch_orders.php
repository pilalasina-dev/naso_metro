<?php
header('Content-Type: application/json; charset=utf8');
require_once 'config.php';

// Ambil semua pesanan, urutkan dari yang TERBARU (DESC)
$stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC"); // atau ORDER BY time DESC
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($orders as &$o) {
    $o['cart'] = json_decode($o['cart'], true);
}
echo json_encode($orders);
?>