<?php
require_once __DIR__ . '/includes/proteksi.php';
require_once __DIR__ . '/../includes/crud.php';
require __DIR__ . '/../includes/koneksi.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM produk WHERE id = ?');
$stmt->execute([$id ?: 0]);
$baris = $stmt->fetch();
if (!$baris) selesai('Produk tidak ditemukan.', 'gagal');
$p = rapikanProduk($baris);

$error = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    [$isi, $error] = validasiProduk($pdo, $p['id']);
    $foto = $error ? null : unggahFoto($error);
    if (!$error) {
        $stmt = $pdo->prepare('UPDATE produk SET nama = ?, kategori = ?, harga = ?, deskripsi = ?, gambar = ?, berat = ?, status = ?, masa_simpan = ? WHERE id = ?');
        $stmt->execute([$isi['nama'], $isi['kategori'], $isi['harga'], $isi['deskripsi'], $foto ?? $baris['gambar'], $isi['berat'], $isi['status'], $isi['masa_simpan'], $p['id']]);
        if ($foto) buangFoto($baris['gambar']);
        selesai('Produk "' . $isi['nama'] . '" berhasil diperbarui.');
    }
    $p = array_merge($p, $isi);
}
$judul = 'Edit Produk | Admin Bulan Bakery';
$aktif = 'edit';
require __DIR__ . '/../includes/admin-head.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
    <main id="konten-utama" class="min-w-0 flex-1 px-4 py-8 md:px-8">
      <h1 class="text-3xl font-bold tracking-tight">Edit Produk</h1>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Ubah data produk, lalu simpan perubahan.</p>
      <form action="edit-produk.php?id=<?= (int) $p['id'] ?>" method="post" enctype="multipart/form-data" class="kartu mt-6 max-w-2xl p-6">
        <input type="hidden" name="token" value="<?= e(token()) ?>">
        <?php if ($error): ?><div role="alert" class="mb-4 rounded-lg bg-red-100 px-3 py-2 text-sm font-medium text-red-900 dark:bg-red-900 dark:text-red-100"><?php foreach ($error as $pesan): ?><p><?= e($pesan) ?></p><?php endforeach; ?></div><?php endif; ?>
        <fieldset class="grid gap-3">
          <legend class="mb-3 text-lg font-semibold">Data produk</legend>
          <label for="nama" class="text-sm font-medium">Nama produk</label>
          <input class="field" type="text" id="nama" name="nama" value="<?= e($p['nama']) ?>" required title="Nama produk wajib diisi">
          <label for="kategori" class="text-sm font-medium">Kategori</label>
          <select class="field" id="kategori" name="kategori" required><option value="Roti manis"<?= $p['kategori'] === 'Roti manis' ? ' selected' : '' ?>>Roti manis</option><option value="Pastry"<?= $p['kategori'] === 'Pastry' ? ' selected' : '' ?>>Pastry</option></select>
          <label for="harga" class="text-sm font-medium">Harga (Rp)</label>
          <input class="field" type="number" id="harga" name="harga" value="<?= (int) $p['harga'] ?>" min="0" step="500" required title="Isi harga dalam rupiah">
          <label for="status" class="text-sm font-medium">Status</label>
          <select class="field" id="status" name="status" required><option value="aktif"<?= $p['status'] === 'aktif' ? ' selected' : '' ?>>Aktif</option><option value="menipis"<?= $p['status'] === 'menipis' ? ' selected' : '' ?>>Stok Menipis</option><option value="habis"<?= $p['status'] === 'habis' ? ' selected' : '' ?>>Habis</option></select>
          <label for="deskripsi" class="text-sm font-medium">Deskripsi</label>
          <textarea class="field" id="deskripsi" name="deskripsi" rows="3" required title="Deskripsi wajib diisi"><?= e($p['deskripsi']) ?></textarea>
          <label for="berat" class="text-sm font-medium">Berat bersih (gram)</label>
          <input class="field" type="number" id="berat" name="berat" min="1" value="<?= e($p['berat']) ?>" required>
          <label for="masa_simpan" class="text-sm font-medium">Masa simpan</label>
          <input class="field" type="text" id="masa_simpan" name="masa_simpan" maxlength="100" value="<?= e($p['masa_simpan']) ?>" required>
          <label for="foto" class="text-sm font-medium">Foto produk</label>
          <input class="field file:mr-3 file:rounded-md file:border-0 file:bg-brand-100 file:px-3 file:py-1 file:text-brand-900" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        </fieldset>
        <p class="mt-6 flex flex-wrap gap-3"><button class="btn" type="submit">Simpan perubahan</button><a class="btn2" href="produk.php">Batal</a></p>
      </form>
    </main>
<?php require __DIR__ . '/../includes/admin-foot.php'; ?>
