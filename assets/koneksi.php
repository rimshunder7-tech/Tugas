<?php
// setelan bawaan Laragon: user root, password kosong
$pdo = new PDO('mysql:host=localhost;dbname=bulan_bakery;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_CASE => PDO::CASE_LOWER, // nama kolom jadi huruf kecil semua
]);