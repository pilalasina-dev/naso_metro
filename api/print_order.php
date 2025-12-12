<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('<h3>Error: Order ID tidak diberikan.</h3>');
}

$order_id = htmlspecialchars($_GET['id'], ENT_QUOTES, 'UTF-8');

// Koneksi ke database (jika pakai MySQL)
$pdo = new PDO("mysql:host=localhost;dbname=naso", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('<h3>Error: Pesanan tidak ditemukan.</h3>');
}

// Format waktu
$time = date('d/m/Y H:i:s', strtotime($order['time']));

// Generate QR Code URL (jika ingin tampilkan QR juga)
$payload = "Order:{$order['id']}%0ATotal:Rp{$order['total']}%0AName:{$order['name']}%0ATable:{$order['table']}%0AStatus:{$order['status']}";
$qr_url = "https://chart.googleapis.com/chart?cht=qr&chs=240x240&chl=" . urlencode($payload);

echo "<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<title>Struk Order {$order_id}</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
h2 { margin-bottom: 5px; }
hr { border: 0; border-top: 1px solid #ccc; margin: 10px 0; }
.item-list { text-align: left; margin: 10px auto; max-width: 300px; }
.qr-code { margin-top: 20px; }
.print-btn { margin-top: 20px; padding: 8px 16px; background: #0033a0; color: white; border: none; border-radius: 5px; cursor: pointer; }
</style>
</head>
<body>
<h2>Na.So Metro</h2>
<h3>STRUK PEMESANAN</h3>
<div><b>Order ID:</b> {$order_id}</div>
<div><b>Nama:</b> {$order['name']}</div>
<div><b>Meja / Takeaway:</b> {$order['table']}</div>
<div><b>Waktu:</b> {$time}</div>
<div><b>Status:</b> <b>{$order['status']}</b></div>
<hr>
<div class='item-list'>
  <strong>Item Pesanan:</strong><br>";
  
  $cart = json_decode($order['cart'], true);
  foreach ($cart as $item => $details) {
      echo "- {$item} x {$details['qty']} — Rp" . number_format($details['price'] * $details['qty'], 0, ',', '.') . "<br>";
  }

echo "
</div>
<hr>
<div><b>Total:</b> <b>Rp" . number_format($order['total'], 0, ',', '.') . "</b></div>

<div class='qr-code'>
  <img src='{$qr_url}' alt='QR Code Pembayaran' style='width:160px;height:160px;border-radius:8px;' />
</div>

<button class='print-btn' onclick='window.print()'>🖨️ Cetak Struk</button>

<script>
// Otomatis cetak setelah halaman muat
window.onload = function() {
  // Uncomment baris berikut jika ingin otomatis cetak tanpa konfirmasi
  // window.print();
};
</script>

</body>
</html>";
?>