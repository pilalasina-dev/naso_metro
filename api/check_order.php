<?php
header('Content-Type: application/json; charset=utf8');
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID tidak diberikan']);
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    echo json_encode(['success' => false, 'error' => 'Pesanan tidak ditemukan']);
    exit;
}

$cart = json_decode($order['cart'], true);
echo json_encode([
    'success' => true,
    'id' => $order['id'],
    'name' => $order['name'],
    'phone' => $order['phone'],
    'table' => $order['table'],
    'note' => $order['note'],
    'cart' => $cart,
    'total' => (int)$order['total'],
    'time' => $order['time'],
    'status' => $order['status']
]);
?>