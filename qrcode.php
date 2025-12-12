<?php
// qrcode.php — QR Code generator ringan untuk mobile

// 1. Ambil teks dari query string
$text = isset($_GET['text']) ? trim($_GET['text']) : 'NO TEXT';
if ($text === '') $text = 'NO TEXT';

// 2. Validasi panjang (opsional)
if (strlen($text) > 500) {
    http_response_code(400);
    die('Text too long');
}

// 3. Gunakan Google Chart API (fallback sederhana & kompatibel HP)
//    Tidak perlu GD, tapi butuh koneksi internet di HP saat pindai.
//    Alternatif: gunakan library lokal jika ingin offline.

header('Content-Type: image/png');
header('Cache-Control: max-age=86400'); // cache 1 hari

// Redirect ke Google Chart API (QR generator gratis & stabil)
$url = 'https://chart.googleapis.com/chart?cht=qr&chs=300x300&chl=' . urlencode($text);
readfile($url);
exit;