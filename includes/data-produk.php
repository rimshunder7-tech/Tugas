<?php
// semua produk, langsung dari database
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/koneksi.php';

return array_map('rapikanProduk', $pdo->query('SELECT * FROM produk ORDER BY id')->fetchAll());
