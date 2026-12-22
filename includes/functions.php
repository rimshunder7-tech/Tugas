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
// samakan bentuk baris database dengan yang dipakai halaman
function rapikanProduk($p) {
    foreach (['id', 'harga', 'berat'] as $k) $p[$k] = (int) ($p[$k] ?? 0);
    $p['status'] = strtolower($p['status'] ?? 'aktif');
    $p['masaSimpan'] = $p['masa_simpan'] ?? '';
    $p['alt'] = $p['alt'] ?? $p['nama'];
    return $p;
}
function gabungNama($nama) {
    if (count($nama) < 2) return implode('', $nama);
    $akhir = array_pop($nama);
    return implode(', ', $nama) . (count($nama) > 1 ? ',' : '') . ' dan ' . $akhir;
}
