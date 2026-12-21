<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../img/logo-bulan.svg" type="image/svg+xml">
  <title><?= e($judul) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/main.js"></script>
  <style type="text/tailwindcss">
    @layer components {
      .sidelink { @apply flex items-center rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-brand-100 [&[aria-current]]:bg-brand-700 [&[aria-current]]:text-white dark:hover:bg-stone-700 dark:[&[aria-current]]:bg-brand-500 dark:[&[aria-current]]:text-stone-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300; }
      .btn { @apply inline-block rounded-lg bg-brand-700 px-5 py-2.5 font-semibold text-white shadow transition hover:bg-brand-800 active:translate-y-px dark:bg-brand-500 dark:text-stone-900 dark:hover:bg-brand-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300; }
      .btn2 { @apply inline-block rounded-lg border border-stone-500 px-5 py-2.5 font-semibold transition hover:bg-brand-100 dark:border-stone-400 dark:hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300; }
      .kartu { @apply rounded-2xl bg-white shadow-md ring-1 ring-brand-200 dark:bg-stone-800 dark:ring-stone-700; }
      .field { @apply w-full rounded-lg border border-stone-500 bg-white px-3 py-2 shadow-sm transition focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-600 [&:user-invalid]:border-red-700 dark:border-stone-400 dark:bg-stone-800; }
      .aksi { @apply inline-block rounded-md border px-2.5 py-1 text-xs font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 dark:focus-visible:outline-brand-300; }
      .badge-aktif { @apply inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-900 dark:bg-green-900 dark:text-green-100; }
      .badge-menipis { @apply inline-block rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-900 dark:bg-brand-900 dark:text-brand-100; }
      .badge-habis { @apply inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-900 dark:bg-red-900 dark:text-red-100; }
    }
  </style>
</head>
