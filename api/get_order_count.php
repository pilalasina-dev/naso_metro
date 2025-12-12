<?php
header('Content-Type: application/json');
require_once 'config.php';

$date = $_GET['date'] ?? '';

if (!$date) {
    http_response_code(400);
    echo json_encode(['error' => 'Tanggal tidak diberikan']);
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE date_prefix = ?");
$stmt->execute([$date]);
$row = $stmt->fetch();
echo json_encode(['count' => $row['count']]);
?>