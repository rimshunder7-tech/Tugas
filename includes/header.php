<body class="bg-brand-50 font-sans text-stone-900 antialiased transition-colors duration-300 dark:bg-stone-900 dark:text-stone-100">
  <!-- skip link: elemen pertama yang kena Tab, sembunyi sampai difokus, lompat ke id di bawah -->
  <a class="skip-link sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white" href="#konten-utama">Lompat ke konten utama</a>
  <!-- header: bagian atas halaman, biasanya isinya logo dan nama situs -->
  <header class="mx-auto max-w-5xl px-4 pt-8">
    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Bulan Bakery</h1>
  </header>
  <!-- nav: khusus buat kumpulan link navigasi, bukan buat teks biasa -->
  <nav aria-label="Navigasi utama" class="mx-auto mt-4 flex max-w-5xl flex-wrap items-center justify-between gap-3 border-b border-brand-200 px-4 pb-4 dark:border-stone-700">
    <button id="menu-btn" type="button" aria-expanded="false" aria-controls="menu-utama" class="rounded-lg border border-stone-500 px-3 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 md:hidden">Menu</button>
    <ul id="menu-utama" class="order-last hidden w-full flex-col gap-1 md:order-first md:flex md:w-auto md:flex-row">
      <li><a class="navlink block" href="index.php"<?= $aktif === 'index' ? ' aria-current="page"' : '' ?>>Beranda</a></li>
      <li><a class="navlink block" href="katalog.php"<?= $aktif === 'katalog' ? ' aria-current="page"' : '' ?>>Produk</a></li>
      <li><a class="navlink block" href="tentang.php"<?= $aktif === 'tentang' ? ' aria-current="page"' : '' ?>>Tentang</a></li>
      <li><a class="navlink block" href="kontak.php"<?= $aktif === 'kontak' ? ' aria-current="page"' : '' ?>>Kontak</a></li>
    </ul>
    <button id="tema" type="button" aria-pressed="false" class="rounded-lg border border-stone-500 px-3 py-2 text-sm transition hover:bg-brand-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:border-stone-400 dark:hover:bg-stone-700">Mode gelap</button>
  </nav>
