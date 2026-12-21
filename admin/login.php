<?php
require_once __DIR__ . '/../includes/functions.php';
$judul = 'Masuk | Admin Bulan Bakery';
require __DIR__ . '/../includes/admin-head.php';
?>
<body class="bg-brand-50 font-sans text-stone-900 antialiased transition-colors duration-300 dark:bg-stone-900 dark:text-stone-100">
  <a href="#konten-utama" class="skip-link sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white">Lompat ke konten utama</a>
  <div class="absolute right-4 top-4"><button id="tema" type="button" aria-pressed="false" class="rounded-lg border border-stone-500 px-3 py-2 text-xs transition hover:bg-brand-100 dark:border-stone-400 dark:hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300">Mode gelap</button></div>
  <main id="konten-utama" class="grid min-h-screen place-items-center px-4 py-10">
    <div class="w-full max-w-sm">
      <p class="text-center text-sm font-semibold text-stone-700 dark:text-stone-300">Bulan Bakery</p>
      <h1 class="text-center text-3xl font-bold tracking-tight">Masuk Admin</h1>
      <form id="form-login" action="dashboard.php" method="get" class="kartu mt-6 p-6">
        <fieldset class="grid gap-3">
          <legend class="mb-3 text-lg font-semibold">Masuk ke panel admin</legend>
          <label for="username" class="text-sm font-medium">Username</label>
          <input class="field" type="text" id="username" name="username" autocomplete="username" required>
          <label for="password" class="text-sm font-medium">Password</label>
          <input class="field" type="password" id="password" name="password" autocomplete="current-password" required minlength="6" title="Password minimal 6 karakter">
          <p><input type="checkbox" id="ingat" name="ingat" class="mr-2"><label for="ingat" class="text-sm">Ingat saya</label></p>
        </fieldset>
        <button class="btn mt-5 w-full" type="submit">Masuk</button>
      </form>
      <p class="mt-4 text-center text-sm text-stone-700 dark:text-stone-300">Login ini simulasi tampilan, belum terhubung ke server.</p>
      <p class="mt-2 text-center text-sm"><a class="underline" href="../index.php">Kembali ke situs</a></p>
    </div>
  </main>
</body>
</html>