<?php
// generate_qr.php
// QR Code generator sederhana untuk mobile — tanpa mengganggu sistem utama

// Ambil teks dari query string
$text = $_GET['text'] ?? '';

// Validasi: minimal ada teks
if (empty($text)) {
    http_response_code(400);
    exit('Parameter "text" diperlukan.');
}

// Batasi panjang (opsional, untuk keamanan)
if (strlen($text) > 500) {
    http_response_code(400);
    exit('Teks terlalu panjang (maks 500 karakter).');
}

// Bersihkan karakter berbahaya (basic sanitasi)
$text = htmlspecialchars(strip_tags($text), ENT_QUOTES, 'UTF-8');

// Set header sebagai gambar PNG
header('Content-Type: image/png');
header('Cache-Control: max-age=86400'); // cache 1 hari

// Gunakan Google Chart API (gratis, stabil, mobile-friendly)
$url = 'https://chart.googleapis.com/chart?cht=qr&chs=300x300&chl=' . urlencode($text);
readfile($url);
exit;