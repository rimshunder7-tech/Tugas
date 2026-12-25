/* main.js: satu file untuk semua halaman (publik dan admin).
   Isi: tema gelap, menu mobile, accordion eksklusif, tab, modal hapus, login, prefill edit, dan masukan pelanggan.
   Setiap bagian hanya jalan kalau elemennya ada di halaman itu. */

if (window.tailwind) tailwind.config = { darkMode: 'class', theme: { extend: { colors: { brand: {"50": "#fffbeb", "100": "#fef3c7", "200": "#fde68a", "300": "#fcd34d", "400": "#fbbf24", "500": "#f59e0b", "600": "#d97706", "700": "#b45309", "800": "#92400e", "900": "#78350f"} } } } };

/* Helper penyimpanan: aman kalau localStorage diblokir */
function baca(kunci, cadangan) {
  try { var v = localStorage.getItem(kunci); return v === null ? cadangan : v; } catch (e) { return cadangan; }
}
function tulis(kunci, nilai) {
  try { localStorage.setItem(kunci, nilai); } catch (e) {}
}

/* Terapkan tema sebelum halaman digambar supaya tidak berkedip */
(function () {
  var simpan = baca('tema', null);
  var gelap = simpan === 'gelap' || (simpan === null && matchMedia('(prefers-color-scheme: dark)').matches);
  document.documentElement.classList.toggle('dark', gelap);
})();

/* Helper DOM */
function $(id) { return document.getElementById(id); }
function semua(selektor, akar) { return Array.from((akar || document).querySelectorAll(selektor)); }
function el(tag, kelas, teks) {
  var e = document.createElement(tag);
  if (kelas) e.className = kelas;
  if (teks) e.textContent = teks;
  return e;
}
/* Sinkronkan tombol pembuka (aria-expanded) dengan panelnya */
function aturBuka(tombol, buka) {
  var panel = $(tombol.getAttribute('aria-controls'));
  tombol.setAttribute('aria-expanded', String(buka));
  panel.classList.toggle('hidden', !buka);
  panel.hidden = false;
  var ikon = tombol.querySelector('[data-ikon]');
  if (ikon) ikon.classList.toggle('rotate-180', buka);
}
function terbuka(tombol) { return tombol.getAttribute('aria-expanded') === 'true'; }

function initTema() {
  var tombol = $('tema');
  if (!tombol) return;
  function tampil() {
    var g = document.documentElement.classList.contains('dark');
    tombol.setAttribute('aria-pressed', String(g));
    tombol.textContent = g ? 'Mode terang' : 'Mode gelap';
  }
  tombol.addEventListener('click', function () {
    var g = document.documentElement.classList.toggle('dark');
    tulis('tema', g ? 'gelap' : 'terang');
    tampil();
  });
  tampil();
}

function initMenu() {
  var tombol = $('menu-btn');
  if (!tombol) return;
  tombol.addEventListener('click', function () { aturBuka(tombol, !terbuka(tombol)); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && terbuka(tombol)) { aturBuka(tombol, false); tombol.focus(); }
  });
}

/* Accordion eksklusif: hanya satu panel terbuka */
function initAccordion() {
  semua('[data-accordion]').forEach(function (grup) {
    var daftar = semua('button[aria-controls]', grup);
    daftar.forEach(function (b) {
      b.addEventListener('click', function () {
        var buka = !terbuka(b);
        daftar.forEach(function (x) { aturBuka(x, x === b && buka); });
      });
    });
  });
}

/* Tab: klik, panah kiri/kanan, Home, End */
function initTab() {
  semua('[data-tab]').forEach(function (grup) {
    var tabs = semua('[role=tab]', grup);
    function pilih(t) {
      tabs.forEach(function (x) {
        var aktif = x === t;
        x.setAttribute('aria-selected', String(aktif));
        x.tabIndex = aktif ? 0 : -1;
        $(x.getAttribute('aria-controls')).hidden = !aktif;
      });
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { pilih(t); });
      t.addEventListener('keydown', function (e) {
        var n = tabs.length;
        var k = { ArrowRight: (i + 1) % n, ArrowLeft: (i + n - 1) % n, Home: 0, End: n - 1 }[e.key];
        if (k === undefined) return;
        e.preventDefault(); pilih(tabs[k]); tabs[k].focus();
      });
    });
  });
}

function initModalHapus() {
  var dlg = $('modal-hapus');
  if (!dlg) return;
    var baris = null, nama = '', info = $('status-hapus');
    semua('[data-hapus]').forEach(function (b) {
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

function initLogin() {
  var fl = $('form-login');
  if (fl) fl.addEventListener('submit', function (e) { e.preventDefault(); location.href = 'dashboard.php'; });
}

/* Kartu sudah dibuat PHP, JS cuma menyaring dan mengurutkan */
function initKatalog() {
  var daftar = $('daftar-produk');
  if (!daftar) return;
  var cari = $('cari'), filter = $('filter'), urut = $('urut'), status = $('status-katalog');
  var asli = semua('article', daftar);
  function render() {
    var kata = cari.value.trim().toLowerCase();
    var urutan = asli.slice();
    if (urut.value) urutan.sort(function (x, y) {
      var selisih = x.dataset.harga - y.dataset.harga;
      return urut.value === 'naik' ? selisih : -selisih;
    });
    var jumlah = 0;
    urutan.forEach(function (k) {
      var cocok = k.dataset.teks.includes(kata) && (!filter.value || k.dataset.kategori === filter.value);
      k.hidden = !cocok;
      if (cocok) jumlah++;
      daftar.appendChild(k);
    });
    status.textContent = jumlah ? 'Menampilkan ' + jumlah + ' produk' : 'Produk tidak ditemukan. Coba kata atau kategori lain.';
  }
  cari.addEventListener('input', render);
  filter.addEventListener('change', function () {
    /* kalau halaman sedang difilter dari URL, minta ulang ke server */
    if (new URLSearchParams(location.search).get('kategori')) {
      location.href = 'katalog.php' + (filter.value ? '?kategori=' + encodeURIComponent(filter.value) : '');
    } else {
      render();
    }
  });
  urut.addEventListener('change', render);
  render();
}

function initMasukan() {
  var f = $('form-masukan');
  if (!f) return;
    var b = $('isi-masukan'), r = $('ringkasan'), tx = $('nilai-teks'), kunci = 'masukan-bulan-bakery', d = [];
    var N = { 5: 'Sangat baik', 4: 'Baik', 3: 'Cukup', 2: 'Kurang', 1: 'Buruk' };
    try { d = JSON.parse(baca(kunci, '[]')); } catch (e) {}
    /* buang data rusak supaya tidak memicu error */
    d = Array.isArray(d) ? d.filter(function (x) { return x && N[x.nilai]; }) : [];
    var bintang = function (n) {
      var w = el('span'); w.setAttribute('aria-hidden', 'true');
      w.appendChild(el('span', 'text-brand-600 dark:text-brand-400', '\u2605'.repeat(n)));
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
      tulis(kunci, JSON.stringify(d));
      f.reset(); teks(); tampil();
    });
    tampil();
}

/* Fitur tambahan: tombol "Kembali ke atas", muncul setelah scroll lebih dari 300px */
function initKeAtas() {
  var tombol = el('button', 'hidden fixed bottom-4 right-4 z-40 h-12 w-12 rounded-full bg-brand-700 text-xl font-bold text-white shadow-lg hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700', '\u2191');
  tombol.type = 'button';
  tombol.setAttribute('aria-label', 'Kembali ke atas');
  document.body.appendChild(tombol);

  function periksa() { tombol.classList.toggle('hidden', window.scrollY <= 300); }
  window.addEventListener('scroll', periksa, { passive: true });
  periksa();

  tombol.addEventListener('click', function () {
    /* hormati pengguna yang mematikan animasi di perangkatnya */
    var tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: tenang ? 'auto' : 'smooth' });
  });
}

/* Fitur tambahan: tombol "Salin nomor telepon". Pasang dengan <button data-salin="0812-3456-7890"> */
function initSalin() {
  var tombol = semua('[data-salin]');
  if (!tombol.length) return;
  var status = el('p', 'sr-only');
  status.setAttribute('role', 'status');
  document.body.appendChild(status);

  function salin(teks) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(teks);
    /* cadangan untuk halaman non-HTTPS atau browser lama */
    return new Promise(function (ok, gagal) {
      var t = document.createElement('textarea');
      t.value = teks; t.setAttribute('readonly', '');
      t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      var berhasil = false;
      try { berhasil = document.execCommand('copy'); } catch (e) {}
      t.remove();
      berhasil ? ok() : gagal();
    });
  }

  tombol.forEach(function (b) {
    var awal = b.textContent, timer;
    b.addEventListener('click', function () {
      salin(b.dataset.salin).then(function () {
        b.textContent = 'Tersalin!';
        status.textContent = 'Nomor ' + b.dataset.salin + ' tersalin ke papan klip.';
      }).catch(function () {
        b.textContent = 'Gagal menyalin';
        status.textContent = 'Gagal menyalin nomor.';
      }).then(function () {
        clearTimeout(timer);
        timer = setTimeout(function () { b.textContent = awal; }, 2000);
      });
    });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  [initTema, initMenu, initAccordion, initTab, initModalHapus, initLogin, initKatalog, initMasukan, initKeAtas, initSalin]
    .forEach(function (init) { init(); });
});