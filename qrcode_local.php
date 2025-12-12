<?php
// qrcode-local.php
include 'phpqrcode.php';

$text = $_GET['text'] ?? 'NO TEXT';
if (strlen($text) > 500) die('Too long');

// Generate QR langsung ke output gambar
QRcode::png($text, false, QR_ECLEVEL_L, 8, 2);