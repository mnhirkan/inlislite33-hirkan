<?php
$chrome = [
	'active_menu'       => '',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Pencarian Buku',
	'pelanggaran_badge' => $pelanggaran_badge ?? 0,
];
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">

    <div class="flex items-start gap-3">
      <button type="button" onclick="if(history.length > 1){history.back()}else{location.href='<?= site_url('dashboard') ?>'}"
              aria-label="Kembali" class="shrink-0 w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:bg-orange-50 hover:text-orange-600 flex items-center justify-center transition shadow-sm">
        <i class="fa-solid fa-arrow-left"></i>
      </button>
      <div class="min-w-0 flex-1">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">Pencarian Buku</h1>
        <p class="mt-1 text-sm text-gray-500">Ketik judul, pengarang, atau penerbit. Hasil pencarian cepat koleksi perpustakaan.</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
        <input id="pencarianInput" type="search" autocomplete="off" placeholder="Cari koleksi buku..."
               aria-label="Pencarian koleksi"
               data-endpoint="<?= site_url('member/quick-search') ?>"
               data-limit="24"
               data-opac="<?= site_url('opac') ?>"
               class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:bg-white transition">
      </div>
      <p class="mt-3 text-xs text-gray-400">
        <i class="fa-solid fa-lightbulb mr-1 text-orange-400"></i>Ketik minimal 3 karakter. Tekan Enter untuk mencari.
      </p>
    </div>

    <div id="pencarianCount" class="hidden text-sm text-gray-500">
      Menampilkan <span class="font-semibold text-gray-900"></span> koleksi.
    </div>

    <div id="pencarianResults" class="space-y-2.5"></div>

    <div id="pencarianHint" class="bg-white rounded-2xl border border-dashed border-gray-200 px-6 py-10 text-center">
      <i class="fa-solid fa-magnifying-glass block text-3xl text-gray-300 mb-3"></i>
      <p class="text-sm text-gray-500">Temukan koleksi buku yang tersedia di perpustakaan.</p>
    </div>

    <div id="pencarianEmpty" class="hidden bg-white rounded-2xl border border-dashed border-gray-200 px-6 py-10 text-center">
      <i class="fa-regular fa-face-frown block text-3xl text-gray-300 mb-3"></i>
      <p class="text-sm text-gray-500">Tidak ada koleksi yang cocok dengan kata kunci tersebut.</p>
    </div>

    <a id="pencarianAll" href="<?= site_url('opac') ?>"
       class="hidden items-center justify-between gap-2 px-5 py-3.5 bg-white rounded-2xl border border-gray-100 hover:bg-orange-50 text-sm font-semibold text-orange-600 transition">
      <span>Lihat semua hasil di OPAC</span>
      <i class="fa-solid fa-arrow-right"></i>
    </a>

  </div>

<script>
(function () {
  var input = document.getElementById('pencarianInput');
  if (!input) return;
  var resultsEl = document.getElementById('pencarianResults');
  var countEl = document.getElementById('pencarianCount');
  var hintEl = document.getElementById('pencarianHint');
  var emptyEl = document.getElementById('pencarianEmpty');
  var allEl = document.getElementById('pencarianAll');
  var endpoint = input.getAttribute('data-endpoint') || '';
  var limit = input.getAttribute('data-limit') || '4';
  var opacBase = input.getAttribute('data-opac') || '';
  var timer = null;
  var lastQuery = '';
  var activeReq = null;
  var minChars = 3;

  var escapeHtml = function (value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
    });
  };
  var opacUrl = function (q) {
    return opacBase + '?search=' + encodeURIComponent(q) + '&search_by=';
  };

  var render = function (data, q) {
    var items = (data && data.results) ? data.results : [];
    allEl.setAttribute('href', opacUrl(q));
    allEl.classList.add('flex');
    allEl.classList.remove('hidden');

    if (data && data.total > 0) {
      countEl.classList.remove('hidden');
      countEl.querySelector('span').textContent = String(data.total);
    } else {
      countEl.classList.add('hidden');
    }

    if (!items.length) {
      resultsEl.innerHTML = '';
      hintEl.classList.add('hidden');
      emptyEl.classList.remove('hidden');
      return;
    }
    emptyEl.classList.add('hidden');
    hintEl.classList.add('hidden');
    resultsEl.innerHTML = items.map(function (book, i) {
      var cover = book.cover_url
        ? '<img src="' + escapeHtml(book.cover_url) + '" alt="' + escapeHtml(book.title) + '" class="w-14 h-20 object-cover rounded-lg bg-gray-100 shadow-sm shrink-0" loading="lazy">'
        : '<span class="w-14 h-20 rounded-lg bg-gradient-to-br from-orange-50 to-orange-100 text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-book-open text-xl"></i></span>';
      var badge = book.available > 0
        ? '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600"><i class="fa-solid fa-circle text-[6px]"></i>Tersedia' + (book.available > 1 ? ' (' + book.available + ' eksemplar)' : '') + '</span>'
        : '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-red-500"><i class="fa-solid fa-circle text-[6px]"></i>Sedang Dipinjam</span>';
      var sub = [book.author || '', book.publisher || '', book.year ? String(book.year) : ''].filter(Boolean).join(' \u00b7 ') || '-';
      return '<a href="' + escapeHtml(book.detail_url) + '" class="flex items-center gap-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-4 hover:border-orange-200 hover:shadow-md transition">'
        + cover
        + '<span class="min-w-0 flex-1">'
        + '<span class="block text-[15px] font-bold text-gray-900 leading-snug line-clamp-2 hover:text-orange-600 transition" title="' + escapeHtml(book.title) + '">' + escapeHtml(book.title) + '</span>'
        + '<span class="mt-0.5 block text-xs text-gray-500 truncate">' + escapeHtml(sub) + '</span>'
        + '<span class="mt-2 block">' + badge + '</span>'
        + '</span>'
        + '<span class="shrink-0 w-8 h-8 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center"><i class="fa-solid fa-chevron-right text-xs"></i></span>'
        + '</a>';
    }).join('');
  };

  var doSearch = function (q) {
    lastQuery = q;
    if (activeReq && activeReq.abort) activeReq.abort();
    activeReq = new AbortController();
    resultsEl.innerHTML = '<div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-4 py-8 text-center text-sm text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-1"></i>Mencari koleksi...</div>';
    fetch(endpoint + '?q=' + encodeURIComponent(q) + '&limit=' + encodeURIComponent(limit), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      signal: activeReq.signal
    }).then(function (res) {
      return res.json();
    }).then(function (data) {
      if (q !== lastQuery) return;
      render(data, q);
    }).catch(function (err) {
      if (err && err.name === 'AbortError') return;
      render(null, q);
    });
  };

  input.addEventListener('input', function () {
    var q = input.value.trim();
    allEl.classList.add('flex');
    allEl.classList.remove('hidden');
    allEl.setAttribute('href', opacUrl(q));
    clearTimeout(timer);
    countEl.classList.add('hidden');
    emptyEl.classList.add('hidden');
    hintEl.classList.remove('hidden');
    if (q.length < minChars) {
      resultsEl.innerHTML = '';
      return;
    }
    hintEl.classList.add('hidden');
    timer = setTimeout(function () { doSearch(q); }, 250);
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      var q = input.value.trim();
      if (q.length >= minChars) doSearch(q);
    }
  });

  window.setTimeout(function () { input.focus(); }, 60);
})();
</script>

<?= view('Dashboard\Views\_foot') ?>