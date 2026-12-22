<?php
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
// aman dari karakter HTML
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
function singkatDeskripsi($teks, $panjang = 80) {
    if (mb_strlen($teks) <= $panjang) return $teks;
    return rtrim(mb_substr($teks, 0, $panjang)) . '...';
}
function cariProduk($daftar, $id) {
    foreach ($daftar as $p) {
        if ($p['id'] === $id) return $p;
    }
    return null;
}
// 0 = habis, 1 sampai 4 = menipis, 5 ke atas = aktif
function tentukanStatusStok($stok) {
    if ($stok <= 0) return 'habis';
    if ($stok < 5) return 'menipis';
    return 'aktif';
}