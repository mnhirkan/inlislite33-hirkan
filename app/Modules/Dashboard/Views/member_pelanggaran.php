<?php
$rows = is_array($pelanggaran_rows ?? null) ? $pelanggaran_rows : [];
$total_denda = (float) ($total_denda ?? 0);
$total_dibayar = (float) ($total_dibayar ?? 0);
$sisa_denda = max(0, $total_denda - $total_dibayar);
$belum_lunas = 0;
$total_terlambat = 0;
foreach ($rows as $row) {
	$paidRaw = (string) ($row->Paid ?? '');
	if (! in_array($paidRaw, ['1', "\x01"], true)) {
		$belum_lunas++;
	}
	$due = ! empty($row->due_date) ? strtotime(substr((string) $row->due_date, 0, 10)) : null;
	$akhir = ! empty($row->ActualReturn) ? strtotime(substr((string) $row->ActualReturn, 0, 10))
	         : (! empty($row->CreateDate) ? strtotime(substr((string) $row->CreateDate, 0, 10)) : null);
	$hari = ($due !== null && $akhir !== null && $akhir > $due)
	    ? (int) floor(($akhir - $due) / 86400)
	    : (int) ($row->LateDays ?? 0);
	if ($hari > 0) {
		$total_terlambat++;
	}
}

$chrome = [
	'active_menu'       => 'member/pelanggaran',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Pelanggaran',
	'pelanggaran_badge' => count($rows),
];
$pesan = function_exists('get_message') ? get_message('toastr_msg') : '';
$tipe_pesan = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">

    <div>
      <h1 class="text-2xl font-bold text-gray-900">Pelanggaran</h1>
      <p class="mt-1 text-sm text-gray-500">Kewajiban finansial dan sanksi keterlambatan pengembalian buku Anda.</p>
    </div>

    <?php if ($pesan): ?>
      <div class="rounded-xl border px-4 py-3 text-sm font-semibold <?= $tipe_pesan === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
        <i class="fa-solid <?= $tipe_pesan === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mr-1"></i><?= esc($pesan) ?>
      </div>
    <?php endif; ?>

    <?php if (count($rows) > 0): ?>
      <div class="rounded-2xl border-2 border-red-300 bg-red-50 p-5 flex flex-col sm:flex-row sm:items-center gap-4">
        <span class="shrink-0 w-12 h-12 rounded-full bg-red-500 text-white flex items-center justify-center text-xl shadow-md">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </span>
        <div class="flex-1">
          <p class="text-sm font-bold uppercase tracking-wide text-red-700">Perhatian</p>
          <p class="text-sm text-red-700/90 leading-relaxed">
            <?php if ($belum_lunas > 0): ?>
              Anda memiliki <span class="font-bold"><?= $belum_lunas ?></span> pelanggaran belum lunas dengan total sisa denda
              <span class="font-bold">Rp <?= number_format($sisa_denda, 0, ',', '.') ?></span>.
              Mohon segera melunasi di layanan perpustakaan agar pinjaman Anda tetap lancar.
            <?php else: ?>
              Semua denda Anda sudah lunas. Terima kasih atas kepatuhan Anda.
            <?php endif; ?>
          </p>
        </div>
        <?php if ($sisa_denda > 0): ?>
          <span class="shrink-0 rounded-xl bg-red-600 text-white px-4 py-2.5 text-sm font-bold whitespace-nowrap">
            Rp <?= number_format($sisa_denda, 0, ',', '.') ?>
          </span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="relative bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <p class="min-h-[2.5rem] pr-11 text-[13px] leading-tight text-gray-500">Total Pelanggaran</p>
        <p class="mt-1 text-3xl font-bold text-gray-900"><?= number_format($total_terlambat) ?></p>
        <p class="mt-1 text-xs text-gray-400">Buku dikembalikan terlambat</p>
        <span class="absolute top-4 right-4 w-9 h-9 rounded-full bg-red-100 text-red-500 flex items-center justify-center">
          <i class="fa-solid fa-file-shield"></i>
        </span>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
        <h2 class="text-base font-bold text-gray-900">Daftar Pelanggaran</h2>
        <span class="text-xs font-semibold text-gray-400"><?= number_format(count($rows)) ?> data</span>
      </div>

      <?php if (count($rows) > 0): ?>
        <?php $rows_view = []; foreach ($rows as $row) {
                $due = ! empty($row->due_date) ? strtotime(substr((string) $row->due_date, 0, 10)) : null;
                $akhir = ! empty($row->ActualReturn) ? strtotime(substr((string) $row->ActualReturn, 0, 10))
                         : (! empty($row->CreateDate) ? strtotime(substr((string) $row->CreateDate, 0, 10)) : null);
                $hari = ($due !== null && $akhir !== null && $akhir > $due)
                    ? (int) floor(($akhir - $due) / 86400)
                    : (int) ($row->LateDays ?? 0);
                $paidRaw = (string) ($row->Paid ?? '');
                $paid = in_array($paidRaw, ['1', "\x01"], true);
                $rows_view[] = (object) [
                    'title'     => trim((string) ($row->title ?? '-')),
                    'barcode'   => trim((string) ($row->barcode_no ?? '-')),
                    'due'       => $due,
                    'due_str'   => $due !== null ? date('d/m/Y', $due) : '-',
                    'late'      => $hari,
                    'denda'     => (float) ($row->JumlahDenda ?? 0),
                    'paid'      => $paid,
                ];
            } ?>
        <div class="hidden md:block overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
              <tr>
                <th class="px-5 py-3 text-left font-semibold">No.</th>
                <th class="px-5 py-3 text-left font-semibold">Nama Buku</th>
                <th class="px-5 py-3 text-left font-semibold">Jatuh Tempo</th>
                <th class="px-5 py-3 text-center font-semibold">Keterlambatan</th>
                <th class="px-5 py-3 text-right font-semibold">Jumlah Denda</th>
                <th class="px-5 py-3 text-center font-semibold">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <?php foreach ($rows_view as $i => $row): ?>
                <tr class="hover:bg-orange-50/40">
                  <td class="px-5 py-3 text-gray-400"><?= $i + 1 ?></td>
                  <td class="px-5 py-3">
                    <p class="font-semibold text-gray-900" title="<?= esc($row->title) ?>"><?= esc($row->title) ?></p>
                    <p class="text-xs text-gray-500"><?= esc($row->barcode) ?></p>
                  </td>
                  <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->due_str) ?></td>
                  <td class="px-5 py-3 text-center">
                    <?php if ($row->late > 0): ?>
                      <span class="inline-flex rounded-full bg-red-50 border border-red-200 px-2.5 py-1 text-[11px] font-bold text-red-600"><?= $row->late ?> hari</span>
                    <?php else: ?>
                      <span class="text-gray-400">-</span>
                    <?php endif; ?>
                  </td>
                  <td class="px-5 py-3 text-right font-semibold <?= $row->paid ? 'text-gray-700' : 'text-red-600' ?>">
                    Rp <?= number_format($row->denda, 0, ',', '.') ?>
                  </td>
                  <td class="px-5 py-3 text-center">
                    <?php if ($row->paid): ?>
                      <span class="inline-flex rounded-full bg-green-50 border border-green-200 px-2.5 py-1 text-[11px] font-bold uppercase text-green-600">Lunas</span>
                    <?php else: ?>
                      <span class="inline-flex rounded-full bg-red-500 text-white px-2.5 py-1 text-[11px] font-bold uppercase">Belum Lunas</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="md:hidden divide-y divide-gray-100">
          <?php foreach ($rows_view as $row): ?>
            <article class="p-4 space-y-2">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                  <p class="font-bold text-gray-900 leading-snug line-clamp-2" title="<?= esc($row->title) ?>"><?= esc($row->title) ?></p>
                  <p class="mt-0.5 text-xs text-gray-500 truncate"><?= esc($row->barcode) ?></p>
                </div>
                <?php if ($row->paid): ?>
                  <span class="shrink-0 inline-flex rounded-full bg-green-50 border border-green-200 px-2.5 py-1 text-[10px] font-bold uppercase text-green-600">Lunas</span>
                <?php else: ?>
                  <span class="shrink-0 inline-flex rounded-full bg-red-500 text-white px-2.5 py-1 text-[10px] font-bold uppercase">Belum Lunas</span>
                <?php endif; ?>
              </div>
              <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-dashed border-gray-100">
                <span class="inline-flex items-center gap-1.5 text-gray-500"><i class="fa-regular fa-calendar text-orange-500"></i>Jatuh Tempo <span class="font-semibold text-gray-700"><?= esc($row->due_str) ?></span></span>
                <span class="inline-flex items-center gap-1.5 text-gray-500"><i class="fa-solid fa-hourglass-half text-orange-500"></i>Terlambat <span class="font-semibold text-gray-700"><?= $row->late > 0 ? $row->late . ' hari' : '-' ?></span></span>
              </div>
              <div class="flex items-center justify-between pt-2 border-t border-dashed border-gray-100">
                <span class="text-xs text-gray-500">Jumlah Denda</span>
                <span class="text-sm font-bold <?= $row->paid ? 'text-gray-700' : 'text-red-600' ?>">Rp <?= number_format($row->denda, 0, ',', '.') ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="p-8 text-center text-sm text-gray-500">
          <i class="fa-solid fa-shield-halved block text-3xl text-green-400 mb-3"></i>
          Tidak ada pelanggaran. Pertahankan ketepatan waktu pengembalian buku Anda.
        </div>
      <?php endif; ?>
    </div>
  </div>

<?= view('Dashboard\Views\_foot') ?>
