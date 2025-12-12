<?php
header('Content-Type: application/json; charset=utf8');
require_once 'config.php';

// Ambil hanya tanggal hari ini dalam format YYYY-MM-DD
$today = date('Y-m-d');

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE DATE(time) = ?");
$stmt->execute([$today]);
$count = $stmt->fetchColumn();

echo json_encode(['count' => (int)$count]);
?>