<?php
$anggota   = $anggota ?? null;
$user      = $user ?? null;
$member    = $member ?? null;
$qr_src    = trim((string) ($qr_src ?? ''));
$pinjam    = (int) ($peminjaman_aktif ?? 0);
$sisa      = (int) ($sisa_kuota ?? 0);
$riwayat   = (int) ($total_riwayat ?? 0);
$pelanggar = (int) ($total_pelanggaran ?? 0);
$max_pinjam = (int) ($anggota->maks_pinjam ?? ($max_pinjam ?? 0));
$list      = is_array($daftar_peminjaman_aktif ?? null) ? $daftar_peminjaman_aktif : [];
$status    = (string) ($anggota->status ?? 'Aktif');
$active    = trim((string) ($anggota->nama_lengkap ?? ($member->Fullname ?? '')));
if ($active === '' && is_object($user)) {
    $active = trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? ''));
}
if ($active === '') {
    $active = is_object($user) ? (string) ($user->username ?? 'Anggota') : 'Anggota';
}
$tgl_daftar  = ! empty($anggota->tgl_daftar) ? date('d F Y', strtotime($anggota->tgl_daftar)) : '-';
$tgl_expired = ! empty($anggota->tgl_expired) ? date('d F Y', strtotime($anggota->tgl_expired)) : '-';
$tipe        = (string) ($anggota->tipe_anggota ?? '-');
$no_anggota  = (string) ($anggota->no_anggota ?? '-');
$transaksi_terakhir   = $transaksi_terakhir   ?? [];
$peminjaman_terbaru   = $peminjaman_terbaru   ?? [];
$pengembalian_terbaru = $pengembalian_terbaru ?? [];
$pesanan_terbaru      = $pesanan_terbaru      ?? [];
$rec_date = static fn($d) => ! empty($d) ? date('d/m/Y', strtotime($d)) : '-';

$foto_member = '';
if (is_object($member) && trim((string) ($member->PhotoUrl ?? '')) !== '') {
    $foto_member = base_url('uploads/anggota/' . trim((string) $member->PhotoUrl));
}
$inisial_member = mb_strtoupper(mb_substr($active, 0, 1, 'UTF-8'), 'UTF-8');

$chrome = [
    'active_menu'         => 'dashboard',
    'anggota'             => $anggota,
    'user'                => $user,
    'member'              => $member,
    'logo'                => $logo ?? '',
    'title'               => $title ?? 'Dashboard',
    'pelanggaran_badge'   => $pelanggar,
];
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 p-6">

    <section class="lg:col-span-8 space-y-6">

      <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-orange-500 via-orange-400 to-orange-100 p-6 shadow-lg shadow-orange-500/20">
          <span class="pointer-events-none absolute -right-8 -top-8 w-40 h-40 rounded-full bg-white/25"></span>
          <span class="pointer-events-none absolute -bottom-12 right-28 w-36 h-36 rounded-full bg-white/10"></span>
          <p class="text-xs font-semibold uppercase tracking-wider text-orange-100">Selamat Datang</p>
          <h1 class="mt-2 text-2xl sm:text-[26px] font-bold text-white leading-tight">Halo, <?= esc($active) ?></h1>
          <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 border border-orange-200 px-3 py-1 text-xs font-bold text-orange-700">
              <span class="w-1.5 h-1.5 rounded-full <?= $status === 'Aktif' ? 'bg-green-500' : 'bg-red-500' ?>"></span><?= esc($status) ?>
            </span>
            <span class="text-sm text-white/90">Berlaku s/d <?= esc($tgl_expired) ?></span>
          </div>
        </div>

      <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-2 gap-3 sm:gap-4">
        <a href="<?= site_url('member/riwayat') ?>#pinjam" class="relative block bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5 hover:border-orange-200 hover:shadow-md transition">
          <p class="pr-9 text-xs sm:text-[13px] leading-tight text-gray-500">Sedang Dipinjam</p>
          <p class="mt-1 text-2xl sm:text-3xl font-bold text-gray-900"><?= number_format($pinjam) ?></p>
          <span class="absolute top-4 right-4 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-book-reader text-sm sm:text-base"></i>
          </span>
        </a>

        <a href="<?= site_url('member/riwayat') ?>#riwayat" class="relative block bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5 hover:border-orange-200 hover:shadow-md transition">
          <p class="pr-9 text-xs sm:text-[13px] leading-tight text-gray-500">Total Riwayat</p>
          <p class="mt-1 text-2xl sm:text-3xl font-bold text-gray-900"><?= number_format($riwayat) ?></p>
          <span class="absolute top-4 right-4 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-clock-rotate-left text-sm sm:text-base"></i>
          </span>
        </a>

        <div class="relative bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
          <p class="pr-9 text-xs sm:text-[13px] leading-tight text-gray-500">Pelanggaran</p>
          <p class="mt-1 text-2xl sm:text-3xl font-bold text-gray-900"><?= number_format($pelanggar) ?></p>
          <p class="mt-1 text-[11px] sm:text-xs text-gray-400">Buku Terlambat</p>
          <span class="absolute top-4 right-4 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-triangle-exclamation text-sm sm:text-base"></i>
          </span>
        </div>

        <div class="relative bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
          <p class="pr-9 text-xs sm:text-[13px] leading-tight text-gray-500">Sisa Kuota</p>
          <p class="mt-1 text-2xl sm:text-3xl font-bold text-gray-900"><?= number_format($sisa) ?></p>
          <span class="absolute top-4 right-4 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-list-check text-sm sm:text-base"></i>
          </span>
        </div>
      </div>

    </section>

    <aside class="hidden lg:block lg:col-span-4 space-y-6">

      <div class="rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 text-white p-5 shadow-lg shadow-orange-500/25">
        <div class="flex items-center gap-4">
          <span class="shrink-0 w-16 h-16 rounded-full ring-4 ring-white/40 overflow-hidden bg-white/25 flex items-center justify-center text-white text-2xl font-bold">
            <?php if ($foto_member !== ''): ?>
              <img src="<?= esc($foto_member) ?>" alt="Foto anggota" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
            <?php else: ?>
              <?= esc($inisial_member) ?>
            <?php endif; ?>
          </span>
          <div class="min-w-0 flex-1">
            <p class="text-[10px] font-medium uppercase tracking-wider text-orange-100/90">Kartu Anggota</p>
            <h3 class="mt-0.5 text-lg font-bold leading-snug truncate"><?= esc($active) ?></h3>
            <p class="mt-0.5 text-sm text-orange-50">Tipe: <?= esc($tipe) ?></p>
            <p class="text-sm text-orange-50">No. Anggota: <?= esc($no_anggota) ?></p>
          </div>
        </div>
        <div class="mt-4 flex items-end justify-between gap-4">
          <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 border border-orange-200 px-3 py-1 text-[11px] font-bold text-orange-700">
              <span class="w-1.5 h-1.5 rounded-full <?= $status === 'Aktif' ? 'bg-green-500' : 'bg-red-500' ?>"></span><?= esc($status) ?>
            </span>
            <p class="text-xs text-orange-50/90">Tunjukkan QR saat bertransaksi.</p>
          </div>
          <div class="shrink-0 bg-white rounded-2xl p-2 shadow-md">
            <?php if ($qr_src !== ''): ?>
              <img src="<?= esc($qr_src) ?>" alt="QR Anggota" class="block w-[120px] h-[120px] object-contain">
            <?php else: ?>
              <div class="w-[120px] h-[120px] flex items-center justify-center text-gray-300 text-3xl">
                <i class="fa-solid fa-qrcode"></i>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-bold text-gray-900 mb-1">Rincian Akun</h3>
        <ul class="divide-y divide-dashed divide-gray-200">
          <li class="flex items-center justify-between gap-3 py-3 text-sm">
            <span class="text-gray-500">Tipe Keanggotaan</span>
            <span class="font-semibold text-gray-900 text-right"><?= esc($tipe) ?></span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3 text-sm">
            <span class="text-gray-500">Tanggal Terdaftar</span>
            <span class="font-semibold text-gray-900 text-right"><?= esc($tgl_daftar) ?></span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3 text-sm">
            <span class="text-gray-500">Batas Maksimal Pinjam</span>
            <span class="font-semibold text-gray-900 text-right"><?= number_format($max_pinjam) ?> Buku</span>
          </li>
        </ul>
      </div>

    </aside>

  </div>

  <div class="px-6 pb-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      <!-- Transaksi Terakhir -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
          <h3 class="text-sm font-bold text-gray-900">Transaksi Terakhir</h3>
          <a href="<?= site_url('member/riwayat') ?>" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Lihat semua</a>
        </div>
        <?php if (empty($transaksi_terakhir)): ?>
          <p class="px-5 py-6 text-sm text-center text-gray-400">Belum ada transaksi.</p>
        <?php else: ?>
          <ul class="divide-y divide-gray-100">
            <?php foreach ($transaksi_terakhir as $t): ?>
              <li class="flex items-center gap-3 px-5 py-3">
                <span class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center <?= $t->arah === 'kembali' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-500' ?>">
                  <i class="fa-solid <?= $t->arah === 'kembali' ? 'fa-rotate-left' : 'fa-book-reader' ?> text-xs"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-semibold text-gray-900 truncate"><?= esc($t->judul) ?></p>
                  <p class="text-xs text-gray-400 truncate"><?= esc($t->tipe) ?></p>
                </div>
                <span class="shrink-0 text-xs text-gray-400"><?= $rec_date($t->tanggal) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Peminjaman -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
          <h3 class="text-sm font-bold text-gray-900">Peminjaman</h3>
          <a href="<?= site_url('member/riwayat') ?>#pinjam" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Lihat semua</a>
        </div>
        <?php if (empty($peminjaman_terbaru)): ?>
          <p class="px-5 py-6 text-sm text-center text-gray-400">Tidak ada peminjaman aktif.</p>
        <?php else: ?>
          <ul class="divide-y divide-gray-100">
            <?php foreach ($peminjaman_terbaru as $p): ?>
              <li class="flex items-center gap-3 px-5 py-3">
                <span class="shrink-0 w-8 h-8 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
                  <i class="fa-solid fa-book-reader text-xs"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-semibold text-gray-900 truncate"><?= esc($p->judul) ?></p>
                  <p class="text-xs text-gray-400 truncate"><?= esc($p->kode) ?> &middot; Pinjam <?= $rec_date($p->pinjam) ?></p>
                </div>
                <div class="shrink-0 text-right">
                  <p class="text-[11px] text-gray-400">Jatuh tempo</p>
                  <p class="text-xs font-semibold <?= (! empty($p->tempo) && strtotime($p->tempo) < strtotime(date('Y-m-d'))) ? 'text-red-600' : 'text-gray-600' ?>"><?= $rec_date($p->tempo) ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Pengembalian -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
          <h3 class="text-sm font-bold text-gray-900">Pengembalian</h3>
          <a href="<?= site_url('member/riwayat') ?>#riwayat" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Lihat semua</a>
        </div>
        <?php if (empty($pengembalian_terbaru)): ?>
          <p class="px-5 py-6 text-sm text-center text-gray-400">Belum ada pengembalian.</p>
        <?php else: ?>
          <ul class="divide-y divide-gray-100">
            <?php foreach ($pengembalian_terbaru as $k): ?>
              <li class="flex items-center gap-3 px-5 py-3">
                <span class="shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                  <i class="fa-solid fa-rotate-left text-xs"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-semibold text-gray-900 truncate"><?= esc($k->judul) ?></p>
                  <p class="text-xs text-gray-400 truncate"><?= esc($k->kode) ?></p>
                </div>
                <span class="shrink-0 text-xs text-gray-400"><?= $rec_date($k->kembali) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Pesanan Buku -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
          <h3 class="text-sm font-bold text-gray-900">Pesanan Buku</h3>
          <a href="<?= site_url('member/reservasi') ?>" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Lihat semua</a>
        </div>
        <?php if (empty($pesanan_terbaru)): ?>
          <p class="px-5 py-6 text-sm text-center text-gray-400">Belum ada pesanan buku.</p>
        <?php else: ?>
          <ul class="divide-y divide-gray-100">
            <?php foreach ($pesanan_terbaru as $o): ?>
              <li class="flex items-center gap-3 px-5 py-3">
                <span class="shrink-0 w-8 h-8 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center">
                  <i class="fa-solid fa-cart-shopping text-xs"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-semibold text-gray-900 truncate"><?= esc($o->judul) ?></p>
                  <p class="text-xs text-gray-400 truncate"><?= $rec_date($o->tanggal) ?></p>
                </div>
                <span class="shrink-0 inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold <?= esc($o->status_class) ?>"><?= esc($o->status) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

    </div>
  </div>
<?= view('Dashboard\Views\_foot') ?>
