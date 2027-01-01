<?php
$active_menu = $active_menu ?? 'dashboard';
$anggota  = $anggota ?? null;
$user     = $user ?? null;
$member   = $member ?? null;
$logo     = $logo ?? '';
$badge_p  = (int) ($pelanggaran_badge ?? 0);

$active = trim((string) ($anggota->nama_lengkap ?? ($member->Fullname ?? '')));
if ($active === '' && is_object($user)) {
    $active = trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? ''));
}
if ($active === '' && is_object($user)) {
    $active = (string) ($user->username ?? 'Anggota');
}
if ($active === '') {
    $active = 'Anggota';
}
$status   = (string) ($anggota->status ?? 'Aktif');
$foto_url = '';
if (is_object($member) && trim((string) ($member->PhotoUrl ?? '')) !== '') {
    $foto_url = base_url('uploads/anggota/' . trim((string) $member->PhotoUrl));
}
$inisial  = mb_strtoupper(mb_substr($active, 0, 1, 'UTF-8'), 'UTF-8');
$logo_url = $logo !== '' ? base_url('uploads/branch/' . $logo) : base_url('assets/img/logo-inlislite-icon.png');

// Data "Kartu Saya" untuk bottom-sheet global (semua halaman member)
$m_no      = (string) ($anggota->no_anggota ?? ($member->MemberNo ?? ''));
$m_tipe    = (string) ($anggota->tipe_anggota ?? ($member->JenisAnggota ?? '-'));
$m_status  = (string) ($anggota->status ?? 'Aktif');
$qrcode_src = trim((string) ($qr_src ?? ''));
if ($qrcode_src === '' && $m_no !== '') {
    try {
        helper('member_qr');
    } catch (\Throwable $e) {
    }
    if (function_exists('member_qrcode_datauri')) {
        $qrcode_src = member_qrcode_datauri($m_no);
    }
}

// Nama perpustakaan untuk brand header (mobile)
$nama_perpustakaan = trim((string) ($nama_perpustakaan ?? ''));
if ($nama_perpustakaan === '') {
    try {
        $row_nama = db_connect()->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow();
        $nama_perpustakaan = trim((string) ($row_nama->Value ?? ''));
    } catch (\Throwable $e) {
    }
}
if ($nama_perpustakaan === '') {
    $nama_perpustakaan = 'INLISLite Member';
}

// Rincian akun untuk bottom-sheet kartu (fallback aman di semua halaman)
$m_tgl_daftar  = ! empty($anggota->tgl_daftar) ? date('d F Y', strtotime($anggota->tgl_daftar)) : '-';
$m_tgl_expired = ! empty($anggota->tgl_expired) ? date('d F Y', strtotime($anggota->tgl_expired)) : '-';
$m_max_pinjam  = (int) ($anggota->maks_pinjam ?? 0);

$menu_utama = [
    ['dashboard', 'Dashboard', 'fa-gauge-high'],
    ['opac', 'Cari Koleksi', 'fa-magnifying-glass'],
    ['member/riwayat', 'Riwayat', 'fa-clock-rotate-left'],
    ['member/pelanggaran', 'Pelanggaran', 'fa-triangle-exclamation'],
    ['member/wishlist', 'Wishlist', 'fa-star'],
    ['member/partisipasi', 'Partisipasi Anggota', 'fa-hand-holding-heart'],
];
$menu_item = function (array $item) use ($active_menu, $badge_p) {
    $slug = $item[0];

    if ($slug === 'opac') {
        return '<a href="' . site_url('member/pencarian') . '" class="nav-link flex items-center gap-3 transition" title="Cari koleksi buku">'
            . '<i class="fa-solid fa-magnifying-glass w-5 text-center nav-icon"></i>'
            . '<span class="nav-text">Cari Koleksi</span>'
            . '</a>';
    }

    $on   = $active_menu === $slug;
    $warn = $slug === 'member/pelanggaran';

    $cls = 'nav-link flex items-center gap-3 transition';
    if ($on && $warn) {
        $cls .= ' is-active is-warn';
    } elseif ($on) {
        $cls .= ' is-active';
    } elseif ($warn) {
        $cls .= ' is-warn';
    }

    $badge = '';
    if ($warn && $badge_p > 0) {
        $badge = '<span class="nav-text ml-auto inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full bg-red-500 text-white text-[11px] font-bold">' . number_format($badge_p) . '</span>';
    }

    return '<a href="' . site_url($slug) . '" class="' . $cls . '" title="' . esc($item[1]) . '">'
        . '<i class="fa-solid ' . $item[2] . ' w-5 text-center nav-icon"></i>'
        . '<span class="nav-text">' . esc($item[1]) . '</span>'
        . $badge
        . '</a>';
};
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title ?? 'Dashboard') ?> - INLISLite Member</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="icon" href="<?= esc($logo_url) ?>">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } };
</script>
<style>
  body { font-family: 'Inter', sans-serif; background: #f4f6f8; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-thumb { background: #d8dee6; border-radius: 999px; }
  ::-webkit-scrollbar-track { background: transparent; }
  .sidebar { width: 16rem; }
  .main-wrap { margin-left: 16rem; }
  .sidebar.is-collapsed { width: 5rem; }
  .main-wrap.is-collapsed { margin-left: 5rem; }
  .sidebar.is-collapsed .nav-text,
  .sidebar.is-collapsed .group-title { display: none; }
  .sidebar.is-collapsed .nav-link { justify-content: center; padding-left: 0; padding-right: 0; }
  .tab-btn.is-active { background: #fff; color: #ea580c; box-shadow: 0 1px 3px rgba(15,23,42,.12); }

  /* ===== Finexy-style sidebar menu ===== */
  .sidebar nav .nav-link {
    margin: 2px 10px;
    padding: 0.625rem 0.75rem;
    border-left: 0;
    border-radius: 12px;
    color: #4b5563;
    font-weight: 500;
  }
  .sidebar nav .nav-link .nav-icon { color: #9ca3af; transition: color .2s ease; }
  .sidebar nav .nav-link:hover { background: #fff3ee; color: #e85a24; }
  .sidebar nav .nav-link:hover .nav-icon { color: #ff6b35; }
  .sidebar nav .nav-link.is-active {
    background: #ff6b35;
    color: #fff;
    font-weight: 600;
    box-shadow: 0 8px 20px rgba(255, 107, 53, .28);
  }
  .sidebar nav .nav-link.is-active .nav-icon { color: #fff; }
  .sidebar nav .nav-link.is-warn { color: #dc2626; }
  .sidebar nav .nav-link.is-warn .nav-icon { color: #ef4444; }
  .sidebar nav .nav-link.is-warn:hover { background: #fef2f2; color: #dc2626; }
  .sidebar nav .nav-link.is-warn:hover .nav-icon { color: #dc2626; }
  .sidebar nav .nav-link.is-warn.is-active {
    background: #dc2626;
    color: #fff;
    box-shadow: 0 8px 20px rgba(220, 38, 38, .28);
  }
  .sidebar nav .nav-link.is-warn.is-active .nav-icon { color: #fff; }
  .sidebar.is-collapsed nav .nav-link { margin-left: 6px; margin-right: 6px; }

  /* ===== Finexy-style tables ===== */
  .main-wrap table { width: 100%; }
  .main-wrap table thead th {
    background: #f9fafb !important;
    color: #6b7280 !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    letter-spacing: .04em !important;
    text-transform: uppercase !important;
    padding: 13px 18px !important;
    border-bottom: 1px solid #e5e7eb !important;
    white-space: nowrap;
  }
  .main-wrap table tbody > tr { border-top: 0 !important; }
  .main-wrap table tbody td {
    padding: 15px 18px !important;
    border-bottom: 1px solid #f0f1f3 !important;
    color: #374151 !important;
    font-size: 0.8375rem !important;
    vertical-align: middle;
  }
  .main-wrap table tbody tr:last-child td { border-bottom: 0 !important; }
  .main-wrap table tbody tr:hover td { background: #fff3ee !important; }

  /* ===== Finexy: mobile bottom nav ===== */
  #bottomNav a { position: relative; transition: color .2s ease; }
  #bottomNav a.is-active { color: #ff6b35; }
  #bottomNav a.is-active::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 28px;
    height: 3px;
    border-radius: 0 0 4px 4px;
    background: #ff6b35;
  }

  @media (max-width: 767.98px) {
    .sidebar { transform: translateX(-100%); transition: transform .25s ease; width: 16rem; }
    .sidebar.is-open { transform: translateX(0); }
    .sidebar.is-collapsed { width: 16rem; }
    .sidebar.is-collapsed .nav-text,
    .sidebar.is-collapsed .group-title { display: block; }
    .sidebar.is-collapsed .nav-link { justify-content: flex-start; padding-left: 1rem; padding-right: 1rem; }
    .main-wrap, .main-wrap.is-collapsed { margin-left: 0; padding-bottom: 5.75rem; }
    button.btn-hamburger-desktop { display: none !important; }
  }
  @media (min-width: 768px) {
    .sidebar, .main-wrap { transition: width .25s ease, margin-left .25s ease; }
  }
</style>
</head>
<body class="text-gray-800 antialiased">

<header class="sticky top-0 z-50 h-16 bg-white shadow-sm flex items-center gap-3 px-4 sm:px-5">
  <button id="btnSidebar" type="button" aria-label="Buka atau tutup menu" aria-expanded="true"
          class="btn-hamburger-desktop shrink-0 w-10 h-10 rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-800 flex items-center justify-center transition">
    <i class="fa-solid fa-bars"></i>
  </button>

  <a href="<?= site_url('dashboard') ?>" class="shrink-0 flex items-center gap-2.5 select-none">
    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 text-white shadow-sm flex items-center justify-center overflow-hidden">
      <?php if ($logo !== ''): ?>
        <img src="<?= esc($logo_url) ?>" alt="Logo" class="w-full h-full object-cover bg-white">
      <?php else: ?>
        <i class="fa-solid fa-book-open text-sm"></i>
      <?php endif; ?>
    </span>
    <span class="truncate text-sm sm:text-[15px] font-bold text-gray-900 tracking-tight"><?= esc($nama_perpustakaan) ?></span>
  </a>

  <div class="hidden md:flex flex-1 justify-center px-2">
    <div class="relative w-full max-w-xl">
      <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
      <input id="searchInput" type="search" autocomplete="off" placeholder="Cari koleksi buku..."
             aria-label="Pencarian cepat koleksi"
             aria-haspopup="listbox" aria-expanded="false" aria-controls="quickResults"
             data-endpoint="<?= site_url('member/quick-search') ?>"
             data-opac="<?= site_url('opac') ?>"
             class="w-full rounded-full bg-gray-100 border-none pl-11 pr-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:bg-white transition">
      <div id="searchDropdown" class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden z-50">
        <div id="quickResults" class="max-h-96 overflow-y-auto divide-y divide-gray-50" role="listbox" aria-label="Hasil pencarian cepat"></div>
        <div id="quickEmpty" class="hidden px-4 py-6 text-center text-sm text-gray-400">
          <i class="fa-regular fa-face-frown block mb-2 text-lg"></i>
          Tidak ada koleksi ditemukan.
        </div>
        <a id="quickAll" href="<?= site_url('opac') ?>" class="flex items-center justify-between gap-2 px-4 py-3 bg-gray-50 hover:bg-orange-50 text-sm font-semibold text-orange-600 border-t border-gray-100 transition">
          <span>Lihat semua hasil di OPAC</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="ml-auto flex items-center gap-3 sm:gap-4">
    <span id="liveDate" class="hidden lg:block text-sm text-gray-500 whitespace-nowrap">&nbsp;</span>
    <div class="relative">
      <button id="btnProfileMenu" type="button" aria-label="Menu profil" aria-haspopup="true" aria-expanded="false"
              class="flex items-center gap-2.5 pl-1 pr-2 py-1 rounded-full hover:bg-gray-100 transition">
        <span class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 text-white text-xs font-bold flex items-center justify-center ring-2 ring-orange-100 overflow-hidden">
          <?php if ($foto_url !== ''): ?>
            <img src="<?= esc($foto_url) ?>" alt="" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
          <?php else: ?>
            <?= esc($inisial) ?>
          <?php endif; ?>
        </span>
        <span class="hidden sm:block text-left leading-tight">
          <span class="block text-sm font-semibold text-gray-800"><?= esc($active) ?></span>
          <span class="block text-[11px] text-gray-400">Anggota</span>
        </span>
        <i class="hidden sm:block fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
      </button>
      <div id="profileDropdown" class="hidden absolute right-0 top-full mt-2 w-60 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden z-50">
        <div class="px-4 py-3 border-b border-gray-100">
          <p class="text-sm font-bold text-gray-900 truncate"><?= esc($active) ?></p>
          <p class="text-xs text-gray-400 truncate"><?= esc((string) ($user->username ?? '')) ?></p>
        </div>
        <a href="<?= site_url('user/profile') ?>" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-orange-50 transition" title="Profil">
          <i class="fa-solid fa-user-gear w-4 text-center text-gray-400"></i><span>Profil</span>
        </a>
        <a href="<?= site_url('logout') ?>" class="flex items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition border-t border-gray-100" title="Keluar">
          <i class="fa-solid fa-sign-out-alt w-4 text-center"></i><span>Keluar</span>
        </a>
      </div>
    </div>
  </div>
</header>

<div id="overlay" class="hidden fixed inset-0 bg-black/40 z-30 md:hidden"></div>

<aside id="sidebar" class="sidebar fixed top-16 bottom-0 left-0 z-40 bg-white border-r border-gray-200 overflow-y-auto pb-8">
  <nav class="py-3 text-sm">
    <div class="group-title px-4 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Menu Utama</div>
    <?php foreach ($menu_utama as $item): ?>
      <?= $menu_item($item) ?>
    <?php endforeach; ?>

    </nav>
</aside>

<!-- ===== Mobile Bottom Navbar ===== -->
<nav id="bottomNav" class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-gray-200 select-none" aria-label="Navigasi bawah">
  <div class="grid grid-cols-5 items-stretch h-[60px]">
    <a href="<?= site_url('dashboard') ?>" data-nav="dashboard"
       class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-gray-500 hover:text-orange-600 transition">
      <i class="fa-solid fa-house text-[17px]"></i><span>Dasbor</span>
    </a>
    <a href="<?= site_url('member/pencarian') ?>" aria-label="Pencarian koleksi"
       class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-gray-500 hover:text-orange-600 transition">
      <i class="fa-solid fa-magnifying-glass text-[17px]"></i><span>Cari</span>
    </a>
    <div class="relative flex items-start justify-center">
      <button id="btnOpenCard" type="button" aria-label="Tampilkan Kartu Anggota" aria-haspopup="dialog" data-open-card
              class="absolute -top-4 w-14 h-14 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 text-white shadow-lg shadow-orange-500/40 ring-4 ring-white flex flex-col items-center justify-center active:scale-95 transition">
        <i class="fa-solid fa-qrcode text-lg"></i>
        <span class="text-[9px] font-bold leading-none mt-0.5">Kartu</span>
      </button>
    </div>
    <a href="<?= site_url('member/riwayat') ?>" data-nav="member/riwayat"
       class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-gray-500 hover:text-orange-600 transition">
      <i class="fa-solid fa-book-open text-[17px]"></i><span>Pinjaman</span>
    </a>
    <button id="btnOpenMore" type="button" aria-label="Menu lainnya" aria-haspopup="true" aria-expanded="false"
            class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-gray-500 hover:text-orange-600 transition">
      <i class="fa-solid fa-ellipsis-vertical text-[17px]"></i><span>Lainnya</span>
    </button>
  </div>
</nav>

<!-- ===== Drawer "Lainnya" ===== -->
<div id="moreDrawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Menu lainnya">
  <div class="absolute inset-0 bg-black/40" data-close-more></div>
  <div class="absolute bottom-0 inset-x-0 bg-white rounded-t-3xl shadow-2xl overflow-hidden max-h-[78vh]">
    <div class="sticky top-0 bg-white px-5 pt-3 pb-3 border-b border-gray-100 flex items-center justify-between">
      <p class="text-sm font-bold text-gray-900"><i class="fa-solid fa-bars-staggered mr-2 text-orange-500"></i>Menu Lainnya</p>
      <button type="button" data-close-more aria-label="Tutup menu" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 flex items-center justify-center transition">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="p-3 space-y-1 overflow-y-auto">
      <a href="<?= site_url('member/pencarian') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-magnifying-glass"></i></span>
        Cari Koleksi
      </a>
      <a href="<?= site_url('member/pelanggaran') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-triangle-exclamation"></i></span>
        Pelanggaran
      </a>
      <a href="<?= site_url('member/wishlist') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-star"></i></span>
        Wishlist
      </a>
      <a href="<?= site_url('member/partisipasi') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-hand-holding-heart"></i></span>
        Partisipasi Anggota
      </a>
      <a href="<?= site_url('user/profile') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-user-gear"></i></span>
        Profil
      </a>
      <a href="<?= site_url('user/password/change') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition">
        <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center"><i class="fa-solid fa-key"></i></span>
        Ganti Password
      </a>
      <a href="<?= site_url('logout') ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
        <span class="w-9 h-9 rounded-full bg-red-50 text-red-500 flex items-center justify-center"><i class="fa-solid fa-sign-out-alt"></i></span>
        Keluar
      </a>
    </div>
  </div>
</div>

<!-- ===== Bottom-Sheet "Kartu Saya" ===== -->
<div id="cardSheet" class="hidden fixed inset-0 z-[60]" role="dialog" aria-modal="true" aria-label="Kartu Anggota">
  <div class="absolute inset-0 bg-black/55" data-close-card></div>
  <div class="absolute bottom-0 inset-x-0" data-card-panel>
    <div class="bg-white rounded-t-3xl shadow-2xl p-5 pb-8">
      <div class="mx-auto w-10 h-1.5 rounded-full bg-gray-200 mb-3"></div>
      <div class="flex items-center justify-between mb-4">
        <p class="text-sm font-bold text-gray-900">Kartu Anggota</p>
        <button type="button" data-close-card aria-label="Tutup kartu" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 flex items-center justify-center transition">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="rounded-3xl bg-gradient-to-br from-orange-400 to-orange-600 text-white p-5 shadow-lg shadow-orange-500/25">
        <div class="flex items-center gap-4">
          <span class="shrink-0 w-16 h-16 rounded-full ring-4 ring-white/40 overflow-hidden bg-white/25 flex items-center justify-center text-white text-2xl font-bold">
            <?php if ($foto_url !== ''): ?>
              <img src="<?= esc($foto_url) ?>" alt="Foto anggota" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
            <?php else: ?>
              <?= esc($inisial) ?>
            <?php endif; ?>
          </span>
          <div class="min-w-0 flex-1">
            <p class="text-[10px] font-medium uppercase tracking-wider text-orange-100/90">Kartu Anggota</p>
            <h3 class="mt-0.5 text-lg font-bold leading-snug truncate"><?= esc($active) ?></h3>
            <p class="mt-0.5 text-sm text-orange-50">Tipe: <?= esc($m_tipe) ?></p>
            <p class="text-sm text-orange-50">No. Anggota: <?= esc($m_no) ?></p>
          </div>
        </div>

        <div class="mt-5 flex items-end justify-between gap-4">
          <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 border border-orange-200 px-3 py-1 text-[11px] font-bold text-orange-700">
              <span class="w-1.5 h-1.5 rounded-full <?= $m_status === 'Aktif' ? 'bg-green-500' : 'bg-red-500' ?>"></span><?= esc($m_status) ?>
            </span>
            <p class="text-xs text-orange-50/90">Tunjukkan QR ini ke petugas perpustakaan saat bertransaksi.</p>
          </div>
          <div class="shrink-0 bg-white rounded-2xl p-2.5 shadow-md">
            <?php if ($qrcode_src !== ''): ?>
              <img src="<?= esc($qrcode_src) ?>" alt="QR Anggota" class="block w-[150px] h-[150px]">
            <?php else: ?>
              <div class="w-[150px] h-[150px] flex items-center justify-center text-gray-300 text-4xl">
                <i class="fa-solid fa-qrcode"></i>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="mt-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs font-bold text-gray-900 uppercase tracking-wide">Rincian Akun</p>
        <ul class="mt-1 divide-y divide-dashed divide-gray-200 text-sm">
          <li class="flex items-center justify-between gap-3 py-2.5">
            <span class="text-gray-500">Tipe Keanggotaan</span>
            <span class="font-semibold text-gray-900 text-right"><?= esc($m_tipe) ?></span>
          </li>
          <li class="flex items-center justify-between gap-3 py-2.5">
            <span class="text-gray-500">Tanggal Terdaftar</span>
            <span class="font-semibold text-gray-900 text-right"><?= esc($m_tgl_daftar) ?></span>
          </li>
          <li class="flex items-center justify-between gap-3 py-2.5">
            <span class="text-gray-500">Berlaku s/d</span>
            <span class="font-semibold text-gray-900 text-right"><?= esc($m_tgl_expired) ?></span>
          </li>
          <li class="flex items-center justify-between gap-3 py-2.5">
            <span class="text-gray-500">Batas Maksimal Pinjam</span>
            <span class="font-semibold text-gray-900 text-right"><?= number_format($m_max_pinjam) ?> Buku</span>
          </li>
        </ul>
      </div>

      <p class="mt-4 text-center text-sm font-semibold text-orange-600 flex items-center justify-center gap-2">
        <i class="fa-solid fa-qrcode"></i> Tunjukkan QR kepada petugas saat bertransaksi.
      </p>
    </div>
  </div>
</div>

<main class="main-wrap min-h-screen">
