<?php
$reservasi_rows = is_array($reservasi_rows ?? null) ? $reservasi_rows : [];
$total_proses   = 0;
$total_siap     = 0;
foreach ($reservasi_rows as $r) {
	if (($r->bookingStatus ?? '') === 'Proses') { $total_proses++; }
	if (($r->bookingStatus ?? '') === 'Siap diambil') { $total_siap++; }
}

$chrome = [
	'active_menu'       => 'member/reservasi',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Pesanan Saya',
	'pelanggaran_badge' => $pelanggaran_badge ?? 0,
];
$pesan = function_exists('get_message') ? get_message('toastr_msg') : '';
$tipe_pesan = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">

    <div>
      <h1 class="text-2xl font-bold text-gray-900">Pesanan Saya</h1>
      <p class="mt-1 text-sm text-gray-500">Daftar buku yang Anda pesan (Pesan Buku) beserta status pemrosesannya.</p>
    </div>

    <?php if ($pesan): ?>
      <div class="rounded-xl border px-4 py-3 text-sm font-semibold <?= $tipe_pesan === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
        <i class="fa-solid <?= $tipe_pesan === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mr-1"></i><?= esc($pesan) ?>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-2 gap-4">
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Diproses</p>
        <p class="mt-1 text-2xl font-bold text-amber-600"><?= number_format($total_proses) ?></p>
      </div>
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Siap Diambil</p>
        <p class="mt-1 text-2xl font-bold text-green-600"><?= number_format($total_siap) ?></p>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="text-base font-bold text-gray-900">Daftar Pesanan</h2>
      </div>

      <?php if (! empty($reservasi_rows)): ?>
        <div class="divide-y divide-gray-100">
          <?php foreach ($reservasi_rows as $row): ?>
            <?php
              $status = (string) ($row->bookingStatus ?? 'Proses');
              $cover  = trim((string) ($row->cover ?? ''));
              $coverUrl = $cover !== ''
                ? (filter_var($cover, FILTER_VALIDATE_URL) ? $cover : base_url('uploads/katalog/' . $cover))
                : base_url('assets/img/default-cover.webp');
            ?>
            <article class="p-4 sm:p-5 flex gap-4">
              <div class="shrink-0 self-start w-20 sm:w-24">
                <img src="<?= esc($coverUrl) ?>" alt="<?= esc($row->title ?? '') ?>" class="w-full h-auto rounded-lg border border-gray-100 shadow-sm" loading="lazy"
                     onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-cover.webp') ?>'">
              </div>
              <div class="min-w-0 flex-1">
                <a href="<?= site_url('member/buku/' . (int) ($row->catalogId ?? 0)) ?>" class="block font-bold text-gray-900 hover:text-orange-600 leading-snug line-clamp-2 transition-colors" title="<?= esc($row->title ?? '-') ?>"><?= esc($row->title ?? '-') ?></a>
                <p class="mt-0.5 text-xs text-gray-500 truncate"><?= esc($row->author ?? '-') ?></p>

                <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5 text-xs text-gray-500">
                  <span><i class="fa-regular fa-calendar-check text-orange-500 mr-1"></i>Dipesan <?= ! empty($row->bookingDate) ? esc(date('d/m/Y H:i', strtotime($row->bookingDate))) : '-' ?></span>
                  <?php if (! empty($row->barcode_no)): ?>
                    <span><i class="fa-solid fa-barcode text-orange-500 mr-1"></i><?= esc($row->barcode_no) ?></span>
                  <?php endif; ?>
                </div>

                <div class="mt-2">
                  <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold uppercase <?= pemesanan_status_class($status) ?>">
                    <?= esc(pemesanan_status_label($status)) ?>
                  </span>
                </div>

                <?php if ($status === 'Siap diambil' && ! empty($row->staffNote)): ?>
                  <p class="mt-2 text-xs text-green-700 bg-green-50 border border-green-100 rounded-lg px-3 py-2">
                    <i class="fa-solid fa-circle-info mr-1"></i><?= esc($row->staffNote) ?>
                  </p>
                <?php endif; ?>

                <?php if ($status === 'Dibatalkan' && ! empty($row->cancelReason)): ?>
                  <p class="mt-2 text-xs text-red-600 bg-red-50 border border-red-100 rounded-lg px-3 py-2">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i>Alasan: <?= esc($row->cancelReason) ?>
                  </p>
                <?php endif; ?>

                <?php if ($status === 'Proses'): ?>
                  <div class="mt-3 flex items-center gap-2">
                    <?= form_open(site_url('member/reservasi/batal/' . (int) $row->ID), 'onsubmit="return confirm(\'Batalkan pesanan ini?\')"') ?>
                      <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-red-600 px-3 py-1.5 text-xs font-bold transition">
                        <i class="fa-solid fa-xmark"></i>Batalkan
                      </button>
                    <?= form_close() ?>
                  </div>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="p-8 text-sm text-gray-500 text-center">
          Belum ada pesanan. Cari buku lalu klik <span class="font-semibold text-orange-600">Pesan Buku</span> pada halaman detail koleksi.
        </p>
      <?php endif; ?>
    </div>
  </div>

<?= view('Dashboard\Views\_foot') ?>
