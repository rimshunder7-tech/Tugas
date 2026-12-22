<?php
// sesi, pesan kilat, token CSRF, validasi, dan upload foto untuk halaman admin
require_once __DIR__ . '/functions.php';
session_start();

const KATEGORI = ['Roti manis', 'Pastry'];
const STATUS = ['aktif' => 'Aktif', 'menipis' => 'Stok Menipis', 'habis' => 'Habis'];

function token() {
    return $_SESSION['token'] ??= bin2hex(random_bytes(16));
}
function cekToken() {
    if (!hash_equals(token(), (string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}
// pola PRG: simpan pesan, redirect, tampilkan sekali
function selesai($pesan, $jenis = 'sukses') {
    $_SESSION['kilat'] = [$jenis, $pesan];
    header('Location: produk.php', true, 303);
    exit;
}
function ambilKilat() {
    $k = $_SESSION['kilat'] ?? null;
    unset($_SESSION['kilat']);
    return $k;
}
function validasiProduk($pdo, $id = 0) {
    $isi = [];
    foreach (['nama', 'kategori', 'harga', 'status', 'deskripsi', 'berat', 'masa_simpan'] as $k) {
        $isi[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
    }
    $error = [];
    if ($isi['nama'] === '' || mb_strlen($isi['nama']) > 100) {
        $error[] = 'Nama produk wajib diisi, maksimal 100 karakter.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama = ? AND id <> ?');
        $stmt->execute([$isi['nama'], $id]);
        if ($stmt->fetchColumn() > 0) $error[] = 'Nama produk sudah dipakai, gunakan nama lain.';
    }
    if (!in_array($isi['kategori'], KATEGORI, true)) $error[] = 'Kategori tidak dikenal.';
    if (!isset(STATUS[$isi['status']])) $error[] = 'Status tidak dikenal.';
    if (filter_var($isi['harga'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000000]]) === false) $error[] = 'Harga harus angka bulat, 0 sampai 100.000.000.';
    if (filter_var($isi['berat'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]]) === false) $error[] = 'Berat harus angka bulat dalam gram, minimal 1.';
    if ($isi['deskripsi'] === '' || mb_strlen($isi['deskripsi']) > 2000) $error[] = 'Deskripsi wajib diisi, maksimal 2000 karakter.';
    if ($isi['masa_simpan'] === '' || mb_strlen($isi['masa_simpan']) > 100) $error[] = 'Masa simpan wajib diisi, maksimal 100 karakter.';
    return [$isi, $error];
}
// hasil: path baru, null kalau tidak ada file; error ditambahkan ke $error
function unggahFoto(&$error) {
    $f = $_FILES['foto'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = $f['error'] === UPLOAD_ERR_OK ? mime_content_type($f['tmp_name']) : '';
    if (!isset($jenis[$mime]) || $f['size'] > 2 * 1024 * 1024) {
        $error[] = 'Foto harus JPG, PNG, atau WEBP, maksimal 2 MB.';
        return null;
    }
    $tujuan = 'img/upload-' . bin2hex(random_bytes(8)) . '.' . $jenis[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $tujuan)) {
        $error[] = 'Foto gagal disimpan. Periksa folder img.';
        return null;
    }
    return $tujuan;
}
// hanya foto hasil upload yang boleh dihapus, foto asli toko dibiarkan
function buangFoto($path) {
    if ($path && str_starts_with($path, 'img/upload-')) @unlink(__DIR__ . '/../' . $path);
}
