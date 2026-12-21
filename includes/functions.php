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
