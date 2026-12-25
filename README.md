# Bulan Bakery

- Nama: Tengku Firman Firnando
- NIM: 3042026025
- Kelas: 1A

## Cara instalasi
1. Salin folder `bulan-bakery` ke `C:\laragon\www`.
2. Nyalakan Apache dan MySQL di Laragon.
3. Buat database `bulan_bakery` di phpMyAdmin, lalu import `database/bulan_bakery.sql`.
4. Sesuaikan `includes/koneksi.php` jika user atau password MySQL berbeda.
5. Buka `http://localhost/bulan-bakery`.

## Akun admin
Username `admin`, password `admin123`.

## Skema database
| Tabel | Kolom |
|---|---|
| produk | id, nama, kategori, harga, deskripsi, gambar, berat, status, masa_simpan, alt, terlaris |
| admin | id, username, password (hash) |
| pesan | id, nama, email, pesan, dibuat |
