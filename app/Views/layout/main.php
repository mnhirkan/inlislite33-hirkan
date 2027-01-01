<?php
helper(['parameter']);
$request = service('request');
$db = db_connect();
$logo = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow()->Value ?? '';
$nama_perpustakaan = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
$alamat_perpustakaan = $db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow()->Value ?? '';
$segment1 = $request->getUri()->getSegment(1) ?? 'dashboard';
$segment2 = $request->getUri()->getSegment(2) ?? '';
$page_title = ucfirst($segment2 ?: $segment1);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= $title ?? $page_title . ' - ' . $nama_perpustakaan; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" href="<?= !empty($logo) ? base_url('uploads/branch/' . $logo) : base_url('assets/img/logo-inlislite-icon.png') ?>">
  <link rel="stylesheet" href="<?= base_url('themes/uigniter'); ?>/css/base.css">
  <?= $this->include('App\Views\layout\partial\style'); ?>
  <?= $this->include('App\Views\layout\partial\style_custom'); ?>
  <style>
*, ::before, ::after { box-sizing: border-box; }
body {
  margin: 0; font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  background: #f1f5f9; overflow-x: hidden;
}

/* --- NAVBAR --- */
.navbar-dash {
  position: fixed; top: 0; left: 0; right: 0; z-index: 1030;
  height: 60px; background: #fff;
  border-bottom: 1px solid #e2e8f0;
  display: flex; align-items: center; justify-content: space-between;
  padding: 0 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,.05);
}
.navbar-dash-left {
  display: flex; align-items: center; gap: 12px;
  flex: 1; min-width: 0;
}
.navbar-dash-brand {
  display: flex; align-items: center; gap: 10px;
  color: #0f172a; text-decoration: none;
  min-width: 0;
}
.navbar-dash-brand img {
  width: 36px; height: 36px; border-radius: 8px; object-fit: contain;
  flex-shrink: 0;
}
.navbar-dash-brand .brand-name {
  font-weight: 700; font-size: 1rem; color: #0f172a;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.navbar-dash-brand .brand-addr {
  font-size: .75rem; color: #64748b;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.navbar-dash-end { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

/* user dropdown */
.user-dropdown-btn {
  display: flex; align-items: center; gap: 8px;
  padding: 6px 10px; border: none; background: none;
  border-radius: 8px; cursor: pointer;
  font-size: .875rem; color: #475569;
  transition: background .15s;
}
.user-dropdown-btn:hover { background: #f1f5f9; }
.user-dropdown-btn:focus { outline: none; background: #f1f5f9; }
.user-dropdown-menu {
  display: none; position: absolute; top: 100%; right: 0;
  background: #fff; border: 1px solid #e2e8f0;
  border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,.1);
  padding: 6px; min-width: 180px; z-index: 1040;
  margin-top: 6px;
}
.user-dropdown-menu.show { display: block; }
.user-dropdown-menu a {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; border-radius: 8px;
  color: #475569; text-decoration: none; font-size: .875rem;
  transition: background .15s;
}
.user-dropdown-menu a:hover { background: #f1f5f9; color: #0f172a; }
.user-dropdown-menu a i { width: 18px; text-align: center; font-size: 1rem; }
.user-dropdown-menu .divider {
  height: 1px; background: #e2e8f0; margin: 4px 0;
}
.user-dropdown-wrap { position: relative; }

/* --- TOGGLE --- */
.sidebar-toggle-dash {
  background: none; border: none; font-size: 1.25rem;
  color: #475569; cursor: pointer; padding: 8px;
  border-radius: 8px; display: flex; align-items: center;
  transition: background .15s;
}
.sidebar-toggle-dash:hover { background: #f1f5f9; }

/* --- OVERLAY --- */
.sidebar-overlay-dash {
  display: none; position: fixed; inset: 0; top: 60px;
  background: rgba(0,0,0,.3); z-index: 1019;
}

/* --- SIDEBAR --- */
.sidebar-dash {
  position: fixed; top: 60px; left: 0; bottom: 0; z-index: 1020;
  width: 270px; background: #fff;
  border-right: 1px solid #e2e8f0;
  overflow-y: auto; padding: 12px 0;
  transform: translateX(-100%);
  transition: transform .25s ease;
}

/* --- MAIN CONTENT --- */
.main-dash {
  margin-top: 60px; min-height: calc(100vh - 60px);
  padding: 24px;
  transition: margin-left .25s ease;
}

/* --- DESKTOP --- */
@media (min-width: 992px) {
  .sidebar-dash { transform: translateX(0); }
  .sidebar-dash.closed { transform: translateX(-100%); }
  .main-dash { margin-left: 270px; }
  .main-dash.sidebar-closed { margin-left: 0; }
}

/* --- MOBILE --- */
@media (max-width: 991px) {
  .sidebar-dash.open { transform: translateX(0); }
  .sidebar-overlay-dash.show { display: block; }
  .main-dash { padding: 16px; }
}

/* --- INNER SIDEBAR MENU OVERRIDES --- */
.sidebar-dash .sidebar-argon {
  all: unset; display: block;
  width: auto; height: auto; position: static;
  background: transparent; box-shadow: none;
  border-radius: 0; padding: 0; overflow: visible;
}
.sidebar-dash .sidebar-brand { padding: 8px 20px 16px; border-bottom: 1px solid #e2e8f0; margin-bottom: 8px; }
.sidebar-dash .sidebar-brand > div img { width: 50px !important; height: 50px !important; border-radius: 12px; margin-bottom: 8px !important; }
.sidebar-dash .brand-text { font-size: 1rem; font-weight: 700; color: #0f172a; }
.sidebar-dash .nav-menu-argon { list-style: none; padding: 0; margin: 0; }
.sidebar-dash .nav-menu-argon li a {
  display: flex; align-items: center; gap: 12px;
  padding: 10px 20px; color: #475569;
  text-decoration: none; font-size: .875rem;
  border-radius: 0; margin: 0;
  transition: background .15s;
}
.sidebar-dash .nav-menu-argon li a:hover,
.sidebar-dash .nav-menu-argon li a.active {
  background: #f1f5f9; color: #0f172a;
}
.sidebar-dash .nav-menu-argon li a i {
  width: 20px; text-align: center; font-size: 1rem;
  background: none; box-shadow: none; border-radius: 0; margin: 0; color: inherit;
}
.sidebar-dash .nav-menu-argon li a.active i { background: none; color: inherit; }
.sidebar-dash .nav-label-argon {
  font-size: .7rem; font-weight: 600; color: #94a3b8;
  text-transform: uppercase; letter-spacing: .05em;
  padding: 16px 20px 4px;
}
.sidebar-dash .sidebar-toggle { display: none; }
.sidebar-dash .sidebar-footer { padding: 12px 20px; border-top: 1px solid #e2e8f0; margin-top: 8px; display: flex; align-items: center; gap: 10px; }
.sidebar-dash .sidebar-footer img { width: 30px; height: 30px; border-radius: 50%; }
.sidebar-dash .sidebar-footer strong { font-size: .8125rem; color: #0f172a; display: block; }
.sidebar-dash .sidebar-footer a { font-size: .75rem; }
.sidebar-dash .submenu-argon { list-style: none; padding: 0; margin: 0; padding-left: 20px; display: none; }
.sidebar-dash .has-submenu.open > .submenu-argon { display: block; }
.sidebar-dash .caret { margin-left: auto; font-size: .75rem; transition: transform .2s; }
.sidebar-dash .has-submenu.open .caret { transform: rotate(180deg); }
@media (max-width: 991px) {
  .sidebar-dash .sidebar-footer img { width: 34px; height: 34px; }
}
@media (max-width: 576px) {
  .navbar-dash-brand .brand-addr { display: none; }
}
/* hide breadcrumb di semua halaman */
.breadcrumb, [aria-label="breadcrumb"] { display: none !important; }

/* ============== CORPORATE THEME ============== */
body {
  background: #f1f5f9 !important;
}
::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: #f1f5f9; }
::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
.sidebar-dash::-webkit-scrollbar { width: 4px; }

/* Sidebar: active state */
.sidebar-dash .nav-menu-argon li a.active {
  background: var(--fx-primary-soft); color: var(--fx-primary); font-weight: 600;
}
.sidebar-dash .nav-menu-argon li a.active i { color: var(--fx-primary); }

/* Cards */
.card {
  border: 1px solid #e2e8f0 !important;
  border-radius: .5rem !important;
  overflow: hidden;
}
.card-header {
  background: #f8fafc !important;
  color: #1e293b !important;
  border-bottom: 1px solid #e2e8f0 !important;
  font-weight: 600 !important;
}

/* Tables */
.table thead th {
  background: #f1f5f9 !important;
  color: #1e293b !important;
  font-weight: 600 !important;
  text-transform: uppercase;
  font-size: .8rem !important;
  letter-spacing: .3px;
  border-bottom: 2px solid #e2e8f0 !important;
  padding: 12px 16px !important;
}
.table tbody tr:hover { background: #f8fafc !important; }

/* Buttons */
.btn {
  border-radius: .375rem !important;
  font-weight: 600 !important;
}
.btn-primary { background-color: var(--fx-primary) !important; border: none !important; }
.btn-success { background-color: #15803d !important; border: none !important; color: #fff !important; }
.btn-info { background-color: #0369a1 !important; border: none !important; color: #fff !important; }
.btn-warning { background-color: #b45309 !important; border: none !important; color: #fff !important; }
.btn-danger { background-color: #b91c1c !important; border: none !important; }

/* Badges */
.badge { font-weight: 600 !important; padding: 4px 10px !important; border-radius: 4px !important; }
.badge.bg-primary { background-color: var(--fx-primary) !important; }
.badge.bg-success { background-color: #15803d !important; color: #fff !important; }
.badge.bg-warning { background-color: #b45309 !important; color: #fff !important; }
.badge.bg-danger { background-color: #b91c1c !important; }
.badge.bg-info { background-color: #0369a1 !important; }

/* Pagination */
.pagination .page-link {
  border-radius: .375rem !important; margin: 0 3px;
  border: 1px solid #e2e8f0 !important; color: #475569 !important; font-weight: 600;
  background: #fff;
}
.pagination .page-item.active .page-link {
  background: var(--fx-primary) !important;
  border-color: var(--fx-primary) !important;
  color: #fff !important;
}
.pagination .page-link:hover {
  background: #eff6ff !important;
  border-color: #dbeafe !important;
  color: var(--fx-primary) !important;
}

/* Tabs */
.nav-tabs { border-bottom: 1px solid #e2e8f0 !important; }
.nav-tabs .nav-link { border: none !important; border-bottom: 2px solid transparent !important; border-radius: 0 !important; font-weight: 600 !important; color: #64748b !important; padding: 10px 20px !important; }
.nav-tabs .nav-link:hover { color: var(--fx-primary) !important; }
.nav-tabs .nav-link.active {
  background: transparent !important;
  color: var(--fx-primary) !important;
  border-bottom: 2px solid var(--fx-primary) !important;
}

/* Modals */
.modal-content { border: 1px solid #e2e8f0 !important; border-radius: .75rem !important; overflow: hidden; }
.modal-header {
  background: #f8fafc !important;
  color: #1e293b !important;
  border-bottom: 1px solid #e2e8f0 !important;
}
.modal-header .btn-close { opacity: .7; }

/* Alerts */
.alert { border-radius: .5rem !important; border-left: 4px solid !important; }
.alert-primary { background: #eff6ff !important; border-left-color: var(--fx-primary) !important; }
.alert-success { background: #f0fdf4 !important; border-left-color: #15803d !important; }
.alert-warning { background: #fffbeb !important; border-left-color: #b45309 !important; }
.alert-danger { background: #fef2f2 !important; border-left-color: #b91c1c !important; }

/* Dropdowns */
.dropdown-menu { border: 1px solid #e2e8f0 !important; border-radius: .5rem !important; box-shadow: 0 4px 12px rgba(15,23,42,.08) !important; }
.dropdown-item { border-radius: .375rem !important; }
.dropdown-item:hover { background: #f1f5f9 !important; }

/* Forms */
.form-control, .form-select { border-radius: .375rem !important; border: 1px solid #e2e8f0 !important; }
.form-control:focus, .form-select:focus { border-color: #2563eb !important; box-shadow: 0 0 0 3px rgba(37,99,235,.12) !important; }

/* List group */
.list-group-item { border-color: #f1f5f9 !important; }
.list-group-item:hover { background: #f8fafc !important; }

/* Progress */
.progress { border-radius: 50px !important; background: #e2e8f0 !important; }
.progress-bar { background: var(--fx-primary) !important; }

/* ============== NAVBAR ANGGOTA ============== */
#app-header { min-height: 60px; }

/* ============== SIDEBAR ANGGOTA ============== */
.sidebar-dash .sidebar-dash-header {
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
  padding: 10px 20px 16px; border-bottom: 1px solid #e2e8f0; margin-bottom: 6px;
}
.sidebar-dash .sidebar-dash-logo { display: inline-flex; align-items: center; text-decoration: none; }
.sidebar-dash .sidebar-dash-logo img { width: 48px; height: 48px; border-radius: 12px; object-fit: contain; }
.sidebar-dash .sidebar-dash-logo .logo-text { font-weight: 700; letter-spacing: .12em; color: #0f172a; }
.sidebar-dash .sidebar-dash-close {
  display: none; align-items: center; justify-content: center;
  width: 32px; height: 32px; padding: 0; cursor: pointer;
  background: none; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569;
}
.sidebar-dash .sidebar-dash-close:hover { background: #f1f5f9; color: #0f172a; }
.sidebar-dash .sidebar-dash-nav { padding-bottom: 8px; }
.sidebar-dash .nav-title {
  font-size: .7rem; font-weight: 600; color: #94a3b8;
  text-transform: uppercase; letter-spacing: .05em; padding: 16px 20px 6px;
}
.sidebar-dash .nav-list { list-style: none; margin: 0; padding: 0; }
.sidebar-dash .nav-item .nav-link {
  display: flex; align-items: center; gap: 12px;
  padding: 10px 20px; color: #475569; text-decoration: none;
  font-size: .875rem; transition: background .15s ease, color .15s ease;
}
.sidebar-dash .nav-item .nav-link:hover { background: #f1f5f9; color: #0f172a; }
.sidebar-dash .nav-item.active > .nav-link {
  background: var(--fx-primary-soft); color: var(--fx-primary); font-weight: 600;
}
.sidebar-dash .nav-item.active > .nav-link .nav-icon { color: var(--fx-primary); }
.sidebar-dash .nav-icon {
  width: 20px; flex-shrink: 0;
  display: inline-flex; align-items: center; justify-content: center;
}
.sidebar-dash .nav-icon i { color: inherit; }
@media (max-width: 991.98px) {
  .sidebar-dash .sidebar-dash-close { display: inline-flex; }
}
</style>
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-admin.css?v=4">
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-admin-pages.css?v=2">
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-core.css?v=2">
<?= $this->renderSection('style') ?>
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-table-ui.css?v=3">
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-mobile.css?v=2">

<style>
@media (max-width: 767.98px){
  .bottom-nav{position:fixed;left:0;right:0;bottom:0;z-index:1050;background:#fff;border-top:1px solid #e5e7eb;display:flex;justify-content:space-around;padding:.35rem .25rem;}
  .bn-item{flex:1;text-align:center;color:#475569;text-decoration:none;font-size:.75rem;display:flex;flex-direction:column;gap:.25rem;align-items:center;}
  .bn-item.active{color:#FF6B35;}
  .bn-icon{font-size:1.1rem;line-height:1;}
  body{padding-bottom:64px;}
}
</style>
</head>
<body data-theme="finexy">

<?php
$isMember = (bool) session()->get('member_id')
    || (bool) session()->get('anggota_id')
    || (bool) session()->get('is_member')
    || (function_exists('is_member') && is_member('anggota'));
?>
<?php if ($isMember): ?>
<?= $this->include('App\Views\layout\partial\navbar-member'); ?>
<?php else: ?>
<nav class="navbar-dash">
  <div class="navbar-dash-left">
    <button class="sidebar-toggle-dash" id="btnToggleSidebar" aria-label="Toggle sidebar">
      <i class="fas fa-bars"></i>
    </button>
    <a href="<?= base_url('dashboard') ?>" class="navbar-dash-brand">
      <img src="<?= !empty($logo) ? base_url('uploads/branch/' . $logo) : base_url('assets/img/logo-inlislite-icon.png') ?>" alt="Logo">
      <div style="min-width:0">
        <div class="brand-name"><?= $nama_perpustakaan ?></div>
        <div class="brand-addr"><?= $alamat_perpustakaan ?></div>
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
        <?php
          $currUser = function_exists('user') ? user() : null;
          $avatarFile = (!empty($currUser) && !empty($currUser->avatar)) ? ROOTPATH.'public/uploads/user/'.$currUser->avatar : null;
          $avatarImg = ($avatarFile && file_exists($avatarFile)) ? base_url('uploads/user/'.$currUser->avatar) : base_url('themes/uigniter/images/avatars/2.jpg');
          $displayName = trim(($currUser->first_name ?? '') . ' ' . ($currUser->last_name ?? '')) ?: (session()->get('username') ?? 'User');
          $displayRole = ucfirst(($currUser->category ?? 'admin'));
        ?>
        <img width="36" height="36" class="rounded-circle" src="<?= $avatarImg ?>" style="object-fit:cover;" alt="">
        <span class="profile-info">
          <span class="profile-name"><?= esc($displayName) ?></span>
          <span class="profile-role"><?= esc($displayRole) ?></span>
        </span>
      </button>
      <div class="user-dropdown-menu" id="userDropdownMenu">
        <a href="<?= base_url('user/profile') ?>"><i class="fas fa-user-circle"></i> Profil</a>
        <a href="<?= base_url('user/password/change') ?>"><i class="fas fa-key"></i> Ganti Password</a>
        <div class="divider"></div>
        <a href="<?= base_url('logout') ?>" style="color:#ef4444"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>

<div class="sidebar-overlay-dash" id="sidebarOverlay"></div>

<button class="sidebar-collapse-btn" id="btnCollapseSidebar" title="Ciutkan / perbesar menu" aria-label="Toggle sidebar collapse">
  <i class="fas fa-chevron-left"></i>
</button>

<?php ob_start(); ?>
	<?= $this->renderSection('sidebar', true) ?>
	<?php $__sidebarContent = ob_get_clean(); ?>
	<?php if (trim($__sidebarContent) !== ''): ?>
	<aside class="sidebar-dash" id="sidebar">
		<?= $__sidebarContent ?>
	</aside>
	<?php elseif ($isMember): ?>
	<?= $this->include('App\Views\layout\partial\sidebar-member'); ?>
	<?php else: ?>
	<aside class="sidebar-dash" id="sidebar">
		<?= $this->include('App\Views\layout\partial\sidebar'); ?>
	</aside>
	<?php endif; ?>

<main class="main-dash" id="mainContent">
  <?= $this->renderSection('page') ?>
  <footer class="footer-dash-credit" style="margin-top:24px;padding:14px 16px;text-align:center;font-size:.8125rem;color:#64748b;border-top:1px solid #e2e8f0;background:#fff;border-radius:8px;">
    Modifikasi oleh: <a href="https://wa.me/6287855887556" target="_blank" rel="noopener noreferrer" style="color:#0f766e;font-weight:600;text-decoration:none;">Hirkan Librarian 087855887556</a>
    <div style="margin-top:4px;">Lisensi: Inlislite - Perpusnas RI</div>
  </footer>
</main>

<!-- Core Scripts -->
<!-- LINE_ANCHOR_1000 -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="<?= base_url('assets/js'); ?>/bootstrap.min.js"></script>
<script src="<?= base_url('assets/js'); ?>/toastr.min.js"></script>
<script src="<?= base_url('assets/js'); ?>/sweetalert2@8.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables 1.x -->
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.11/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive@2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/jquery.lazy/jquery.lazy.min.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/dropzone/min/dropzone.min.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/form-components/toggle-switch.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/form-components/moment.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/form-components/datepicker.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/form-components/daterangepicker.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/form-components/bootstrap-multiselect.js"></script>
<script src="<?= base_url('assets/vendors'); ?>/select2/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
// Finexy table defaults: Indonesian labels + search placeholder
(function () {
  if (window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.defaults) {
    jQuery.extend(true, jQuery.fn.dataTable.defaults, {
      language: {
        search: '',
        searchPlaceholder: 'Cari…',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(difilter dari _MAX_ total data)',
        zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Tidak ada data'
      }
    });
  }
})();
</script>
<?= $this->include('App\Views\layout\partial\script_custom'); ?>
<script src="<?= base_url('assets/js'); ?>/finexy-mobile.js?v=1"></script>
<?= $this->renderSection('script') ?>

<script>
// Submenu toggle
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.submenu-toggle').forEach(function(toggle) {
    toggle.addEventListener('click', function(e) {
      e.preventDefault();
      var li = this.closest('.has-submenu');
      if (!li) return;
      var isOpening = !li.classList.contains('open');
      li.parentElement.querySelectorAll('.has-submenu.open').forEach(function(other) {
        other.classList.remove('open');
      });
      if (isOpening) li.classList.add('open');
    });
  });
  // Auto-open parent menus when child is active
  document.querySelectorAll('.sidebar-dash .nav-menu-argon a.active').forEach(function(link) {
    var li = link.closest('.has-submenu');
    while (li) { li.classList.add('open'); li = li.parentElement ? li.parentElement.closest('.has-submenu') : null; }
  });
});
</script>
<script>
(function() {
  var sidebar = document.getElementById('sidebar');
  var overlay = document.getElementById('sidebarOverlay');
  var toggle = document.getElementById('btnToggleSidebar');
  var collapseBtn = document.getElementById('btnCollapseSidebar');
  if (!sidebar || !overlay || !toggle) return;
  var isMobile = window.innerWidth < 992;

  function update() {
    isMobile = window.innerWidth < 992;
    if (!isMobile) { sidebar.classList.remove('open'); overlay.classList.remove('show'); }
  }
  function open() {
    if (isMobile) { sidebar.classList.add('open'); overlay.classList.add('show'); }
    else { document.body.classList.remove('sidebar-collapsed'); }
  }
  function close() {
    if (isMobile) { sidebar.classList.remove('open'); overlay.classList.remove('show'); }
    else { document.body.classList.add('sidebar-collapsed'); }
  }
  function toggleSidebar() {
    if (isMobile) { sidebar.classList.contains('open') ? close() : open(); }
    else { document.body.classList.contains('sidebar-collapsed') ? open() : close(); }
  }

  toggle.addEventListener('click', toggleSidebar);
  if (collapseBtn) collapseBtn.addEventListener('click', toggleSidebar);
  var closeBtn = document.getElementById('btnCloseSidebar');
  if (closeBtn) closeBtn.addEventListener('click', close);
  overlay.addEventListener('click', close);
  document.addEventListener('keydown', function(e) { if (e.key === 'Escape') close(); });

  var timer;
  window.addEventListener('resize', function() { clearTimeout(timer); timer = setTimeout(update, 100); });
  update();
})();

// Header clock (Flymotion)
(function() {
  var dEl = document.getElementById('currentDate');
  var tEl = document.getElementById('currentTime');
  if (!dEl || !tEl) return;
  var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  function tick() {
    var n = new Date();
    dEl.textContent = days[n.getDay()] + ', ' + n.getDate() + ' ' + months[n.getMonth()] + ' ' + n.getFullYear();
    var h = String(n.getHours()).padStart(2, '0');
    var m = String(n.getMinutes()).padStart(2, '0');
    var sec = String(n.getSeconds()).padStart(2, '0');
    tEl.textContent = h + ':' + m + ':' + sec;
  }
  tick();
  setInterval(tick, 1000);
})();

// Tooltip data-title for collapsed sidebar
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.sidebar-dash .nav-menu-argon > li > a').forEach(function(a) {
    if (a.getAttribute('data-title')) return;
    var span = a.querySelector('span');
    var label = span ? span.textContent.trim() : (a.textContent || '').trim();
    if (label) a.setAttribute('data-title', label);
  });
});

// User dropdown toggle
(function() {
  var btn = document.getElementById('btnUserDropdown');
  var menu = document.getElementById('userDropdownMenu');
  if (!btn || !menu) return;
  btn.addEventListener('click', function(e) {
    e.stopPropagation();
    menu.classList.toggle('show');
  });
  document.addEventListener('click', function() {
    menu.classList.remove('show');
  });
  menu.addEventListener('click', function(e) { e.stopPropagation(); });
})();

// Login menu opens in new tab
document.querySelectorAll('.nav-menu-argon a[href*="login"]').forEach(function(el) {
  el.setAttribute('target', '_blank');
});
</script>
<?php if (session()->get('member_id') || session()->get('anggota_id') || session()->get('is_member')): ?>
<?= $this->include('App\\Views\\layout\\partial\\bottom-nav-member'); ?>
<?php endif; ?>
</body>
</html>
