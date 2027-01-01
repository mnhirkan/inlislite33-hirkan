<?php $list = is_array($list ?? null) ? $list : []; ?>
<?php if (count($list) > 0): ?>
<div class="overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
      <tr>
        <th class="px-5 py-3 text-left font-semibold">No.</th>
        <th class="px-5 py-3 text-left font-semibold">Judul Buku</th>
        <th class="px-5 py-3 text-left font-semibold">Barcode</th>
        <th class="px-5 py-3 text-left font-semibold">Jatuh Tempo</th>
        <th class="px-5 py-3 text-center font-semibold">Status</th>
        <th class="px-5 py-3 text-center font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php foreach ($list as $i => $item): ?>
        <?php
          $sisa_hari = null;
          if (! empty($item->tgl_kembali)) {
              $sisa_hari = (int) round((strtotime(substr((string) $item->tgl_kembali, 0, 10)) - strtotime(date('Y-m-d'))) / 86400);
          }
          $terlambat = $sisa_hari !== null && $sisa_hari < 0;
          $jatuh_tempo = ! empty($item->tgl_kembali)
              ? date('d F Y', strtotime(substr((string) $item->tgl_kembali, 0, 10)))
              : '-';

          // Baris 1 = judul saja: buang bagian penanggung jawab ("/ pengarang") karena sudah tampil di baris 2
          $judul_tampil = trim((string) ($item->judul_buku ?? '-'));
          $peng_tampil  = trim((string) ($item->pengarang ?? ''));
          if ($judul_tampil !== '' && $peng_tampil !== '' && $peng_tampil !== '-') {
              foreach ([' / ' . $peng_tampil, '/' . $peng_tampil, ', ' . $peng_tampil] as $needle) {
                  $pos = mb_stripos($judul_tampil, $needle);
                  if ($pos !== false) {
                      $judul_tampil = trim(mb_substr($judul_tampil, 0, $pos));
                      break;
                  }
              }
          }
          if ($judul_tampil === '') {
              $judul_tampil = trim((string) ($item->judul_buku ?? '-'));
          }
          $pinjam_id = (int) ($item->peminjaman_id ?? 0);
        ?>
        <tr class="hover:bg-orange-50/40">
          <td class="px-5 py-3 text-gray-400"><?= $i + 1 ?></td>
          <td class="px-5 py-3">
            <p class="font-semibold text-gray-900" title="<?= esc($item->judul_buku ?? '') ?>"><?= esc($judul_tampil) ?></p>
            <p class="text-xs text-gray-500"><?= esc($item->pengarang ?? '-') ?></p>
          </td>
          <td class="px-5 py-3 font-mono text-xs text-gray-600 whitespace-nowrap"><?= esc($item->barcode_no ?? '-') ?></td>
          <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($jatuh_tempo) ?></td>
          <td class="px-5 py-3 text-center">
            <?php if ($sisa_hari === null): ?>
              <span class="inline-flex rounded-full bg-gray-100 border border-gray-200 px-2.5 py-1 text-[11px] font-bold uppercase text-gray-500">Tanpa jatuh tempo</span>
            <?php elseif ($terlambat): ?>
              <span class="inline-flex rounded-full bg-red-50 border border-red-100 px-2.5 py-1 text-[11px] font-bold uppercase text-red-600">Terlambat <?= abs($sisa_hari) ?> Hari</span>
            <?php else: ?>
              <span class="inline-flex rounded-full bg-orange-50 border border-orange-100 px-2.5 py-1 text-[11px] font-bold uppercase text-orange-600">Sisa <?= $sisa_hari ?> Hari</span>
            <?php endif; ?>
          </td>
          <td class="px-5 py-3 text-center">
            <?php if ($terlambat): ?>
              <button type="button" disabled aria-disabled="true" title="Tidak dapat diperpanjang karena terlambat"
                      class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-200 text-gray-400 cursor-not-allowed px-3 py-2 text-xs font-semibold">
                <i class="fa-solid fa-lock"></i> Perpanjang
              </button>
            <?php else: ?>
              <a href="<?= site_url('anggota/extend_loan/' . $pinjam_id) ?>"
                 class="inline-flex items-center justify-center gap-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 text-xs font-semibold transition">
                <i class="fa-solid fa-rotate"></i> Perpanjang
              </a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <div class="text-center text-sm text-gray-500 py-8 border-t border-dashed border-gray-200 mx-5">
    <i class="fa-solid fa-book-open block text-2xl text-gray-300 mb-2"></i>
    Belum ada peminjaman aktif.
  </div>
<?php endif; ?>