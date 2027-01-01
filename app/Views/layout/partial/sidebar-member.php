<?php
$db = db_connect();
$logoRow = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
$logo = $logoRow ? $logoRow->Value : null;
$user = user();
$memberId = session('member_id') ?: (isset($user->member_id) ? $user->member_id : null);
?>
<!-- Sidebar Member - Finexy Style -->
<aside class="sidebar-dash" id="sidebar">
  <div class="sidebar-dash-header">
    <a href="<?= site_url('dashboard') ?>" class="sidebar-dash-logo">
      <?php if ($logo): ?>
        <img src="<?= base_url('assets/img/logo/' . $logo) ?>" alt="Logo" class="logo-img">
      <?php else: ?>
        <span class="logo-text">JENDELA</span>
      <?php endif; ?>
    </a>
    <button class="sidebar-dash-close" id="btnCloseSidebar" aria-label="Tutup sidebar">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <nav class="sidebar-dash-nav">
    <div class="nav-section">
      <div class="nav-title">MENU UTAMA</div>
      <ul class="nav-list">
        <li class="nav-item <?= uri_string() == 'dashboard' || uri_string() == 'member/beranda' ? 'active' : '' ?>">
          <a href="<?= site_url('dashboard') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-home"></i></span>
            <span class="nav-label">Dashboard (Ringkasan Akun)</span>
          </a>
        </li>
        <li class="nav-item <?= (strpos(uri_string(), 'opac') === 0 || strpos(uri_string(), 'pencarian') !== false || strpos(uri_string(), 'cari') !== false) ? 'active' : '' ?>">
          <a href="<?= site_url('opac') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-search"></i></span>
            <span class="nav-label">Cari Buku</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="nav-section">
      <div class="nav-title">LAYANAN MANDIRI</div>
      <ul class="nav-list">
        <li class="nav-item <?= strpos(uri_string(), 'peminjaman-aktif') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/peminjaman-aktif') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-book-open"></i></span>
            <span class="nav-label">Peminjaman Aktif</span>
          </a>
        </li>
        <li class="nav-item <?= strpos(uri_string(), 'riwayat-peminjaman') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/riwayat-peminjaman') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-history"></i></span>
            <span class="nav-label">Riwayat Peminjaman</span>
          </a>
        </li>
        <li class="nav-item <?= strpos(uri_string(), 'denda') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/denda') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-exclamation-circle"></i></span>
            <span class="nav-label">Denda & Pelanggaran</span>
          </a>
        </li>
        <li class="nav-item <?= strpos(uri_string(), 'reservasi') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/reservasi') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-calendar-check"></i></span>
            <span class="nav-label">Pemesanan / Reservasi</span>
          </a>
        </li>
        <li class="nav-item <?= strpos(uri_string(), 'koleksi-tersimpan') !== false || strpos(uri_string(), 'bookmark') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/koleksi-tersimpan') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-bookmark"></i></span>
            <span class="nav-label">Koleksi Tersimpan (Bookmark)</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="nav-section">
      <ul class="nav-list">
        <li class="nav-item <?= strpos(uri_string(), 'usulan-koleksi') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/usulan-koleksi') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-lightbulb"></i></span>
            <span class="nav-label">Usulan Koleksi</span>
          </a>
        </li>
        <li class="nav-item <?= strpos(uri_string(), 'sumbang-buku') !== false ? 'active' : '' ?>">
          <a href="<?= site_url('member/sumbang-buku') ?>" class="nav-link">
            <span class="nav-icon"><i class="fas fa-gift"></i></span>
            <span class="nav-label">Sumbang Buku</span>
          </a>
        </li>

      </ul>
    </div>
  </nav>
</aside>
