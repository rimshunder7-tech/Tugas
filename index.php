<?php
require_once __DIR__ . '/includes/functions.php';
$judul = 'Bulan Bakery';
$deskripsi = 'Bulan Bakery, roti fresh setiap hari di Ketapang. Dipanggang sejak jam tiga pagi dengan bahan pilihan.';
$aktif = 'index';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="konten-utama" class="mx-auto grid max-w-5xl gap-6 px-4 py-10 md:grid-cols-3">
    <!-- section: mengelompokkan konten yang temanya sama, id="tentang" jadi tujuan link di footer -->
    <section id="tentang" class="md:col-span-3">
      <h2 class="text-2xl font-semibold">Kenapa orang balik lagi</h2>
      <p class="mt-2 text-stone-700 dark:text-stone-300">dikarenakan rasa yang lezat serta harga yang murah</p>
    </section>
    <!-- article: satu unit konten yang berdiri sendiri, tetap masuk akal walau dicopot dari halaman ini -->
    <article class="kartu md:col-span-2">
      <figure>
        <img class="aspect-[4/3] w-full object-cover" src="img/Roti_premium.jpg" alt="Roti tawar premium yang dipotong, teksturnya padat" width="400" height="300">
        <figcaption class="px-5 pt-3 text-sm text-stone-700 dark:text-stone-300">Berat bersih 400 gram.</figcaption>
      </figure>
      <h3 class="px-5 pt-3 text-xl font-semibold">Roti Tawar Premium</h3>
      <p class="px-5 pb-5 pt-1 text-stone-700 dark:text-stone-300">Lembut, teksturnya padat...</p>
    </article>
    <!-- aside: konten sampingan, bukan alur utama, misalnya jam buka atau iklan kecil -->
    <aside class="kartu p-5 hover:translate-y-0 hover:shadow-md">
      <h2 class="text-lg font-semibold">Jam Buka</h2>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Senin sampai Sabtu, 06:30 sampai 19.00</p>
    </aside>
    <div class="overflow-x-auto rounded-xl shadow-md ring-1 ring-brand-200 dark:ring-stone-700 md:col-span-3">
    <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3 [&_tbody_th]:font-medium">
      <!-- caption wajib, ini judul tabel, dibaca duluan sama screen reader -->
      <caption class="caption-top p-4 text-left text-stone-700 dark:text-stone-300">Lima menu tetap, harga berlaku September 2026</caption>
      <thead class="bg-brand-800 text-white dark:bg-stone-700 dark:text-brand-200">
        <tr>
          <!-- scope="col" nunjukin sel ini header buat kolom di bawahnya -->
          <th scope="col">Produk</th>
          <th scope="col">Ukuran</th>
          <th scope="col">Harga</th>
        </tr>
      </thead>
      <tbody class="odd:*:bg-white even:*:bg-brand-50 dark:odd:*:bg-stone-800 dark:even:*:bg-stone-900">
        <tr>
          <!-- scope="row" nunjukin sel ini header buat baris ke samping -->
          <th scope="row">Roti Coffee Buns</th>
          <td>80 g</td>
          <td>Rp 15.000</td>
        </tr>
        <tr>
          <th scope="row">Roti Coklat Kornet</th>
          <td>80 g</td>
          <td>Rp 22.000</td>
        </tr>
        <tr>
          <th scope="row">Croissant</th>
          <td>70 g</td>
          <td>Rp 20.000</td>
        </tr>
        <tr>
          <th scope="row">Cromboloni</th>
          <td>110 g</td>
          <td>Rp 32.000</td>
        </tr>
        <tr>
          <th scope="row">Pretzel</th>
          <td>70 g</td>
          <td>Rp 24.000</td>
        </tr>
      </tbody>
    </table>
    </div>
    <form action="#" method="get" class="kartu p-6 hover:translate-y-0 hover:shadow-md md:col-span-3">
      <!-- fieldset ngelompokin input yang berkaitan, legend jadi judul kelompoknya -->
      <fieldset class="grid gap-x-4 gap-y-3 md:grid-cols-[11rem_1fr] md:items-center">
        <legend class="mb-3 text-lg font-semibold">Data pemesan</legend>
        <!-- for="nama" nyambung ke id="nama", klik label kursor otomatis masuk input -->
        <label for="nama" class="text-sm font-medium">Nama lengkap</label>
        <input class="field" type="text" id="nama" name="nama" required>
        <!-- required: browser nolak submit kalau kosong, tanpa JavaScript -->
        <label for="email" class="text-sm font-medium">Email</label>
        <input class="field" type="email" id="email" name="email" required>
        <!-- type="email": browser otomatis cek formatnya ada @ dan domain -->
        <label for="telepon" class="text-sm font-medium">Nomor WhatsApp</label>
        <input class="field" type="tel" id="telepon" name="telepon" pattern="08[0-9]{8,11}" title="Nomor harus diawali 08, diikuti 8 sampai 11 digit angka">
        <!-- pattern: browser cek nomor harus mulai 08, diikuti 8-11 digit -->
        <!-- id diganti "pesanan", sebelumnya kembar sama input nama di atas -->
        <label for="pesanan" class="text-sm font-medium">Yang dipesan</label>
        <input class="field" type="text" id="pesanan" name="pesanan" required>
      </fieldset>
      <button class="btn mt-6" type="submit">Kirim</button>
    </form>
    <!-- CTA: ajakan bertindak, satu tombol utama di akhir halaman -->
    <section class="rounded-2xl bg-brand-800 px-6 py-10 text-center text-white shadow-lg dark:bg-stone-700 md:col-span-3" aria-labelledby="judul-cta">
      <h2 id="judul-cta" class="text-2xl font-semibold">Pesan roti segar untuk hari ini</h2>
      <p class="mx-auto mt-2 max-w-xl text-brand-100 dark:text-stone-200">Hubungi kami lewat halaman kontak, pesananmu kami siapkan.</p>
      <a class="mt-6 inline-block rounded-lg bg-white px-5 py-2.5 font-semibold text-brand-900 shadow transition hover:bg-brand-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="kontak.php">Hubungi Kami</a>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
