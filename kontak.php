<?php
require_once __DIR__ . '/includes/crud.php';
$produk = require __DIR__ . '/includes/data-produk.php';

$isi = ['nama' => '', 'email' => '', 'pesan' => ''];
$error = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    foreach (array_keys($isi) as $k) {
        $isi[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
    }
    if (mb_strlen($isi['nama']) < 3 || mb_strlen($isi['nama']) > 100) $error[] = 'Nama harus 3 sampai 100 karakter.';
    if (!filter_var($isi['email'], FILTER_VALIDATE_EMAIL) || strlen($isi['email']) > 150) $error[] = 'Format email tidak valid.';
    if (mb_strlen($isi['pesan']) < 10 || mb_strlen($isi['pesan']) > 1000) $error[] = 'Pesan harus 10 sampai 1000 karakter.';
    if (!$error) {
        $stmt = $pdo->prepare('INSERT INTO pesan (nama, email, pesan) VALUES (?, ?, ?)');
        $stmt->execute([$isi['nama'], $isi['email'], $isi['pesan']]);
        $_SESSION['kontak_ok'] = true;
        header('Location: kontak.php', true, 303);
        exit;
    }
}
$terkirim = !empty($_SESSION['kontak_ok']);
unset($_SESSION['kontak_ok']);
$judul = 'Kontak | Bulan Bakery';
$deskripsi = 'Hubungi Bulan Bakery lewat email, telepon, atau form kontak.';
$aktif = 'kontak';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="konten-utama" class="mx-auto grid max-w-5xl gap-6 px-4 py-10 md:grid-cols-3">
    <section class="md:col-span-2" aria-labelledby="judul-kontak">
      <h2 id="judul-kontak" class="text-3xl font-bold tracking-tight">Kontak</h2>
      <form action="kontak.php" method="post" novalidate class="kartu mt-4 p-6 hover:translate-y-0 hover:shadow-md">
        <input type="hidden" name="token" value="<?= e(token()) ?>">
        <?php if ($terkirim): ?><p role="status" class="mb-4 rounded-lg bg-green-100 px-3 py-2 text-sm font-medium text-green-900">Pesan berhasil dikirim. Terima kasih.</p><?php endif; ?>
        <?php if ($error): ?><div role="alert" class="mb-4 rounded-lg bg-red-100 px-3 py-2 text-sm font-medium text-red-900"><?php foreach ($error as $g): ?><p><?= e($g) ?></p><?php endforeach; ?></div><?php endif; ?>
        <fieldset class="grid gap-x-4 gap-y-3 md:grid-cols-[11rem_1fr] md:items-center">
          <legend class="mb-3 text-lg font-semibold">Kirim pesan</legend>
        <label for="nama" class="text-sm font-medium">Nama lengkap</label>
        <input class="field" type="text" id="nama" name="nama" value="<?= e($isi['nama']) ?>" required>
        <label for="email" class="text-sm font-medium">Email</label>
        <input class="field" type="email" id="email" name="email" value="<?= e($isi['email']) ?>" required>
        <label for="pesan" class="text-sm font-medium md:self-start">Pesan</label>
        <textarea class="field" id="pesan" name="pesan" rows="4" required><?= e($isi['pesan']) ?></textarea>
        </fieldset>
        <button class="btn mt-6" type="submit">Kirim</button>
      </form>
    </section>
    <aside class="kartu p-5 hover:translate-y-0 hover:shadow-md">
      <h2 class="text-lg font-semibold">Info kontak</h2>
      <dl class="mt-3 space-y-2 text-sm">
        <div><dt class="font-semibold">Email</dt><dd><a class="underline" href="mailto:halo@bulanbakery.id">halo@bulanbakery.id</a></dd></div>
        <div><dt class="font-semibold">Telepon</dt><dd><a class="underline" href="tel:+628119001234">0811 900 1234</a> <button type="button" data-salin="08119001234" class="ml-2 rounded-md border border-stone-500 px-2.5 py-1 text-xs font-medium transition hover:bg-brand-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:border-stone-400 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300">Salin nomor telepon</button></dd></div>
        <div><dt class="font-semibold">Lokasi</dt><dd class="text-stone-700 dark:text-stone-300">Ketapang</dd></div>
        <div><dt class="font-semibold">Jam buka</dt><dd class="text-stone-700 dark:text-stone-300">Senin sampai Sabtu, 06:30 sampai 19.00</dd></div>
      </dl>
    </aside>
    <section class="md:col-span-3" aria-labelledby="judul-faq">
      <h2 id="judul-faq" class="text-2xl font-semibold">Pertanyaan umum</h2>
      <div data-accordion class="mt-4 divide-y divide-brand-200 overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-brand-200 dark:divide-stone-700 dark:bg-stone-800 dark:ring-stone-700">
        <div>
          <h3><button type="button" id="faq-btn-1" aria-expanded="false" aria-controls="faq-1" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium transition hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-700 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300">Jam berapa toko buka?<span data-ikon aria-hidden="true" class="transition-transform duration-200">&#9662;</span></button></h3>
          <div id="faq-1" role="region" aria-labelledby="faq-btn-1" hidden class="px-5 pb-4 text-stone-700 dark:text-stone-300"><p>Kami buka Senin sampai Sabtu, 06:30 sampai 19.00.</p></div>
        </div>
        <div>
          <h3><button type="button" id="faq-btn-2" aria-expanded="false" aria-controls="faq-2" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium transition hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-700 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300">Bagaimana cara memesan?<span data-ikon aria-hidden="true" class="transition-transform duration-200">&#9662;</span></button></h3>
          <div id="faq-2" role="region" aria-labelledby="faq-btn-2" hidden class="px-5 pb-4 text-stone-700 dark:text-stone-300"><p>Hubungi kami lewat telepon atau email di halaman ini, atau isi form kontak dan kami akan membalas.</p></div>
        </div>
        <div>
          <h3><button type="button" id="faq-btn-3" aria-expanded="false" aria-controls="faq-3" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium transition hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-700 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300">Berapa lama roti bisa disimpan?<span data-ikon aria-hidden="true" class="transition-transform duration-200">&#9662;</span></button></h3>
          <div id="faq-3" role="region" aria-labelledby="faq-btn-3" hidden class="px-5 pb-4 text-stone-700 dark:text-stone-300"><p>Tiap produk berbeda. Umumnya 2 sampai 7 hari di kulkas dalam wadah kedap udara, cek keterangan masa simpan di halaman Produk.</p></div>
        </div>
        <div>
          <h3><button type="button" id="faq-btn-4" aria-expanded="false" aria-controls="faq-4" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium transition hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-700 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300">Produk apa saja yang tersedia?<span data-ikon aria-hidden="true" class="transition-transform duration-200">&#9662;</span></button></h3>
          <div id="faq-4" role="region" aria-labelledby="faq-btn-4" hidden class="px-5 pb-4 text-stone-700 dark:text-stone-300"><p><?= e(gabungNama(array_column($produk, 'nama'))) ?>. Untuk stok terbaru, tanyakan lewat telepon.</p></div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
