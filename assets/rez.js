/* main.js: satu file untuk semua halaman (publik dan admin).
   Isi: tema gelap, accordion FAQ, modal hapus, login, prefill edit, dan masukan pelanggan.
   Setiap bagian hanya jalan kalau elemennya ada di halaman itu. */

if (window.tailwind) tailwind.config = { darkMode: 'class' };

/* Terapkan tema sebelum halaman digambar supaya tidak berkedip */
(function () {
  var simpan = null;
  try { simpan = localStorage.getItem('tema'); } catch (e) {}
  var gelap = simpan === 'gelap' || (simpan === null && matchMedia('(prefers-color-scheme: dark)').matches);
  document.documentElement.classList.toggle('dark', gelap);
})();

document.addEventListener('DOMContentLoaded', function () {
  var $ = function (id) { return document.getElementById(id); };
  function el(tag, kelas, teks) {
    var e = document.createElement(tag);
    if (kelas) e.className = kelas;
    if (teks) e.textContent = teks;
    return e;
  }

  /* 1. Tombol mode gelap */
  var tombol = $('tema');
  if (tombol) {
    var tampilTema = function () {
      var g = document.documentElement.classList.contains('dark');
      tombol.setAttribute('aria-pressed', String(g));
      tombol.textContent = g ? 'Mode terang' : 'Mode gelap';
    };
    tombol.addEventListener('click', function () {
      var g = document.documentElement.classList.toggle('dark');
      try { localStorage.setItem('tema', g ? 'gelap' : 'terang'); } catch (e) {}
      tampilTema();
    });
    tampilTema();
  }

  /* 2. Accordion FAQ: tombol membuka dan menutup panelnya */
  document.querySelectorAll('[data-accordion] button[aria-controls]').forEach(function (b) {
    b.addEventListener('click', function () {
      var buka = b.getAttribute('aria-expanded') === 'true';
      b.setAttribute('aria-expanded', String(!buka));
      $(b.getAttribute('aria-controls')).hidden = buka;
      var ikon = b.querySelector('[data-ikon]');
      if (ikon) ikon.classList.toggle('rotate-180', !buka);
    });
  });

  /* 3. Modal konfirmasi hapus (admin/produk.html) */
  var dlg = $('modal-hapus');
  if (dlg) {
    var baris = null, nama = '', info = $('status-hapus');
    document.querySelectorAll('[data-hapus]').forEach(function (b) {
      b.addEventListener('click', function () {
        baris = b.closest('tr');
        nama = b.dataset.hapus;
        $('modal-nama').textContent = nama;
        dlg.showModal();
      });
    });
    $('modal-batal').addEventListener('click', function () { dlg.close(); });
    $('modal-ya').addEventListener('click', function () {
      if (baris) baris.remove();
      baris = null;
      dlg.close();
      info.textContent = 'Produk "' + nama + '" berhasil dihapus.';
      info.focus();
    });
    /* klik di luar kotak modal (area gelap) menutupnya */
    dlg.addEventListener('click', function (e) {
      var r = dlg.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dlg.close();
    });
  }

  /* 4. Login simulasi (admin/login.html) */
  var fl = $('form-login');
  if (fl) fl.addEventListener('submit', function (e) { e.preventDefault(); location.href = 'dashboard.html'; });

  /* 5. Isi otomatis form edit dari ?id= (admin/edit-produk.html) */
  if (/edit-produk/.test(location.pathname)) {
    var D = {
      1: { nama: 'Coffee Buns', kategori: 'Roti manis', harga: 15000, status: 'aktif', deskripsi: 'Roti manis bertekstur kontras, memadukan kelembutan roti di dalam dengan kerenyahan lapisan kopi di luar.' },
      2: { nama: 'Kornet Coklat', kategori: 'Roti manis', harga: 22000, status: 'aktif', deskripsi: 'Roti manis bergaya Jepang berbentuk tanduk dengan isian krim atau selai cokelat.' },
      3: { nama: 'Croissant', kategori: 'Pastry', harga: 20000, status: 'menipis', deskripsi: 'Kue kering berlapis asal Prancis dengan bentuk bulan sabit.' },
      4: { nama: 'Cromboloni', kategori: 'Pastry', harga: 32000, status: 'aktif', deskripsi: 'Pastry bulat berlapis ala croissant dengan isian krim lumer.' },
      5: { nama: 'Pretzel', kategori: 'Pastry', harga: 24000, status: 'habis', deskripsi: 'Kue panggang khas Eropa dengan bentuk simpul tali.' }
    };
    var p = D[new URLSearchParams(location.search).get('id')] || D[1];
    Object.keys(p).forEach(function (k) { if ($(k)) $(k).value = p[k]; });
  }

  /* 6. Masukan pelanggan + rating (tentang.html) */
  var f = $('form-masukan');
  if (f) {
    var b = $('isi-masukan'), r = $('ringkasan'), tx = $('nilai-teks'), kunci = 'masukan-bulan-bakery', d = [];
    var N = { 5: 'Sangat baik', 4: 'Baik', 3: 'Cukup', 2: 'Kurang', 1: 'Buruk' };
    try { d = JSON.parse(localStorage.getItem(kunci)) || []; } catch (e) {}
    var bintang = function (n) {
      var w = el('span'); w.setAttribute('aria-hidden', 'true');
      w.appendChild(el('span', 'text-amber-600 dark:text-amber-400', '\u2605'.repeat(n)));
      w.appendChild(el('span', 'text-stone-500', '\u2606'.repeat(5 - n)));
      return w;
    };
    var teks = function () {
      var c = f.querySelector('input[name=nilai]:checked');
      tx.textContent = c ? c.value + ' - ' + N[c.value] : 'Belum dinilai';
    };
    var tampil = function () {
      b.textContent = ''; r.textContent = '';
      if (!d.length) {
        var kosong = el('tr'), sel = el('td', 'text-center', 'Belum ada masukan. Jadilah yang pertama.');
        sel.colSpan = 3; kosong.appendChild(sel); b.appendChild(kosong);
        r.textContent = 'Belum ada penilaian';
        return;
      }
      var rata = d.reduce(function (t, x) { return t + x.nilai; }, 0) / d.length;
      r.appendChild(el('span', 'text-3xl font-bold', rata.toFixed(1).replace('.', ',')));
      var bw = bintang(Math.round(rata)); bw.className = 'text-xl'; r.appendChild(bw);
      r.appendChild(el('span', 'text-sm', 'dari ' + d.length + ' masukan'));
      d.forEach(function (x) {
        var tr = el('tr'), th = el('th', '', x.nama); th.scope = 'row'; tr.appendChild(th);
        var c1 = el('td'); c1.appendChild(bintang(x.nilai)); c1.appendChild(el('span', 'ml-1', x.nilai + '/5')); tr.appendChild(c1);
        tr.appendChild(el('td', '', x.pesan)); b.appendChild(tr);
      });
    };
    f.addEventListener('change', teks);
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      d.unshift({ nama: f.nama.value.trim(), nilai: +f.nilai.value, pesan: f.pesan.value.trim() });
      d = d.slice(0, 20);
      try { localStorage.setItem(kunci, JSON.stringify(d)); } catch (err) {}
      f.reset(); teks(); tampil();
    });
    tampil();
  }
});