<?php
$usulan_rows = is_array($usulan_rows ?? null) ? $usulan_rows : [];
$sumbangan_rows = is_array($sumbangan_rows ?? null) ? $sumbangan_rows : [];
$tab = (string) ($_GET['tab'] ?? '');
if (! in_array($tab, ['usulan', 'sumbang'], true)) {
	$tab = 'usulan';
}

$chrome = [
	'active_menu'       => 'member/partisipasi',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Partisipasi Anggota',
	'pelanggaran_badge' => $total_pelanggaran ?? 0,
];
$pesan = function_exists('get_message') ? get_message('toastr_msg') : '';
$tipe_pesan = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';

function badge_status_usulan($status)
{
	$s = strtolower(trim((string) $status));
	if (strpos($s, 'terima') !== false || $s === 'approved') {
		return 'bg-green-50 border-green-200 text-green-700';
	}
	if (strpos($s, 'tolak') !== false || strpos($s, 'reject') !== false) {
		return 'bg-red-50 border-red-200 text-red-700';
	}
	if (strpos($s, 'proses') !== false) {
		return 'bg-blue-50 border-blue-200 text-blue-700';
	}
	return 'bg-orange-50 border-orange-200 text-orange-700';
}
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Partisipasi Anggota</h1>
      <p class="mt-1 text-sm text-gray-500">Berkontribusi pada perpustakaan: ajukan judul baru atau sumbangkan buku fisik.</p>
    </div>

    <?php if ($pesan): ?>
      <div class="rounded-xl border px-4 py-3 text-sm font-semibold <?= $tipe_pesan === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
        <i class="fa-solid <?= $tipe_pesan === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mr-1"></i><?= esc($pesan) ?>
      </div>
    <?php endif; ?>

    <div data-tab-group class="space-y-5">
      <div class="grid grid-cols-2 gap-1 bg-gray-100 p-1 rounded-xl text-sm font-semibold text-gray-500">
        <button type="button" class="tab-btn <?= $tab === 'usulan' ? 'is-active' : '' ?> px-2 py-2 rounded-lg whitespace-nowrap text-center" data-tab="usulan">
          Usulan <span class="opacity-70">(<?= number_format(count($usulan_rows)) ?>)</span>
        </button>
        <button type="button" class="tab-btn <?= $tab === 'sumbang' ? 'is-active' : '' ?> px-2 py-2 rounded-lg whitespace-nowrap text-center" data-tab="sumbang">
          Sumbang <span class="opacity-70">(<?= number_format(count($sumbangan_rows)) ?>)</span>
        </button>
      </div>

      <!-- Tab 1: Usulan -->
      <section data-tab-panel="usulan" class="<?= $tab === 'usulan' ? '' : 'hidden' ?>">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
              <h2 class="text-base font-bold text-gray-900">Ajukan Judul Baru</h2>
              <p class="mt-1 text-xs text-gray-500">Usulan Anda akan diteruskan ke petugas untuk diakuisisi.</p>

              <?= form_open(site_url('member/partisipasi/usulan'), 'class="mt-4 space-y-4"') ?>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="judul">Judul Buku <span class="text-red-500">*</span></label>
                  <input id="judul" name="judul" type="text" required minlength="3" placeholder="Contoh: Laskar Pelangi"
                         class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="pengarang">Pengarang</label>
                  <input id="pengarang" name="pengarang" type="text" placeholder="Nama pengarang"
                         class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="penerbit">Penerbit</label>
                  <input id="penerbit" name="penerbit" type="text" placeholder="Nama penerbit"
                         class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="alasan">Alasan Usulan</label>
                  <textarea id="alasan" name="alasan" rows="3" placeholder="Mengapa buku ini perlu dimiliki perpustakaan?"
                            class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300"></textarea>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 text-sm font-bold transition">
                  <i class="fa-solid fa-paper-plane"></i> Kirim Usulan
                </button>
              <?= form_close() ?>
            </div>
          </div>

          <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden h-full">
              <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-base font-bold text-gray-900">Riwayat Usulan</h2>
              </div>
              <?php if (count($usulan_rows) > 0): ?>
                <?php $usulan_view = []; foreach ($usulan_rows as $row) {
                    $usulan_view[] = (object) [
                        'title'    => trim((string) ($row->Title ?? '-')),
                        'author'   => trim((string) ($row->Author ?? '')),
                        'status'   => trim((string) ($row->Status ?? '')) !== '' ? $row->Status : 'Menunggu',
                        'status_cls' => badge_status_usulan($row->Status ?? ''),
                        'tgl'      => ! empty($row->DateRequest) ? date('d/m/Y', strtotime($row->DateRequest)) : '-',
                    ];
                } ?>
                <div class="hidden md:block overflow-x-auto">
                  <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                      <tr>
                        <th class="px-5 py-3 text-left font-semibold">Judul</th>
                        <th class="px-5 py-3 text-left font-semibold">Pengajuan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      <?php foreach ($usulan_view as $row): ?>
                        <tr class="hover:bg-orange-50/40">
                          <td class="px-5 py-3">
                            <p class="font-semibold text-gray-900" title="<?= esc($row->title) ?>"><?= esc($row->title) ?></p>
                            <p class="text-xs text-gray-500"><?= $row->author !== '' ? esc($row->author) : '-' ?></p>
                          </td>
                          <td class="px-5 py-3 text-gray-600 whitespace-nowrap"><?= esc($row->tgl) ?></td>
                          <td class="px-5 py-3 text-center">
                            <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold uppercase <?= $row->status_cls ?>">
                              <?= esc($row->status) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <div class="md:hidden divide-y divide-gray-100">
                  <?php foreach ($usulan_view as $row): ?>
                    <article class="p-4 space-y-2.5">
                      <p class="font-bold text-gray-900 leading-snug line-clamp-2" title="<?= esc($row->title) ?>"><?= esc($row->title) ?></p>
                      <p class="text-xs text-gray-500 truncate"><?= $row->author !== '' ? esc($row->author) : '-' ?></p>
                      <div class="flex items-center justify-between gap-3 pt-2 border-t border-dashed border-gray-100">
                        <span class="inline-flex items-center gap-1.5 text-xs text-gray-400"><i class="fa-regular fa-calendar"></i><?= esc($row->tgl) ?></span>
                        <span class="shrink-0 inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase <?= $row->status_cls ?>"><?= esc($row->status) ?></span>
                      </div>
                    </article>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="p-6 text-sm text-gray-500 text-center">Belum ada usulan koleksi dari Anda.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- Tab 2: Sumbang -->
      <section data-tab-panel="sumbang" class="<?= $tab === 'sumbang' ? '' : 'hidden' ?>">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 h-full">
              <h2 class="text-base font-bold text-gray-900">Cara Menyumbang Buku</h2>
              <ol class="mt-3 space-y-2 text-sm text-gray-600 list-decimal list-inside">
                <li>Isi formulir niat sumbangan di sebelah kanan.</li>
                <li>Bawa buku fisik yang akan disumbangkan ke meja layanan perpustakaan.</li>
                <li>Petugas akan memeriksa kondisi buku dan mendaftarkan sumbangan Anda.</li>
                <li>Buku masuk ke koleksi perpustakaan dan tercantum nama Anda sebagai penyumbang.</li>
              </ol>
              <div class="mt-4 rounded-xl bg-orange-50 border border-orange-100 p-4 text-xs text-orange-700 leading-relaxed">
                <i class="fa-solid fa-circle-info mr-1"></i>
                Prioritas sumbangan: buku fiksi/non-fiksi terbitan maksimal 10 tahun, kondisi layak baca, dan tidak duplikat dengan koleksi yang sudah ada.
              </div>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
              <h2 class="text-base font-bold text-gray-900">Formulir Niat Sumbangan</h2>

              <?= form_open(site_url('member/partisipasi/sumbang'), 'class="mt-4 space-y-4"') ?>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="jumlah">Jumlah Buku <span class="text-red-500">*</span></label>
                  <input id="jumlah" name="jumlah" type="number" min="1" required value="1"
                         class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1" for="keterangan">Keterangan (maks. 45 karakter)</label>
                  <textarea id="keterangan" name="keterangan" rows="3" maxlength="45" placeholder="Contoh: 3 novel + 2 ensiklopedia"
                            class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300"></textarea>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 text-sm font-bold transition">
                  <i class="fa-solid fa-gift"></i> Daftarkan Niat Sumbangan
                </button>
              <?= form_close() ?>
            </div>

            <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
              <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-900">Riwayat Sumbangan</h3>
              </div>
              <?php if (count($sumbangan_rows) > 0): ?>
                <ul class="divide-y divide-gray-100 text-sm">
                  <?php foreach ($sumbangan_rows as $row): ?>
                    <li class="px-5 py-3 flex items-center justify-between gap-3">
                      <div>
                        <p class="font-semibold text-gray-900"><?= number_format((int) ($row->Jumlah ?? 0)) ?> buku</p>
                        <p class="text-xs text-gray-500"><?= esc(trim((string) ($row->Keterangan ?? '')) !== '' ? $row->Keterangan : 'Tanpa keterangan') ?></p>
                      </div>
                      <span class="text-xs text-gray-400 whitespace-nowrap"><?= ! empty($row->CreateDate) ? date('d/m/Y', strtotime($row->CreateDate)) : '-' ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <p class="p-5 text-sm text-gray-500 text-center">Belum ada catatan sumbangan.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

<?= view('Dashboard\Views\_foot') ?>
