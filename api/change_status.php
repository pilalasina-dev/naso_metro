<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? '';
$newStatus = $input['status'] ?? '';

if (!$id || !$newStatus) {
    echo json_encode(['success' => false, 'error' => 'ID atau status tidak valid']);
    exit;
}

$stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
$success = $stmt->execute([$newStatus, $id]);

echo json_encode(['success' => $success]);
?>