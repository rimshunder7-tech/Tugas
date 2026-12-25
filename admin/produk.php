<?php
require_once __DIR__ . '/includes/proteksi.php';
require_once __DIR__ . '/../includes/crud.php';
require __DIR__ . '/../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare('SELECT nama, gambar FROM produk WHERE id = ?');
    $stmt->execute([$id ?: 0]);
    $lama = $stmt->fetch();
    if (!$lama) selesai('Produk tidak ditemukan, mungkin sudah dihapus.', 'gagal');
    $pdo->prepare('DELETE FROM produk WHERE id = ?')->execute([$id]);
    buangFoto($lama['gambar']);
    selesai('Produk "' . $lama['nama'] . '" berhasil dihapus.');
}
$kilat = ambilKilat();
$produk = require __DIR__ . '/../includes/data-produk.php';
$label = STATUS;
$judul = 'Produk | Admin Bulan Bakery';
$aktif = 'produk';
require __DIR__ . '/../includes/admin-head.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
    <main id="konten-utama" class="min-w-0 flex-1 px-4 py-8 md:px-8">
      <h1 class="text-3xl font-bold tracking-tight">Produk</h1>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Kelola daftar produk yang tampil di katalog.</p>
      <?php if ($kilat): ?><p role="status" class="mt-4 rounded-lg px-3 py-2 text-sm font-medium <?= $kilat[0] === 'sukses' ? 'bg-green-100 text-green-900 dark:bg-green-900 dark:text-green-100' : 'bg-red-100 text-red-900 dark:bg-red-900 dark:text-red-100' ?>"><?= e($kilat[1]) ?></p><?php endif; ?>
      <p class="mt-5"><a class="btn" href="tambah-produk.php">Tambah produk</a></p>
      <div class="mt-5 overflow-x-auto rounded-xl shadow-md ring-1 ring-brand-200 dark:ring-stone-700">
        <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3 [&_tbody_th]:font-medium">
          <caption class="caption-top p-4 text-left text-stone-700 dark:text-stone-300">Daftar produk dan status ketersediaan</caption>
          <thead class="bg-brand-800 text-white dark:bg-stone-700 dark:text-brand-200">
            <tr><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Harga</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
          </thead>
          <tbody class="odd:*:bg-white even:*:bg-brand-50 dark:odd:*:bg-stone-800 dark:even:*:bg-stone-900">
          <?php foreach ($produk as $p): ?>
          <tr>
            <th scope="row"><?= e($p['nama']) ?></th>
            <td><?= e($p['kategori']) ?></td>
            <td><?= formatRupiah($p['harga']) ?></td>
            <td><span class="badge-<?= e($p['status']) ?>"><?= $label[$p['status']] ?></span></td>
            <td>
              <div class="flex flex-wrap gap-2">
                <a class="aksi border-stone-500 hover:bg-brand-100 dark:border-stone-400 dark:hover:bg-stone-700" href="../detail.php?id=<?= (int) $p['id'] ?>" aria-label="Lihat detail <?= e($p['nama']) ?>">Lihat</a>
                <a class="aksi border-brand-700 text-brand-900 hover:bg-brand-100 dark:border-brand-400 dark:text-brand-200 dark:hover:bg-stone-700" href="edit-produk.php?id=<?= (int) $p['id'] ?>" aria-label="Edit <?= e($p['nama']) ?>">Edit</a>
                <button type="button" class="aksi border-red-700 text-red-800 hover:bg-red-50 dark:border-red-400 dark:text-red-300 dark:hover:bg-stone-700" data-hapus="<?= e($p['nama']) ?>" data-id="<?= (int) $p['id'] ?>" aria-label="Hapus <?= e($p['nama']) ?>">Hapus</button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <dialog id="modal-hapus" aria-labelledby="judul-modal" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-white p-6 text-stone-900 shadow-xl backdrop:bg-black/50 dark:bg-stone-800 dark:text-stone-100">
        <h2 id="judul-modal" class="text-xl font-semibold">Hapus produk?</h2>
        <p class="mt-2 text-stone-700 dark:text-stone-300">Produk <strong id="modal-nama"></strong> akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.</p>
        <form method="post" action="produk.php" class="mt-6 flex flex-wrap justify-end gap-3">
          <input type="hidden" name="token" value="<?= e(token()) ?>">
          <input type="hidden" name="id" id="modal-id">
          <button type="button" id="modal-batal" class="btn2">Batal</button>
          <button type="submit" id="modal-ya" class="inline-block rounded-lg bg-red-700 px-5 py-2.5 font-semibold text-white transition hover:bg-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:bg-red-500 dark:text-stone-900 dark:hover:bg-red-400">Ya, hapus</button>
        </form>
      </dialog>
    </main>
<?php require __DIR__ . '/../includes/admin-foot.php'; ?>
