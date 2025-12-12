<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? '';

$stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
$success = $stmt->execute([$id]);

echo json_encode(['success' => $success]);
?>