<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="description" content="<?= e($deskripsi) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="assets/main.js"></script>
  <style type="text/tailwindcss">
  @layer components {
  .navlink { @apply rounded-md px-3 py-2 text-sm font-medium transition hover:bg-brand-100 aria-[current=page]:font-bold aria-[current=page]:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:hover:bg-stone-700 dark:focus-visible:outline-brand-300; }
  .btn { @apply inline-block rounded-lg bg-brand-700 px-5 py-2.5 font-semibold text-white shadow transition hover:bg-brand-800 hover:shadow-md active:translate-y-px focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700 dark:bg-brand-500 dark:text-stone-900 dark:hover:bg-brand-400 dark:focus-visible:outline-brand-300; }
  .kartu { @apply overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-brand-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:bg-stone-800 dark:ring-stone-700; }
  .field { @apply w-full rounded-lg border border-stone-500 bg-white px-3 py-2 shadow-sm transition focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-600 [&:user-invalid]:border-red-700 dark:border-stone-400 dark:bg-stone-800; }
  }
  </style>
  <link rel="icon" href="img/logo-bulan.svg" type="image/svg+xml">
  <title><?= e($judul) ?></title>
  <?= $tambahanHead ?? '' ?>
</head>
