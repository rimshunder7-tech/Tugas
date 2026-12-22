<?php
require_once __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/koneksi.php';

$id = filter_var($_GET['id'] ?? 1, FILTER_VALIDATE_INT);
$p = null;
if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    $baris = $stmt->fetch();
    if ($baris) $p = rapikanProduk($baris);
}
if (!$p) http_response_code(404);
$judul = 'Detail Produk | Bulan Bakery';
$deskripsi = 'Detail produk Bulan Bakery: harga, berat bersih, dan masa simpan.';
$aktif = '';
if ($p) $judul = $p['nama'] . ' | Bulan Bakery';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="konten-utama" class="mx-auto max-w-5xl px-4 py-10">
    <nav aria-label="Remah roti" class="mb-6 text-sm">
      <ol class="flex gap-2"><li><a class="underline" href="katalog.php">Produk</a></li><li aria-hidden="true">/</li><li id="d-remah" aria-current="page"><?= $p ? e($p['nama']) : 'Tidak ditemukan' ?></li></ol>
    </nav>
    <p id="d-status" role="status" class="mb-4"><?= $p ? '' : 'Produk tidak ditemukan. Pilih produk dari halaman Produk.' ?></p>
    <article id="d-isi"<?= $p ? '' : ' hidden' ?> class="kartu md:grid md:grid-cols-2">
      <figure>
        <img id="d-gambar" class="aspect-[4/3] w-full object-cover md:h-full" src="<?= e($p['gambar'] ?? 'img/logo-bulan.svg') ?>" alt="<?= e($p['alt'] ?? '') ?>" width="400" height="300">
        <figcaption id="d-berat-foto" class="px-5 py-3 text-sm"><?= $p ? 'Berat bersih ' . (int) $p['berat'] . ' gram.' : '' ?></figcaption>
      </figure>
      <div class="p-6">
        <h2 id="d-nama" class="text-3xl font-bold"><?= $p ? e($p['nama']) : '' ?></h2>
        <p id="d-deskripsi" class="mt-3"><?= $p ? e($p['deskripsi']) : '' ?></p>
        <dl class="mt-5 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
          <dt class="font-semibold">Harga</dt><dd id="d-harga"><?= $p ? formatRupiah($p['harga']) : '' ?></dd>
          <dt class="font-semibold">Berat bersih</dt><dd id="d-berat"><?= $p ? (int) $p['berat'] . ' gram' : '' ?></dd>
          <dt class="font-semibold">Masa simpan</dt><dd id="d-simpan"><?= $p ? e($p['masaSimpan']) : '' ?></dd>
        </dl>
        <p class="mt-6"><a class="btn" href="kontak.php">Pesan sekarang</a> <a class="ml-3 underline" href="katalog.php">Kembali ke katalog</a></p>
      </div>
    </article>
    <section data-tab class="kartu mt-6 p-6 hover:translate-y-0 hover:shadow-md">
      <div role="tablist" aria-label="Informasi produk" class="flex flex-wrap gap-2 border-b border-brand-200 pb-3 dark:border-stone-700">
        <button type="button" role="tab" id="tab-info" aria-controls="panel-info" aria-selected="true" tabindex="0" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-brand-100 aria-selected:bg-brand-700 aria-selected:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700 dark:hover:bg-stone-700">Komposisi rasa</button>
        <button type="button" role="tab" id="tab-simpan" aria-controls="panel-simpan" aria-selected="false" tabindex="-1" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-brand-100 aria-selected:bg-brand-700 aria-selected:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700 dark:hover:bg-stone-700">Penyimpanan</button>
        <button type="button" role="tab" id="tab-pesan" aria-controls="panel-pesan" aria-selected="false" tabindex="-1" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-brand-100 aria-selected:bg-brand-700 aria-selected:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700 dark:hover:bg-stone-700">Pemesanan</button>
      </div>
      <div role="tabpanel" id="panel-info" aria-labelledby="tab-info" tabindex="0" class="pt-4"><p id="d-tab-info"><?= $p ? e($p['deskripsi']) : '' ?></p></div>
      <div role="tabpanel" id="panel-simpan" aria-labelledby="tab-simpan" tabindex="0" class="pt-4" hidden><p id="d-tab-simpan"><?= $p ? 'Masa simpan: ' . e($p['masaSimpan']) : '' ?></p></div>
      <div role="tabpanel" id="panel-pesan" aria-labelledby="tab-pesan" tabindex="0" class="pt-4" hidden><p>Pesan lewat halaman Kontak. Toko buka Senin sampai Sabtu, 06:30 sampai 19.00.</p></div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
