<?php
require_once __DIR__ . '/koneksi.php';

$stmt = $pdo->query("SELECT * FROM produk");
$dataProduk = $stmt->fetchAll(PDO::FETCH_ASSOC);