<?php
// Branding: partial ini di-include oleh layout sehingga variabel lokal layout
// tidak terlihat di sini — isi sendiri bila controller tidak mengirimkannya.
if (! isset($nama_perpustakaan) || ! isset($logo)) {
    $hdrDb = db_connect();
    $logo = $hdrDb->table('settingparameters')->where('Name', 'Logo')->get()->getRow()->Value ?? '';
    $nama_perpustakaan = $hdrDb->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
}

// Nama akun member untuk panel profil (pojok kanan atas)
$hdrName = trim((string) ($anggota->nama_lengkap ?? ''));
if ($hdrName === '') {
    $hdrName = trim((string) ($member->Fullname ?? ''));
}
if ($hdrName === '') {
    if (! function_exists('get_member')) {
        helper('anggota');
    }
    if (function_exists('get_member') && function_exists('user') && user()) {
        $hdrMemberRow = get_member((string) user()->username);
        $hdrName = trim((string) ($hdrMemberRow->Fullname ?? ''));
    }
}
if ($hdrName === '') {
    $hdrName = trim(((string) (user()->first_name ?? '')) . ' ' . ((string) (user()->last_name ?? '')));
}
if ($hdrName === '') {
    $hdrName = (string) (user()->username ?? 'Anggota');
}

$avatarFile = !empty(user()->avatar) ? ROOTPATH . 'public/uploads/user/' . user()->avatar : null;
$avatarImg  = ($avatarFile && file_exists($avatarFile)) ? base_url('uploads/user/' . user()->avatar) : base_url('themes/uigniter/images/avatars/2.jpg');
$displayRole = ucfirst((string) (user()->category ?? 'member'));
?>
<style>
@media (max-width: 991.98px){
  .btn-toggle-hide-mobile{display:none !important;}
}
</style>

<nav class="navbar-dash">
  <div class="navbar-dash-left">
    <button class="sidebar-toggle-dash btn-toggle-hide-mobile" id="btnToggleSidebar" aria-label="Toggle sidebar">
      <i class="fas fa-bars"></i>
    </button>
    <a href="<?= base_url('dashboard') ?>" class="navbar-dash-brand">
      <img src="<?= !empty($logo) ? base_url('uploads/branch/' . $logo) : base_url('assets/img/logo-inlislite-icon.png') ?>" alt="Logo">
      <div style="min-width:0">
        <div class="brand-name"><?= $nama_perpustakaan ?></div>
        <div class="brand-addr">INLISLite 3.3</div>
      </div>
    </a>
  </div>
  <div class="navbar-dash-end">
    <div class="header-clock" id="clockContainer">
      <span class="clock-date" id="currentDate">-- --- ----</span>
      <span class="clock-time" id="currentTime">00:00:00</span>
    </div>
    <div class="user-dropdown-wrap">
      <button class="user-dropdown-btn" id="btnUserDropdown" aria-label="User menu">
        <img width="36" height="36" class="rounded-circle" src="<?= $avatarImg ?>" style="object-fit:cover;" alt="">
        <span class="profile-info">
          <span class="profile-name"><?= esc($hdrName) ?></span>
          <span class="profile-role"><?= esc($displayRole) ?></span>
        </span>
      </button>

    </div>
  </div>
</nav>
