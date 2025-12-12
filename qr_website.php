<?php
$url = 'http://localhost/nasometro2/dashboard.html'; // GANTI DENGAN URL ANDA
header('Content-Type: image/png');
readfile('https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($url));