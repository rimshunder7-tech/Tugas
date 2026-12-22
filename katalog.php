<?php
require_once __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/koneksi.php';

$kategori = $_GET['kategori'] ?? '';
if (!is_string($kategori)) $kategori = '';

if ($kategori !== '') {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE kategori = ?');
    $stmt->execute([$kategori]);
} else {
    $stmt = $pdo->query('SELECT * FROM produk ORDER BY id');
}
$produk = array_map('rapikanProduk', $stmt->fetchAll());
// isi dropdown tetap semua kategori, walau daftar sedang difilter
$semuaKategori = $pdo->query('SELECT DISTINCT kategori FROM produk')->fetchAll(PDO::FETCH_COLUMN);
$judul = 'Produk | Bulan Bakery';
$deskripsi = 'Katalog lengkap Bulan Bakery: roti dan pastry beserta harga dan masa simpan.';
$aktif = 'katalog';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="konten-utama" class="mx-auto grid max-w-5xl gap-6 px-4 py-10 sm:grid-cols-2 lg:grid-cols-3">
    <h2 class="col-span-full text-3xl font-bold tracking-tight">Semua Produk</h2>
    <div class="col-span-full grid gap-3 sm:grid-cols-3">
      <label class="text-sm font-medium">Cari produk<input id="cari" type="search" class="field mt-1" placeholder="Nama atau deskripsi"></label>
      <label class="text-sm font-medium">Kategori<select id="filter" class="field mt-1"><option value="">Semua kategori</option><?php foreach ($semuaKategori as $kat): ?><option value="<?= e($kat) ?>"<?= strcasecmp($kat, $kategori) === 0 ? ' selected' : '' ?>><?= e($kat) ?></option><?php endforeach; ?></select></label>
      <label class="text-sm font-medium">Urutkan<select id="urut" class="field mt-1"><option value="">Default</option><option value="naik">Harga termurah</option><option value="turun">Harga termahal</option></select></label>
    </div>
    <p id="status-katalog" role="status" class="col-span-full text-sm">Menampilkan <?= count($produk) ?> produk</p>
    <div id="daftar-produk" class="col-span-full grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($produk as $p): ?>
      <article class="kartu" data-teks="<?= e(mb_strtolower($p['nama'] . ' ' . $p['deskripsi'])) ?>" data-kategori="<?= e($p['kategori']) ?>" data-harga="<?= (int) $p['harga'] ?>">
        <img class="aspect-[4/3] w-full object-cover" src="<?= e($p['gambar']) ?>" alt="<?= e($p['alt']) ?>" width="400" height="300">
        <div class="p-5">
          <h3 class="text-xl font-semibold"><?= e($p['nama']) ?><?php if (!empty($p['terlaris'])): ?><span class="ml-2 rounded-full bg-brand-100 px-2.5 py-0.5 align-middle text-xs font-semibold text-brand-900">Terlaris</span><?php endif; ?></h3>
          <p class="mt-1 font-bold"><?= formatRupiah($p['harga']) ?></p>
          <p class="mt-1"><?= e(singkatDeskripsi($p['deskripsi'])) ?></p>
          <p class="mt-3 text-sm">Berat bersih <?= (int) $p['berat'] ?> gram. Masa simpan: <?= e($p['masaSimpan']) ?></p>
          <a class="btn mt-4" href="detail.php?id=<?= (int) $p['id'] ?>">Lihat detail</a>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
