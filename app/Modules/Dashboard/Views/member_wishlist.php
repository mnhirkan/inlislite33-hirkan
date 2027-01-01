<?php
$reservasi_rows = is_array($reservasi_rows ?? null) ? $reservasi_rows : [];
$total_reservasi = count($reservasi_rows);

$chrome = [
	'active_menu'       => 'member/wishlist',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Wishlist',
	'pelanggaran_badge' => $total_pelanggaran ?? 0,
];
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Wishlist</h1>
      <p class="mt-1 text-sm text-gray-500">Bookmark koleksi favorit dan pantau status pemesanan buku Anda.</p>
    </div>

    <div data-tab-group class="space-y-5">
      <div class="grid grid-cols-2 gap-1 bg-gray-100 p-1 rounded-xl text-sm font-semibold text-gray-500">
        <button type="button" class="tab-btn is-active px-2 sm:px-4 py-2 rounded-lg whitespace-nowrap text-center" data-tab="bookmark">
          Bookmark
        </button>
        <button type="button" class="tab-btn px-2 sm:px-4 py-2 rounded-lg whitespace-nowrap text-center" data-tab="dipesan">
          Buku Dipesan <span class="opacity-70">(<?= number_format($total_reservasi) ?>)</span>
        </button>
      </div>

      <!-- Tab 1: Bookmark -->
      <section data-tab-panel="bookmark" class="space-y-4">
        <div id="wlGrid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4"></div>

        <div id="wlEmpty" class="hidden bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
          <i class="fa-regular fa-star block text-4xl text-orange-300 mb-3"></i>
          <p class="text-sm font-semibold text-gray-700">Wishlist masih kosong</p>
          <p class="mt-1 text-sm text-gray-500">Tekan tombol <b>Simpan ke Wishlist</b> pada halaman detail buku di OPAC.</p>
          <a href="<?= site_url('opac') ?>" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 text-sm font-semibold transition">
            <i class="fa-solid fa-magnifying-glass"></i> Cari Koleksi
          </a>
        </div>
      </section>

      <!-- Tab 2: Buku Dipesan -->
      <section data-tab-panel="dipesan" class="hidden">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Buku yang Sedang Anda Pesan</h2>
          </div>
          <?php if ($total_reservasi > 0): ?>
            <?php $reservasi_view = []; foreach ($reservasi_rows as $row) {
                $nonaktif = isset($row->active) && (int) $row->active === 0;
                $kedaluwarsa = ! empty($row->bookingExpired) && strtotime($row->bookingExpired) < time();
                if ($nonaktif) {
                    $status_text = 'Dibatalkan';
                    $status_cls  = 'bg-gray-100 border-gray-200 text-gray-500';
                } elseif ($kedaluwarsa) {
                    $status_text = 'Antrean Berakhir';
                    $status_cls  = 'bg-red-50 border-red-200 text-red-600';
                } else {
                    $status_text = 'Menunggu Tersedia';
                    $status_cls  = 'bg-orange-50 border-orange-200 text-orange-600';
                }
                $reservasi_view[] = (object) [
                    'title'    => trim((string) ($row->title ?? '-')),
                    'status'   => $status_text,
                    'status_cls' => $status_cls,
                    'tgl'      => ! empty($row->bookingDate) ? date('d/m/Y H:i', strtotime($row->bookingDate)) : '-',
                    'expired'  => ! empty($row->bookingExpired) ? date('d/m/Y H:i', strtotime($row->bookingExpired)) : '-',
                ];
            } ?>
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                  <tr>
                    <th class="px-5 py-3 text-left font-semibold">No.</th>
                    <th class="px-5 py-3 text-left font-semibold">Judul Buku</th>
                    <th class="px-5 py-3 text-left font-semibold">Tgl Pesan</th>
                    <th class="px-5 py-3 text-left font-semibold">Berlaku s/d</th>
                    <th class="px-5 py-3 text-center font-semibold">Status Antrean</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <?php foreach ($reservasi_view as $i => $row): ?>
                    <tr class="hover:bg-orange-50/40">
                      <td class="px-5 py-3 text-gray-400"><?= $i + 1 ?></td>
                      <td class="px-5 py-3 font-semibold text-gray-900"><?= esc($row->title) ?></td>
                      <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->tgl) ?></td>
                      <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->expired) ?></td>
                      <td class="px-5 py-3 text-center">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold uppercase <?= $row->status_cls ?>"><?= esc($row->status) ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="md:hidden divide-y divide-gray-100">
              <?php foreach ($reservasi_view as $row): ?>
                <article class="p-4 space-y-2">
                  <div class="flex items-start justify-between gap-3">
                    <p class="font-bold text-gray-900 leading-snug line-clamp-2 min-w-0 flex-1"><?= esc($row->title) ?></p>
                    <span class="shrink-0 inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase <?= $row->status_cls ?>"><?= esc($row->status) ?></span>
                  </div>
                  <div class="flex flex-wrap gap-x-5 gap-y-1.5 text-xs text-gray-500 pt-2 border-t border-dashed border-gray-100">
                    <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-calendar-check text-orange-500"></i>Tgl Pesan <span class="font-semibold text-gray-700"><?= esc($row->tgl) ?></span></span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-calendar-xmark text-orange-500"></i>Berlaku s/d <span class="font-semibold text-gray-700"><?= esc($row->expired) ?></span></span>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="p-6 text-sm text-gray-500 text-center">Anda belum memiliki buku yang dipesan. Coba lakukan pemesanan di halaman detail buku saat stok sedang dipinjam.</p>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </div>

<script>
(function () {
  var KEY = 'inlislite_wishlist';
  var grid = document.getElementById('wlGrid');
  var empty = document.getElementById('wlEmpty');

  function read() {
    try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; }
  }
  function write(list) { localStorage.setItem(KEY, JSON.stringify(list)); }
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }
  function render() {
    var list = read();
    grid.innerHTML = '';
    empty.classList.toggle('hidden', list.length > 0);
    grid.classList.toggle('hidden', list.length === 0);

    list.forEach(function (item, idx) {
      var cover = item.cover
        ? '<img src="' + esc(item.cover) + '" alt="' + esc(item.title) + '" class="w-full h-full object-cover" loading="lazy">'
        : '<i class="fa-solid fa-book-open text-2xl text-gray-400"></i>';

      var card = document.createElement('article');
      card.className = 'bg-white border border-[#dbe5ef] border-t-[3px] border-t-orange-500 rounded-[14px] p-3 shadow-sm flex flex-col hover:shadow-md transition';
      card.innerHTML =
        '<div class="w-full aspect-[2/3] rounded-lg overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center mb-3">' + cover + '</div>' +
        '<h3 class="text-sm font-bold text-gray-900 leading-snug line-clamp-2" title="' + esc(item.title) + '">' + esc(item.title) + '</h3>' +
        '<p class="mt-0.5 text-xs text-gray-500 truncate">' + esc(item.author || '-') + '</p>' +
        '<div class="mt-3 pt-3 border-t border-dashed border-gray-200 space-y-2">' +
          '<a href="' + esc(item.url || '<?= site_url('opac') ?>') + '" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 text-xs font-semibold transition">' +
            '<i class="fa-solid fa-bookmark"></i> Reservasi Sekarang' +
          '</a>' +
          '<button type="button" data-act="hapus" data-idx="' + idx + '" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-gray-100 hover:bg-red-50 text-gray-600 hover:text-red-600 px-3 py-2 text-xs font-semibold transition">' +
            '<i class="fa-solid fa-trash-can"></i> Hapus dari Bookmark' +
          '</button>' +
        '</div>';
      grid.appendChild(card);
    });
  }

  grid.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-act="hapus"]');
    if (!btn) return;
    var idx = parseInt(btn.getAttribute('data-idx'), 10);
    var list = read();
    list.splice(idx, 1);
    write(list);
    render();
  });

  render();
})();
</script>

<?= view('Dashboard\Views\_foot') ?>