<?php
$catalog           = $catalog ?? [];
$roweksemplar      = $roweksemplar ?? [];
$roweksemplar_drm  = $roweksemplar_drm ?? [];
$member_active_loan_collections = $member_active_loan_collections ?? [];

$n_fisik = count($roweksemplar);
$n_drm   = count($roweksemplar_drm);

$tersedia = 0;
foreach ($roweksemplar as $eks) {
    if (preg_match('/^tersedia/i', (string) ($eks->StatusName ?? '')) === 1) {
        $tersedia++;
    }
}

$coverUrl = '';
if (! empty($catalog['CoverURL'])) {
    $coverUrl = filter_var($catalog['CoverURL'], FILTER_VALIDATE_URL)
        ? $catalog['CoverURL']
        : base_url('uploads/katalog/' . $catalog['CoverURL']);
}
$subjects     = array_values(array_filter(array_map('trim', explode(';', (string) ($catalog['Subject'] ?? '')))));
$firstSubject = $subjects[0] ?? '';
$authorFirst  = trim(explode(',', (string) ($catalog['Author'] ?? ''))[0]);

$techItems = array_values(array_filter([
    ['file-lines', 'Deskripsi fisik', $catalog['PhysicalDescription'] ?? '', false],
    ['barcode', 'ISBN', $catalog['ISBN'] ?? '', true],
    ['hashtag', 'Nomor panggil', $catalog['CallNumber'] ?? '', true],
    ['id-badge', 'Control number', $catalog['ControlNumber'] ?? '', true],
    ['database', 'BIB ID', $catalog['BIBID'] ?? '', true],
], static fn ($item) => $item[2] !== '' && $item[2] !== null));

$chrome = [
    'active_menu'       => '',
    'anggota'           => $anggota ?? null,
    'user'              => $user ?? null,
    'member'            => $member ?? null,
    'logo'              => $logo ?? '',
    'title'             => $title ?? 'Detail Buku',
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
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">Detail Buku</h1>
        <p class="mt-1 text-sm text-gray-500">Informasi bibliografi dan ketersediaan koleksi.</p>
      </div>
      <span class="shrink-0 rounded-full bg-orange-50 border border-orange-200 text-orange-700 px-3 py-1 text-xs font-bold whitespace-nowrap">ID <?= (int) ($catalog['ID'] ?? 0) ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

      <!-- Kolom utama -->
      <div class="order-last lg:col-span-2 lg:order-1 space-y-6">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
            <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center"><i class="fa-solid fa-book"></i></span>
            <h2 class="text-base font-bold text-gray-900">Informasi Buku</h2>
          </div>
          <div class="p-5">
            <h3 class="text-lg sm:text-xl font-bold text-gray-900 leading-snug"><?= esc($catalog['Title'] ?? 'Tanpa Judul') ?></h3>
            <?php if (! empty($catalog['Edition'])): ?>
              <p class="mt-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Edisi: <?= esc($catalog['Edition']) ?></p>
            <?php endif; ?>

            <dl class="mt-4 divide-y divide-dashed divide-gray-200 text-sm">
              <div class="flex items-start justify-between gap-3 py-2.5">
                <dt class="text-gray-500 shrink-0"><i class="fa-solid fa-user w-5 text-center text-orange-500 mr-1"></i>Pengarang</dt>
                <dd class="font-semibold text-gray-900 text-right"><?= esc($catalog['Author'] ?? '') !== '' ? esc($catalog['Author']) : '—' ?></dd>
              </div>
              <div class="flex items-start justify-between gap-3 py-2.5">
                <dt class="text-gray-500 shrink-0"><i class="fa-solid fa-building w-5 text-center text-orange-500 mr-1"></i>Penerbit</dt>
                <dd class="font-semibold text-gray-900 text-right"><?= esc($catalog['Publisher'] ?? '') !== '' ? esc($catalog['Publisher']) : '—' ?></dd>
              </div>
              <?php if (! empty($catalog['PublishLocation'])): ?>
              <div class="flex items-start justify-between gap-3 py-2.5">
                <dt class="text-gray-500 shrink-0"><i class="fa-solid fa-location-dot w-5 text-center text-orange-500 mr-1"></i>Tempat terbit</dt>
                <dd class="font-semibold text-gray-900 text-right"><?= esc($catalog['PublishLocation']) ?></dd>
              </div>
              <?php endif; ?>
              <div class="flex items-start justify-between gap-3 py-2.5">
                <dt class="text-gray-500 shrink-0"><i class="fa-solid fa-calendar-days w-5 text-center text-orange-500 mr-1"></i>Tahun terbit</dt>
                <dd class="font-semibold text-gray-900 text-right"><?= esc($catalog['PublishYear'] ?? '') !== '' ? esc($catalog['PublishYear']) : '—' ?></dd>
              </div>
              <?php if (! empty($catalog['Languages'])): ?>
              <div class="flex items-start justify-between gap-3 py-2.5">
                <dt class="text-gray-500 shrink-0"><i class="fa-solid fa-language w-5 text-center text-orange-500 mr-1"></i>Bahasa</dt>
                <dd class="font-semibold text-gray-900 text-right"><?= esc($catalog['Languages']) ?></dd>
              </div>
              <?php endif; ?>
            </dl>

            <?php if ($subjects): ?>
              <div class="mt-4">
                <p class="text-xs font-bold text-gray-900 uppercase tracking-wide">Subjek</p>
                <div class="mt-2 flex flex-wrap gap-1.5">
                  <?php foreach ($subjects as $subject): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 border border-orange-200 px-3 py-1 text-xs font-semibold text-orange-700">
                      <i class="fa-solid fa-tag"></i><?= esc($subject) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($techItems): ?>
              <div class="mt-4">
                <p class="text-xs font-bold text-gray-900 uppercase tracking-wide">Informasi Teknis</p>
                <dl class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                  <?php foreach ($techItems as [$icon, $label, $value, $mono]): ?>
                    <div class="rounded-lg bg-gray-50 border border-gray-100 px-3 py-2.5">
                      <dt class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fa-solid fa-<?= $icon ?> text-orange-500"></i><?= $label ?>
                      </dt>
                      <dd class="mt-0.5 font-semibold text-gray-800<?= $mono ? ' font-mono text-xs' : '' ?>"><?= esc($value) ?></dd>
                    </div>
                  <?php endforeach; ?>
                </dl>
              </div>
            <?php endif; ?>

            <?php if (! empty($catalog['Note'])): ?>
              <div class="mt-4">
                <p class="text-xs font-bold text-gray-900 uppercase tracking-wide">Catatan</p>
                <div class="mt-2 text-sm text-gray-700 leading-relaxed bg-amber-50 border border-amber-100 rounded-xl px-4 py-3"><?= nl2br(esc($catalog['Note'])) ?></div>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($n_fisik || $n_drm): ?>
          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
              <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center"><i class="fa-solid fa-bookmark"></i></span>
              <div>
                <h2 class="text-base font-bold text-gray-900">Eksemplar</h2>
                <p class="text-xs text-gray-500">Ketersediaan fisik dan digital koleksi.</p>
              </div>
            </div>

            <?php if ($n_fisik): ?>
              <div class="px-5 py-4">
                <p class="text-xs font-bold text-gray-900 uppercase tracking-wide mb-3">Eksemplar Fisik (<?= $n_fisik ?>)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <?php foreach ($roweksemplar as $eks):
                      $statusName = (string) ($eks->StatusName ?? '');
                      $isAvail    = preg_match('/^tersedia/i', $statusName) === 1;
                      $statusCls  = $isAvail ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-600';
                  ?>
                    <article class="rounded-xl border border-gray-100 bg-gray-50/60 p-4">
                      <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                          <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Nomor Barcode</p>
                          <p class="font-mono text-sm font-bold text-gray-800 truncate"><?= esc($eks->NomorBarcode) ?></p>
                        </div>
                        <span class="shrink-0 inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase <?= $statusCls ?>"><?= esc($statusName !== '' ? $statusName : '—') ?></span>
                      </div>
                      <dl class="mt-3 space-y-1.5 text-xs text-gray-600">
                        <div class="flex justify-between gap-2"><dt class="text-gray-400">Nomor panggil</dt><dd class="font-semibold text-gray-700 text-right"><?= esc($eks->CallNumber ?? '—') ?></dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-400">Lokasi</dt><dd class="font-semibold text-gray-700 text-right"><?= esc($eks->LocationName ?? '—') ?></dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-400">Aturan</dt><dd class="font-semibold text-gray-700 text-right"><?= esc($eks->RuleName ?? '—') ?></dd></div>
                      </dl>
                    </article>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($n_drm): ?>
              <div class="px-5 py-4 border-t border-gray-100">
                <p class="text-xs font-bold text-gray-900 uppercase tracking-wide mb-3">Eksemplar Digital (<?= $n_drm ?>)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <?php foreach ($roweksemplar_drm as $eksd):
                      $statusName = (string) ($eksd->StatusName ?? '');
                      $isAvail    = preg_match('/^tersedia/i', $statusName) === 1;
                      $statusCls  = $isAvail ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-600';
                      $canRead    = $statusName !== '' && ((int) ($eksd->Status_id ?? 0) === 1 || in_array($eksd->CollectionID ?? 0, $member_active_loan_collections, true));
                  ?>
                    <article class="rounded-xl border border-gray-100 bg-gray-50/60 p-4">
                      <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                          <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Nomor Barcode</p>
                          <p class="font-mono text-sm font-bold text-gray-800 truncate"><?= esc($eksd->NomorBarcode) ?></p>
                        </div>
                        <span class="shrink-0 inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase <?= $statusCls ?>"><?= esc($statusName !== '' ? $statusName : '—') ?></span>
                      </div>
                      <div class="mt-3">
                        <?php if ($canRead): ?>
                          <a href="<?= base_url('opac/baca-digital/' . (int) ($catalog['ID'] ?? 0)) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 text-xs font-bold transition">
                            <i class="fa-solid fa-file-pdf"></i>Baca PDF
                          </a>
                        <?php else: ?>
                          <span class="inline-flex items-center gap-2 rounded-lg bg-gray-100 text-gray-400 px-3 py-2 text-xs font-bold cursor-not-allowed">
                            <i class="fa-solid fa-lock"></i>Sedang Dipinjam
                          </span>
                        <?php endif; ?>
                      </div>
                    </article>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

          </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar: cover + aksi (di atas pada mobile, kanan pada desktop) -->
      <aside class="order-first lg:col-span-1 lg:order-2 space-y-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 lg:sticky lg:top-24">
          <div class="w-full aspect-[2/3] rounded-xl overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
            <?php if ($coverUrl !== ''): ?>
              <img src="<?= esc($coverUrl) ?>" alt="<?= esc($catalog['Title'] ?? '') ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-cover.webp') ?>'">
            <?php else: ?>
              <i class="fa-solid fa-book-open text-4xl text-orange-300"></i>
            <?php endif; ?>
          </div>

          <?php if (! empty($member_pesanan)): ?>
            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
              <i class="fa-solid fa-circle-info mr-1"></i>Anda sudah memesan buku ini (status:
              <span class="font-bold"><?= esc(pemesanan_status_label($member_pesanan->bookingStatus ?? 'Proses')) ?></span>).
              <a href="<?= site_url('member/reservasi') ?>" class="font-bold underline">Lihat pesanan</a>
            </div>
          <?php else: ?>
            <?= form_open(site_url('member/pesan-buku'), 'class="mt-4"') ?>
              <input type="hidden" name="catalog_id" value="<?= (int) ($catalog['ID'] ?? 0) ?>">
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 text-sm font-bold transition">
                <i class="fa-solid fa-cart-plus"></i><span>Pesan Buku</span>
              </button>
            <?= form_close() ?>
          <?php endif; ?>

          <div class="mt-4 flex items-center justify-between gap-3">
            <span class="text-sm font-semibold text-gray-500">Ketersediaan</span>
            <?php if ($tersedia > 0): ?>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 border border-green-200 text-green-700 px-3 py-1 text-xs font-bold">
                <i class="fa-solid fa-circle text-[7px]"></i>Tersedia<span class="font-semibold">(<?= $tersedia ?> eksemplar)</span>
              </span>
            <?php else: ?>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 border border-red-200 text-red-600 px-3 py-1 text-xs font-bold">
                <i class="fa-solid fa-circle text-[7px]"></i>Sedang Dipinjam
              </span>
            <?php endif; ?>
          </div>

          <div class="mt-4 space-y-2.5">
            <button type="button" id="btnWishlist"
                    data-id="<?= (int) ($catalog['ID'] ?? 0) ?>"
                    data-title="<?= esc($catalog['Title'] ?? '') ?>"
                    data-author="<?= esc($catalog['Author'] ?? '') ?>"
                    data-cover="<?= esc($coverUrl ?? '') ?>"
                    data-url="<?= site_url('member/buku/' . (int) ($catalog['ID'] ?? 0)) ?>"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 text-sm font-bold transition">
              <i class="fa-regular fa-star"></i><span>Simpan ke Bookmark</span>
            </button>
            <a href="<?= site_url('opac/detail/' . (int) ($catalog['ID'] ?? 0)) ?>" target="_blank" rel="noopener"
               class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 text-sm font-bold transition">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka di OPAC
            </a>
            <?php if ($tersedia === 0): ?>
              <p class="text-xs text-gray-500 leading-relaxed text-center">Semua eksemplar sedang dipinjam. Silakan cek kembali di lain waktu.</p>
            <?php else: ?>
              <p class="text-xs text-gray-500 leading-relaxed text-center">Koleksi tersedia — hubungi layanan sirkulasi perpustakaan untuk peminjaman.</p>
            <?php endif; ?>
          </div>
        </div>
      </aside>
    </div>
  </div>

<script>
(function () {
  var KEY = 'inlislite_wishlist';
  var btn = document.getElementById('btnWishlist');
  if (!btn) return;
  function read() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
  function write(list) { localStorage.setItem(KEY, JSON.stringify(list)); }
  function index() {
    var id = btn.getAttribute('data-id'), found = -1;
    read().forEach(function (x, i) { if (String(x.id) === String(id)) found = i; });
    return found;
  }
  function paint() {
    var saved = index() >= 0;
    btn.querySelector('span').textContent = saved ? 'Tersimpan di Bookmark' : 'Simpan ke Bookmark';
    btn.querySelector('i').className = saved ? 'fa-solid fa-star' : 'fa-regular fa-star';
    btn.classList.toggle('is-saved', saved);
  }
  btn.addEventListener('click', function () {
    var list = read(), i = index();
    if (i >= 0) {
      list.splice(i, 1);
    } else {
      list.unshift({
        id: btn.getAttribute('data-id'),
        title: btn.getAttribute('data-title'),
        author: btn.getAttribute('data-author'),
        cover: btn.getAttribute('data-cover'),
        url: btn.getAttribute('data-url')
      });
    }
    write(list);
    paint();
  });
  paint();
})();
</script>

<style>
  #btnWishlist.is-saved { background: #0e9f6e; }
</style>

<?= view('Dashboard\Views\_foot') ?>