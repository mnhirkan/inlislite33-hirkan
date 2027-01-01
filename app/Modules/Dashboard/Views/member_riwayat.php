<?php
$riwayat_rows = is_array($riwayat_rows ?? null) ? $riwayat_rows : [];
$reservasi_rows = is_array($reservasi_rows ?? null) ? $reservasi_rows : [];
$list = $daftar_peminjaman_aktif ?? [];
$total_riwayat = count($riwayat_rows);
$total_reservasi = count($reservasi_rows);

$chrome = [
	'active_menu'       => 'member/riwayat',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Riwayat',
	'pelanggaran_badge' => $total_pelanggaran ?? 0,
];
$pesan = function_exists('get_message') ? get_message('toastr_msg') : '';
$tipe_pesan = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">

    <div>
      <h1 class="text-2xl font-bold text-gray-900">Riwayat</h1>
      <p class="mt-1 text-sm text-gray-500">Semua urusan sirkulasi Anda dalam satu halaman: peminjaman aktif dan riwayat peminjaman.</p>
    </div>

    <?php if ($pesan): ?>
      <div class="rounded-xl border px-4 py-3 text-sm font-semibold <?= $tipe_pesan === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
        <i class="fa-solid <?= $tipe_pesan === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mr-1"></i><?= esc($pesan) ?>
      </div>
    <?php endif; ?>

    <div data-tab-group class="space-y-5">
      <div class="grid grid-cols-2 gap-1 bg-gray-100 p-1 rounded-xl text-sm font-semibold text-gray-500">
        <button type="button" class="tab-btn is-active px-2 sm:px-4 py-2 rounded-lg whitespace-nowrap text-center" data-tab="pinjam">
          Dipinjam <span class="opacity-70">(<?= count($list) ?>)</span>
        </button>
        <button type="button" class="tab-btn px-2 sm:px-4 py-2 rounded-lg whitespace-nowrap text-center" data-tab="riwayat">
          Riwayat <span class="opacity-70">(<?= number_format($total_riwayat) ?>)</span>
        </button>
      </div>

      <!-- Tab 1: Sedang Dipinjam -->
      <section data-tab-panel="pinjam">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Buku yang Sedang Anda Bawa</h2>
          </div>
          <?= view('Dashboard\Views\_card_pinjam', ['list' => $list]) ?>
        </div>
      </section>

      <!-- Tab 2: Riwayat Peminjaman -->
      <section data-tab-panel="riwayat" class="hidden">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Seluruh Peminjaman Anda</h2>
          </div>
          <?php if ($total_riwayat > 0): ?>
            <?php $riwayat_view = []; foreach ($riwayat_rows as $row) {
                $judul = trim((string) ($row->title ?? '-'));
                $peng  = trim((string) ($row->publisher ?? '-'));
                if ($judul !== '' && $peng !== '' && mb_stripos($judul, ' / ' . $peng) !== false) {
                    $judul = trim(mb_substr($judul, 0, mb_stripos($judul, ' / ' . $peng)));
                }
                $riwayat_view[] = (object) [
                    'judul'        => $judul,
                    'peng'         => $peng,
                    'dipinjam'     => ! empty($row->LoanStatus) && $row->LoanStatus === 'Return' ? false : true,
                    'late'         => (int) ($row->LateDays ?? 0),
                    'tgl_pinjam'   => ! empty($row->LoanDate) ? date('d/m/Y', strtotime($row->LoanDate)) : '-',
                    'jatuh_tempo'  => ! empty($row->DueDate) ? date('d/m/Y', strtotime($row->DueDate)) : '-',
                    'dikembalikan' => ! empty($row->ActualReturn) ? date('d/m/Y', strtotime($row->ActualReturn)) : '-',
                ];
            } ?>
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                  <tr>
                    <th class="px-5 py-3 text-left font-semibold">No.</th>
                    <th class="px-5 py-3 text-left font-semibold">Judul Buku</th>
                    <th class="px-5 py-3 text-left font-semibold">Tgl Pinjam</th>
                    <th class="px-5 py-3 text-left font-semibold">Jatuh Tempo</th>
                    <th class="px-5 py-3 text-left font-semibold">Dikembalikan</th>
                    <th class="px-5 py-3 text-center font-semibold">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <?php foreach ($riwayat_view as $i => $row): ?>
                    <tr class="hover:bg-orange-50/40">
                      <td class="px-5 py-3 text-gray-400"><?= $i + 1 ?></td>
                      <td class="px-5 py-3">
                        <p class="font-semibold text-gray-900" title="<?= esc($row->judul) ?>"><?= esc($row->judul) ?></p>
                        <p class="text-xs text-gray-500"><?= esc($row->peng !== '' ? $row->peng : '-') ?></p>
                      </td>
                      <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->tgl_pinjam) ?></td>
                      <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->jatuh_tempo) ?></td>
                      <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->dikembalikan) ?></td>
                      <td class="px-5 py-3 text-center">
                        <?php if ($row->dipinjam): ?>
                          <span class="inline-flex rounded-full bg-orange-50 border border-orange-200 px-2.5 py-1 text-[11px] font-bold uppercase text-orange-600">Sedang Dipinjam</span>
                        <?php elseif ($row->late > 0): ?>
                          <span class="inline-flex rounded-full bg-red-50 border border-red-200 px-2.5 py-1 text-[11px] font-bold uppercase text-red-600">Terlambat <?= $row->late ?> hari</span>
                        <?php else: ?>
                          <span class="inline-flex rounded-full bg-green-50 border border-green-200 px-2.5 py-1 text-[11px] font-bold uppercase text-green-600">Tepat Waktu</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="md:hidden divide-y divide-gray-100">
              <?php foreach ($riwayat_view as $row): ?>
                <article class="p-4 space-y-2">
                  <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                      <p class="font-bold text-gray-900 leading-snug line-clamp-2" title="<?= esc($row->judul) ?>"><?= esc($row->judul) ?></p>
                      <p class="mt-0.5 text-xs text-gray-500 truncate"><?= esc($row->peng !== '' ? $row->peng : '-') ?></p>
                    </div>
                    <?php if ($row->dipinjam): ?>
                      <span class="shrink-0 inline-flex rounded-full bg-orange-50 border border-orange-200 px-2.5 py-1 text-[10px] font-bold uppercase text-orange-600">Sedang Dipinjam</span>
                    <?php elseif ($row->late > 0): ?>
                      <span class="shrink-0 inline-flex rounded-full bg-red-50 border border-red-200 px-2.5 py-1 text-[10px] font-bold uppercase text-red-600">Terlambat <?= $row->late ?> hari</span>
                    <?php else: ?>
                      <span class="shrink-0 inline-flex rounded-full bg-green-50 border border-green-200 px-2.5 py-1 text-[10px] font-bold uppercase text-green-600">Tepat Waktu</span>
                    <?php endif; ?>
                  </div>
                  <div class="flex flex-wrap gap-x-5 gap-y-1.5 text-xs text-gray-500 pt-2 border-t border-dashed border-gray-100">
                    <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-calendar-check text-orange-500"></i>Tgl Pinjam <span class="font-semibold text-gray-700"><?= esc($row->tgl_pinjam) ?></span></span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-calendar-plus text-orange-500"></i>Jatuh Tempo <span class="font-semibold text-gray-700"><?= esc($row->jatuh_tempo) ?></span></span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-rotate-left text-orange-500"></i>Dikembalikan <span class="font-semibold text-gray-700"><?= esc($row->dikembalikan) ?></span></span>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="p-6 text-sm text-gray-500 text-center">Belum ada riwayat peminjaman.</p>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </div>

<?= view('Dashboard\Views\_foot') ?>

<script>
(function () {
  var group = document.querySelector('[data-tab-group]');
  if (!group) return;
  var apply = function () {
    var name = (location.hash || '').replace('#', '');
    if (!name) {
      var m = location.search.match(/[?&]tab=([^&]+)/);
      if (m) name = decodeURIComponent(m[1]);
    }
    if (!name) return;
    var btn = group.querySelector('.tab-btn[data-tab="' + name + '"]');
    if (btn) btn.click();
  };
  apply();
  window.addEventListener('hashchange', apply);
})();
</script>
