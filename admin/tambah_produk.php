<?php
require_once __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/koneksi.php';

$error = '';
$isi = ['nama' => '', 'kategori' => 'Roti manis', 'harga' => '', 'status' => 'aktif', 'deskripsi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($isi as $k => $v) $isi[$k] = trim((string) ($_POST[$k] ?? ''));

    if ($isi['nama'] === '') {
        $error = 'Nama produk wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama = ?');
        $stmt->execute([$isi['nama']]);
        if ($stmt->fetchColumn() > 0) $error = 'Nama produk sudah dipakai, gunakan nama lain.';
    }

    if ($error === '') {
        header('Location: produk.php');
        exit;
    }
}
$judul = 'Tambah Produk | Admin Bulan Bakery';
$aktif = 'tambah-produk';
require __DIR__ . '/../includes/admin-head.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
    <main id="konten-utama" class="min-w-0 flex-1 px-4 py-8 md:px-8">
      <h1 class="text-3xl font-bold tracking-tight">Tambah Produk</h1>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Isi data produk baru, lalu simpan.</p>
      <form action="tambah-produk.php" method="post" class="kartu mt-6 max-w-2xl p-6">
        <?php if ($error): ?><p role="alert" class="mb-4 rounded-lg bg-red-100 px-3 py-2 text-sm font-medium text-red-900 dark:bg-red-900 dark:text-red-100"><?= e($error) ?></p><?php endif; ?>
        <fieldset class="grid gap-3">
          <legend class="mb-3 text-lg font-semibold">Data produk</legend>
          <label for="nama" class="text-sm font-medium">Nama produk</label>
          <input class="field" type="text" id="nama" name="nama" value="<?= e($isi['nama']) ?>" required title="Nama produk wajib diisi">
          <label for="kategori" class="text-sm font-medium">Kategori</label>
          <select class="field" id="kategori" name="kategori" required><option value="Roti manis"<?= $isi['kategori'] === 'Roti manis' ? ' selected' : '' ?>>Roti manis</option><option value="Pastry"<?= $isi['kategori'] === 'Pastry' ? ' selected' : '' ?>>Pastry</option></select>
          <label for="harga" class="text-sm font-medium">Harga (Rp)</label>
          <input class="field" type="number" id="harga" name="harga" value="<?= e($isi['harga']) ?>" min="0" step="500" required title="Isi harga dalam rupiah">
          <label for="status" class="text-sm font-medium">Status</label>
          <select class="field" id="status" name="status" required><option value="aktif"<?= $isi['status'] === 'aktif' ? ' selected' : '' ?>>Aktif</option><option value="menipis"<?= $isi['status'] === 'menipis' ? ' selected' : '' ?>>Stok Menipis</option><option value="habis"<?= $isi['status'] === 'habis' ? ' selected' : '' ?>>Habis</option></select>
          <label for="deskripsi" class="text-sm font-medium">Deskripsi</label>
          <textarea class="field" id="deskripsi" name="deskripsi" rows="3" required title="Deskripsi wajib diisi"><?= e($isi['deskripsi']) ?></textarea>
          <label for="foto" class="text-sm font-medium">Foto produk</label>
          <input class="field file:mr-3 file:rounded-md file:border-0 file:bg-brand-100 file:px-3 file:py-1 file:text-brand-900" type="file" id="foto" name="foto" accept="image/*">
        </fieldset>
        <p class="mt-6 flex flex-wrap gap-3"><button class="btn" type="submit">Simpan produk</button><a class="btn2" href="produk.php">Batal</a></p>
      </form>
    </main>
<?php require __DIR__ . '/../includes/admin-foot.php'; ?>