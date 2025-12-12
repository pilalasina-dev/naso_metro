<?php
header('Content-Type: text/html; charset=utf-8');

// Koneksi ke database — sesuaikan dengan koneksi Anda
$host = 'localhost';
$db   = 'naso';          // ganti sesuai nama DB Anda
$user = 'root';             // ganti sesuai user DB
$pass = '';                 // ganti sesuai password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("<h3>❌ Gagal koneksi ke database: " . htmlspecialchars($e->getMessage()) . "</h3>");
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('<h3>⚠️ Error: Order ID tidak diberikan.</h3>');
}

$order_id = trim($_GET['id']);

// Ambil data order dari database
$stmt = $pdo->prepare("SELECT id, name, `table`, `cart`, `total`, `time`, `status` FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("<h3>❌ Order ID <code>" . htmlspecialchars($order_id) . "</code> tidak ditemukan.</h3>");
}

// Decode `cart` (asumsi: disimpan sebagai JSON)
$cart = json_decode($order['cart'], true) ?: [];

// 🔁 Hitung ulang total dari cart — ini yang membuat QR akurat!
$recalculated_total = 0;
if (is_array($cart)) {
    foreach ($cart as $item => $data) {
        $qty = isset($data['qty']) ? (int)$data['qty'] : 0;
        $price = isset($data['price']) ? (int)$data['price'] : 0;
        $recalculated_total += $qty * $price;
    }
}

// Jika tidak ada cart (fallback), gunakan total asli
if ($recalculated_total === 0) {
    $recalculated_total = (int)$order['total'];
}

// --- Generate QR Payload (konsisten dengan frontend) ---
$payload = 
    "Bayar: Rp" . number_format($recalculated_total, 0, ',', '.') . "%0A" .
    "Order ID: " . urlencode($order['id']) . "%0A" .
    "Nama: " . urlencode($order['name'] ?: 'Pelanggan') . "%0A" .
    "Meja: " . urlencode($order['table'] ?: '-') . "%0A" .
    "%0A" .
    "Ke:%0A- BCA: 1234567890%0A- DANA: 081234567890%0A%0A" .
    "*Sebut Order ID saat bayar!*";

$qr_url = "https://chart.googleapis.com/chart?cht=qr&chs=280x280&chl=" . urlencode($payload);

// Escape untuk tampilan HTML
$id = htmlspecialchars($order['id']);
$name = htmlspecialchars($order['name'] ?: 'Pelanggan');
$table = htmlspecialchars($order['table'] ?: '-');
$status = htmlspecialchars(ucfirst($order['status']));
$time = htmlspecialchars($order['time']);
$formatted_total = number_format($recalculated_total, 0, ',', '.');

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Bayar — <?php echo $id; ?></title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 24px;
    text-align: center;
    background: #f9f9f9;
    color: #222;
    max-width: 400px;
    margin: 0 auto;
}
h3 {
    margin: 0 0 12px;
    color: #0b56ff;
}
.info {
    background: #fff;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    text-align: left;
}
.info div {
    margin: 6px 0;
    font-size: 15px;
}
.info strong {
    display: inline-block;
    width: 90px;
}
.total {
    font-size: 20px;
    font-weight: bold;
    color: #d32f2f;
    margin: 12px 0;
}
.qr {
    background: #fff;
    padding: 16px;
    border-radius: 12px;
    display: inline-block;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}
img {
    width: 240px;
    height: 240px;
    image-rendering: pixelated;
}
.btn {
    background: #0b56ff;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 16px;
    font-size: 16px;
}
.btn:hover {
    background: #0a4bd9;
}
.note {
    margin-top: 16px;
    font-size: 13px;
    color: #666;
}
</style>
</head>
<body>
<h3>📱 QR Pembayaran</h3>

<div class="info">
    <div><strong>ID:</strong> <?php echo $id; ?></div>
    <div><strong>Nama:</strong> <?php echo $name; ?></div>
    <div><strong>Meja:</strong> <?php echo $table; ?></div>
    <div><strong>Waktu:</strong> <?php echo $time; ?></div>
    <div><strong>Status:</strong> <?php echo $status; ?></div>
</div>

<div class="total">Total Bayar: Rp<?php echo $formatted_total; ?></div>

<div class="qr">
    <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="QR Code Pembayaran">
</div>

<button class="btn" onclick="window.print()">🖨️ Print</button>

<div class="note">
</div>

</body>
</html>