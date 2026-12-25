<body class="bg-brand-50 font-sans text-stone-900 antialiased transition-colors duration-300 dark:bg-stone-900 dark:text-stone-100">
  <a href="#konten-utama" class="skip-link sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white">Lompat ke konten utama</a>
  <div class="md:flex md:min-h-screen">
    <aside class="border-b border-brand-200 bg-white p-4 dark:border-stone-700 dark:bg-stone-800 md:sticky md:top-0 md:h-screen md:w-64 md:shrink-0 md:border-b-0 md:border-r">
      <p class="mb-4 text-xl font-bold">Bulan Bakery <span class="block text-xs font-medium text-stone-700 dark:text-stone-300">Panel Admin</span></p>
      <button id="menu-btn" type="button" aria-expanded="false" aria-controls="menu-utama" class="rounded-lg border border-stone-500 px-3 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 md:hidden mb-2">Menu</button>
      <nav aria-label="Menu admin">
        <ul id="menu-utama" class="hidden flex-col gap-1 md:flex">
        <li><a class="sidelink" href="dashboard.php"<?= $aktif === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a></li>
        <li><a class="sidelink" href="produk.php"<?= $aktif === 'produk' ? ' aria-current="page"' : ($aktif === 'edit' ? ' aria-current="true"' : '') ?>>Produk</a></li>
        <li><a class="sidelink" href="tambah-produk.php"<?= $aktif === 'tambah-produk' ? ' aria-current="page"' : '' ?>>Tambah Produk</a></li>
        </ul>
      </nav>
      <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-brand-200 pt-4 text-sm dark:border-stone-700">
        <a class="underline" href="../index.php">Lihat situs</a>
        <form method="post" action="logout.php"><input type="hidden" name="token" value="<?= e(token()) ?>"><button type="submit" class="underline">Keluar</button></form>
        <button id="tema" type="button" aria-pressed="false" class="rounded-lg border border-stone-500 px-3 py-2 text-xs transition hover:bg-brand-100 dark:border-stone-400 dark:hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300">Mode gelap</button>
      </div>
    </aside>
