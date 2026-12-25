<?php
require_once __DIR__ . '/includes/proteksi.php';
require_once __DIR__ . '/../includes/functions.php';
$produk = require __DIR__ . '/../includes/data-produk.php';
$jumlah = array_count_values(array_column($produk, 'status'));
$judul = 'Dashboard | Admin Bulan Bakery';
$aktif = 'dashboard';
require __DIR__ . '/../includes/admin-head.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
    <main id="konten-utama" class="min-w-0 flex-1 px-4 py-8 md:px-8">
      <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Ringkasan produk Bulan Bakery.</p>
      <dl class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="kartu p-5"><dt class="text-sm text-stone-700 dark:text-stone-300">Total produk</dt><dd class="mt-1 text-3xl font-bold"><?= count($produk) ?></dd></div>
        <div class="kartu p-5"><dt class="text-sm text-stone-700 dark:text-stone-300">Aktif</dt><dd class="mt-1 text-3xl font-bold"><?= $jumlah['aktif'] ?? 0 ?></dd></div>
        <div class="kartu p-5"><dt class="text-sm text-stone-700 dark:text-stone-300">Stok menipis</dt><dd class="mt-1 text-3xl font-bold"><?= $jumlah['menipis'] ?? 0 ?></dd></div>
        <div class="kartu p-5"><dt class="text-sm text-stone-700 dark:text-stone-300">Habis</dt><dd class="mt-1 text-3xl font-bold"><?= $jumlah['habis'] ?? 0 ?></dd></div>
      </dl>
      <section class="mt-8" aria-labelledby="judul-aksi">
        <h2 id="judul-aksi" class="text-xl font-semibold">Aksi cepat</h2>
        <p class="mt-3 flex flex-wrap gap-3"><a class="btn" href="tambah-produk.php">Tambah produk</a><a class="btn2" href="produk.php">Kelola produk</a></p>
      </section>
    </main>
<?php require __DIR__ . '/../includes/admin-foot.php'; ?>
