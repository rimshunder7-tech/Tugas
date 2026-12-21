<?php
require_once __DIR__ . '/includes/functions.php';
$judul = 'Tentang | Bulan Bakery';
$deskripsi = 'Tentang Bulan Bakery, toko roti fresh setiap hari di Ketapang.';
$aktif = 'tentang';
$tambahanHead = <<<'HTML'
<style>
    .bintang{position:relative;display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:.25rem}
    .bintang input{position:absolute;opacity:0}
    .bintang label{font-size:2.25rem;line-height:1;cursor:pointer;color:#78716c;transition:color .15s,transform .15s}
    .bintang label:hover,.bintang label:hover~label,.bintang input:checked~label{color:#d97706}
    .bintang label:hover{transform:scale(1.15)}
    .bintang input:focus-visible+label{outline:3px solid #b45309;outline-offset:2px;border-radius:6px}
    .dark .bintang label:hover,.dark .bintang label:hover~label,.dark .bintang input:checked~label{color:#fbbf24}
    .dark .bintang input:focus-visible+label{outline-color:#fcd34d}
  </style>
HTML;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="konten-utama" class="mx-auto grid max-w-5xl gap-8 px-4 py-10 md:grid-cols-3">
    <section class="rounded-3xl bg-gradient-to-br from-brand-100 to-brand-200 p-8 shadow-md dark:from-stone-800 dark:to-stone-700 md:col-span-3 md:p-12" aria-labelledby="judul-tentang">
      <p class="inline-block rounded-full bg-brand-800 px-3 py-1 text-xs font-semibold text-white dark:bg-brand-500 dark:text-stone-900">Dipanggang sejak jam 03.00</p>
      <h2 id="judul-tentang" class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Tentang Bulan Bakery</h2>
      <p class="mt-3 max-w-2xl text-lg text-stone-700 dark:text-stone-300">Toko roti di Ketapang yang menyalakan oven sejak dini hari, supaya roti sampai ke tanganmu masih segar.</p>
    </section>

    <section class="md:col-span-3" aria-labelledby="judul-nilai">
      <h2 id="judul-nilai" class="text-2xl font-semibold">Yang kami jaga</h2>
      <div class="mt-4 grid gap-4 sm:grid-cols-3">
        <article class="kartu p-6">
          <span aria-hidden="true" class="text-3xl">🌙</span>
          <h3 class="mt-3 text-lg font-semibold">Dipanggang dini hari</h3>
          <p class="mt-1 text-sm text-stone-700 dark:text-stone-300">Oven menyala sejak jam tiga pagi, tanpa stok kemarin.</p>
        </article>
        <article class="kartu p-6">
          <span aria-hidden="true" class="text-3xl">🌾</span>
          <h3 class="mt-3 text-lg font-semibold">Bahan pilihan</h3>
          <p class="mt-1 text-sm text-stone-700 dark:text-stone-300">Dari roti tawar dan croissant sampai pastry berisi krim.</p>
        </article>
        <article class="kartu p-6">
          <span aria-hidden="true" class="text-3xl">🏷️</span>
          <h3 class="mt-3 text-lg font-semibold">Harga bersahabat</h3>
          <p class="mt-1 text-sm text-stone-700 dark:text-stone-300">Rasa yang lezat dengan harga yang murah.</p>
        </article>
      </div>
    </section>

    <section class="md:col-span-2" aria-labelledby="judul-cerita">
      <h2 id="judul-cerita" class="text-2xl font-semibold">Cerita kami</h2>
      <p class="mt-3 text-stone-700 dark:text-stone-300">Bulan Bakery berawal dari dapur kecil dengan satu tujuan: roti yang enak tidak harus mahal. Dari roti tawar hingga pastry, semuanya dibuat dengan bahan pilihan.</p>
      <p class="mt-3 text-stone-700 dark:text-stone-300">Pelanggan kami kembali bukan karena kebetulan, tapi karena rasa dan harga yang konsisten setiap harinya.</p>
    </section>
    <aside class="kartu p-5 hover:translate-y-0 hover:shadow-md">
      <h2 class="text-lg font-semibold">Jam Buka</h2>
      <p class="mt-1 text-stone-700 dark:text-stone-300">Senin sampai Sabtu, 06:30 sampai 19.00</p>
    </aside>

    <section class="md:col-span-3" aria-labelledby="judul-testimoni">
      <h2 id="judul-testimoni" class="text-2xl font-semibold">Kata pelanggan</h2>
      <div class="mt-4 grid gap-4 md:grid-cols-3">
        <figure class="kartu relative p-6 hover:translate-y-0 hover:shadow-md">
          <span aria-hidden="true" class="absolute right-4 top-1 font-serif text-6xl text-brand-200 dark:text-stone-600">&rdquo;</span>
          <blockquote><p class="relative">Rotinya lembut dan masih hangat waktu diambil.</p></blockquote>
          <figcaption class="mt-4 flex items-center text-sm font-semibold">
            <span aria-hidden="true" class="mr-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 font-bold text-white dark:bg-brand-500 dark:text-stone-900">D</span>Dewi, Ketapang
          </figcaption>
        </figure>
        <figure class="kartu relative p-6 hover:translate-y-0 hover:shadow-md">
          <span aria-hidden="true" class="absolute right-4 top-1 font-serif text-6xl text-brand-200 dark:text-stone-600">&rdquo;</span>
          <blockquote><p class="relative">Croissant-nya berlapis dan tidak bikin eneg.</p></blockquote>
          <figcaption class="mt-4 flex items-center text-sm font-semibold">
            <span aria-hidden="true" class="mr-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 font-bold text-white dark:bg-brand-500 dark:text-stone-900">R</span>Raka, Ketapang
          </figcaption>
        </figure>
        <figure class="kartu relative p-6 hover:translate-y-0 hover:shadow-md">
          <span aria-hidden="true" class="absolute right-4 top-1 font-serif text-6xl text-brand-200 dark:text-stone-600">&rdquo;</span>
          <blockquote><p class="relative">Harganya murah untuk rasa sebagus ini.</p></blockquote>
          <figcaption class="mt-4 flex items-center text-sm font-semibold">
            <span aria-hidden="true" class="mr-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 font-bold text-white dark:bg-brand-500 dark:text-stone-900">S</span>Sinta, Ketapang
          </figcaption>
        </figure>
      </div>
    </section>

    <section class="md:col-span-3" aria-labelledby="judul-masukan">
      <h2 id="judul-masukan" class="text-2xl font-semibold">Masukan untuk kami</h2>
      <div class="mt-4 grid gap-6 lg:grid-cols-5">
        <form id="form-masukan" action="#" method="get" class="kartu p-6 hover:translate-y-0 hover:shadow-md lg:col-span-2">
          <fieldset class="grid gap-3">
            <legend class="mb-3 text-lg font-semibold">Tulis masukan</legend>
            <label for="nama" class="text-sm font-medium">Nama</label>
            <input class="field" type="text" id="nama" name="nama" required title="Nama wajib diisi">
            <fieldset class="min-w-0 border-0 p-0">
              <legend class="mb-1 text-sm font-medium">Penilaian</legend>
              <div class="bintang">
              <input type="radio" id="b5" name="nilai" value="5" required><label for="b5" title="5 - Sangat baik"><span class="sr-only">5 bintang</span><span aria-hidden="true">&#9733;</span></label>
              <input type="radio" id="b4" name="nilai" value="4" required><label for="b4" title="4 - Baik"><span class="sr-only">4 bintang</span><span aria-hidden="true">&#9733;</span></label>
              <input type="radio" id="b3" name="nilai" value="3" required><label for="b3" title="3 - Cukup"><span class="sr-only">3 bintang</span><span aria-hidden="true">&#9733;</span></label>
              <input type="radio" id="b2" name="nilai" value="2" required><label for="b2" title="2 - Kurang"><span class="sr-only">2 bintang</span><span aria-hidden="true">&#9733;</span></label>
              <input type="radio" id="b1" name="nilai" value="1" required><label for="b1" title="1 - Buruk"><span class="sr-only">1 bintang</span><span aria-hidden="true">&#9733;</span></label>
              </div>
              <p id="nilai-teks" class="mt-1 text-sm text-stone-700 dark:text-stone-300" aria-live="polite">Belum dinilai</p>
            </fieldset>
            <label for="pesan" class="text-sm font-medium">Masukan</label>
            <textarea class="field" id="pesan" name="pesan" rows="3" required title="Tuliskan masukanmu"></textarea>
          </fieldset>
          <button class="btn mt-5" type="submit">Kirim masukan</button>
        </form>
        <div class="lg:col-span-3">
          <p id="ringkasan" class="mb-3 flex flex-wrap items-center gap-3"></p>
          <div class="overflow-x-auto rounded-xl shadow-md ring-1 ring-brand-200 dark:ring-stone-700">
          <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3 [&_tbody_th]:font-medium">
            <caption class="caption-top p-4 text-left text-stone-700 dark:text-stone-300">Masukan pelanggan (tersimpan di browser ini)</caption>
            <thead class="bg-brand-800 text-white dark:bg-stone-700 dark:text-brand-200">
              <tr><th scope="col">Nama</th><th scope="col">Penilaian</th><th scope="col">Masukan</th></tr>
            </thead>
            <tbody id="isi-masukan" class="odd:*:bg-white even:*:bg-brand-50 dark:odd:*:bg-stone-800 dark:even:*:bg-stone-900"></tbody>
          </table>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
