<?php
require_once 'config.php';

// Ambil semua pesanan, urut terbaru
$stmt = $pdo->query("
    SELECT id, name, `table`, status, cart, total, time 
    FROM orders 
    ORDER BY time DESC
");
$orders = $stmt->fetchAll();

// Filename unik
$filename = 'naso_report_' . date('Y-m-d_H-i') . '.csv';

// Header download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Buka output stream
$output = fopen('php://output', 'w');

// ✅ Tambahan: UTF-8 BOM agar Excel Windows support karakter Indonesia
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// ✅ Delimiter ';', enclosure '"'
$delimiter = ';';
$enclosure = '"';

// Header kolom — sesuai urutan Excel natural
$header = [
    'No',
    'Order ID',
    'Nama Pelanggan',
    'Meja / Takeaway',
    'Status',
    'Waktu Order',
    'Total (DB)',
    'Total (Hitung Ulang)',
    'Detail Pesanan'
];
fputcsv($output, $header, $delimiter, $enclosure);

// Isi data
$no = 1;
foreach ($orders as $o) {
    // Decode cart
    $cart = json_decode($o['cart'], true);
    if (!is_array($cart)) $cart = [];

    // Hitung ulang total dari cart
    $recalculated_total = 0;
    $items = [];
    foreach ($cart as $name => $item) {
        $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
        $price = isset($item['price']) ? (int)$item['price'] : 0;
        $subtotal = $qty * $price;
        $recalculated_total += $subtotal;
        $items[] = "{$name} x{$qty}";
    }

    $items_str = implode('; ', $items);
    if (empty($items_str)) $items_str = '-';

    // Format waktu agar Excel deteksi sebagai datetime:
    // Contoh: 2025-12-11 14:30:25 → Excel akan otomatis format sebagai tanggal
    $time_excel = str_replace(' ', 'T', $o['time']); // opsional: ISO8601-friendly

    // Baris data — kolom numerik (total) tanpa 'Rp' dan tanpa titik ribuan!
    $row = [
        $no++,
        $o['id'],
        $o['name'] ?: '-',
        $o['table'] ?: 'Takeaway',
        ucfirst($o['status']),
        $o['time'], // Excel akan deteksi sebagai datetime
        (int)$o['total'], // numerik murni → Excel format sebagai angka
        $recalculated_total, // numerik murni
        $items_str
    ];

    fputcsv($output, $row, $delimiter, $enclosure);
}

fclose($output);
exit;