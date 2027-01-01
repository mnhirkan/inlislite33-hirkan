<?php
$request = service('request');
$slug_title = ucwords(strtolower($slug));
$label = $slug_title;

if ($slug == 'profile') {
	$label = 'Dashboard';
	$label_title = 'Dashboard';
}

if ($slug == 'loan') {
	$label = 'Peminjaman';
	$label_title = 'Daftar Peminjaman';
}

if ($slug == 'violation') {
	$label = 'Pelanggaran';
	$label_title = 'Daftar Pelanggaran';
}

if ($slug == 'reserve') {
	$label = 'Pemesanan';
	$label_title = 'Daftar Pemesanan';
}

if ($slug == 'request') {
	$label = 'Usulan';
	$label_title = 'Daftar Usulan';
}

if ($slug == 'extend') {
	$label = 'Perpanjangan';
	$label_title = 'Daftar Perpanjangan';
}

if ($slug == 'change_password') {
	$label = 'Ubah Password';
	$label_title = 'Ubah Password';
}

if ($slug == 'edit_profile') {
	$label = 'Edit Profil';
	$label_title = 'Edit Profil';
}

$default_no = base_url('uploads/default/nophoto.jpg');
$image = base_url('uploads/anggota/' . ($member->PhotoUrl ?? ''));
if (empty($member->PhotoUrl)) {
    $image = $default_no;
}
?>

<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('sidebar') ?>
<style>
    .sidebar-member-header {
        text-align: center;
        padding: 20px 16px 16px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 8px;
    }
    .sidebar-member-header img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .sidebar-member-header .member-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 1rem;
        line-height: 1.3;
    }
    .sidebar-member-header .member-no {
        font-size: .8rem;
        color: #64748b;
        margin-top: 2px;
    }
    .sidebar-nav-list {
        list-style: none;
        padding: 0 8px;
        margin: 0;
    }
    .sidebar-nav-list li {
        margin-bottom: 4px;
    }
    .sidebar-nav-list li a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #475569;
        text-decoration: none;
        font-size: .875rem;
        border-radius: 10px;
        border: 1.5px solid transparent;
        transition: all .15s;
    }
    .sidebar-nav-list li a:hover {
        background: #f8fafc;
    }
    .sidebar-nav-list li a i {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
        flex-shrink: 0;
    }
    .sidebar-nav-list li a .nav-label {
        flex: 1;
    }
    .sidebar-nav-list li a.nav-blue i {
        background: #eef2ff;
        color: #5e72e4;
    }
    .sidebar-nav-list li a.nav-blue.active,
    .sidebar-nav-list li a.nav-blue:hover {
        border-color: #5e72e4;
        background: #f8faff;
    }
    .sidebar-nav-list li a.nav-blue.active i,
    .sidebar-nav-list li a.nav-blue:hover i {
        background: #5e72e4;
        color: #fff;
    }
    .sidebar-nav-list li a.nav-blue.active .nav-label,
    .sidebar-nav-list li a.nav-blue:hover .nav-label {
        color: #5e72e4;
        font-weight: 600;
    }
    .sidebar-nav-list li a.nav-red i {
        background: #fef2f2;
        color: #ef4444;
    }
    .sidebar-nav-list li a.nav-red.active,
    .sidebar-nav-list li a.nav-red:hover {
        border-color: #ef4444;
        background: #fff5f5;
    }
    .sidebar-nav-list li a.nav-red.active i,
    .sidebar-nav-list li a.nav-red:hover i {
        background: #ef4444;
        color: #fff;
    }
    .sidebar-nav-list li a.nav-red.active .nav-label,
    .sidebar-nav-list li a.nav-red:hover .nav-label {
        color: #ef4444;
        font-weight: 600;
    }
    .sidebar-nav-list li a.nav-amber i {
        background: #fffbeb;
        color: #f59e0b;
    }
    .sidebar-nav-list li a.nav-amber.active,
    .sidebar-nav-list li a.nav-amber:hover {
        border-color: #f59e0b;
        background: #fffdf5;
    }
    .sidebar-nav-list li a.nav-amber.active i,
    .sidebar-nav-list li a.nav-amber:hover i {
        background: #f59e0b;
        color: #fff;
    }
    .sidebar-nav-list li a.nav-amber.active .nav-label,
    .sidebar-nav-list li a.nav-amber:hover .nav-label {
        color: #f59e0b;
        font-weight: 600;
    }
    .sidebar-nav-list li a.nav-green i {
        background: #f0fdf4;
        color: #22c55e;
    }
    .sidebar-nav-list li a.nav-green.active,
    .sidebar-nav-list li a.nav-green:hover {
        border-color: #22c55e;
        background: #f4fdf7;
    }
    .sidebar-nav-list li a.nav-green.active i,
    .sidebar-nav-list li a.nav-green:hover i {
        background: #22c55e;
        color: #fff;
    }
    .sidebar-nav-list li a.nav-green.active .nav-label,
    .sidebar-nav-list li a.nav-green:hover .nav-label {
        color: #22c55e;
        font-weight: 600;
    }
    .sidebar-nav-list li a.nav-purple i {
        background: #faf5ff;
        color: #8b5cf6;
    }
    .sidebar-nav-list li a.nav-purple.active,
    .sidebar-nav-list li a.nav-purple:hover {
        border-color: #8b5cf6;
        background: #fbfaff;
    }
    .sidebar-nav-list li a.nav-purple.active i,
    .sidebar-nav-list li a.nav-purple:hover i {
        background: #8b5cf6;
        color: #fff;
    }
    .sidebar-nav-list li a.nav-purple.active .nav-label,
    .sidebar-nav-list li a.nav-purple:hover .nav-label {
        color: #8b5cf6;
        font-weight: 600;
    }
    .sidebar-footer-link {
        padding: 12px 20px;
        border-top: 1px solid #e2e8f0;
        margin-top: 8px;
    }
    .sidebar-footer-link a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        color: #ef4444;
        text-decoration: none;
        font-size: .875rem;
        border-radius: 8px;
        transition: all .15s;
    }
    .sidebar-footer-link a:hover {
        background: #fef2f2;
    }
    .sidebar-footer-link a i {
        width: 20px;
        text-align: center;
    }
</style>

<div class="sidebar-member-header">
    <img src="<?= $image ?>" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>';" alt="Photo">
    <div class="member-name"><?= $member->Fullname ?? '-' ?></div>
    <div class="member-no"><?= $member->MemberNo ?? '-' ?></div>
</div>

<ul class="sidebar-nav-list">
    <li><a class="nav-blue <?=($slug == 'loan')?'active':''?>" href="<?=base_url('anggota/online?slug=loan')?>">
        <i class="lnr-enter"></i> <span class="nav-label">Peminjaman</span>
    </a></li>
    <li><a class="nav-red <?=($slug == 'violation')?'active':''?>" href="<?=base_url('anggota/online?slug=violation')?>">
        <i class="lnr-flag"></i> <span class="nav-label">Pelanggaran</span>
    </a></li>
    <li><a class="nav-amber <?=($slug == 'reserve')?'active':''?>" href="<?=base_url('anggota/online?slug=reserve')?>">
        <i class="lnr-cart"></i> <span class="nav-label">Pemesanan</span>
    </a></li>
    <li><a class="nav-green <?=($slug == 'request')?'active':''?>" href="<?=base_url('anggota/online?slug=request')?>">
        <i class="lnr-bookmark"></i> <span class="nav-label">Usulan</span>
    </a></li>
    <li><a class="nav-purple <?=($slug == 'change_password')?'active':''?>" href="<?=base_url('anggota/online?slug=change_password')?>">
        <i class="lnr-lock"></i> <span class="nav-label">Ubah Password</span>
    </a></li>
</ul>

<div class="sidebar-footer-link">
    <a href="<?= base_url('anggota/online?slug=edit_profile') ?>">
        <i class="lnr-pencil"></i> Edit Profil
    </a>
</div>
<?= $this->endSection() ?>

<?= $this->section('style'); ?>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>

<div class="app-main__inner">
    <?php
    $pesan_online = function_exists('get_message') ? get_message('toastr_msg') : '';
    $tipe_online  = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';
    ?>
    <?php if ($pesan_online): ?>
    <div class="alert alert-<?= $tipe_online === 'error' ? 'danger' : 'success' ?>"><?= esc($pesan_online) ?></div>
    <?php endif; ?>
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-user icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Keanggotaan
                    <div class="page-title-subheading"><?= $label_title ?></div>
                </div>
            </div>
            <div class="page-title-actions">
                <?= view('Anggota\Views\online\nav_bread', array('slug' => $slug, 'slug_title' => $slug_title, 'label' => $label, 'label_title' => $label_title)) ?>
            </div>
        </div>
    </div>

    <?= view('Anggota\Views\online\section\\' . $slug, array('anggota' => $member, 'is_anggota' => true, 'member' => $member, 'member_no' => $member_no, 'slug' => $slug, 'slug_title' => $slug_title, 'label' => $label, 'label_title' => $label_title, 'jenis_perpustakaan_id' => $jenis_perpustakaan_id, 'peminjaman_aktif' => $peminjaman_aktif, 'peminjaman_riwayat' => $peminjaman_riwayat, 'pelanggaran' => $pelanggaran, 'reservasi' => $reservasi, 'usulan' => $usulan)) ?>
</div>

<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= view('Anggota\Views\online\section\\' . $slug . '_script', array('member' => $member, 'slug' => $slug, 'slug_title' => $slug_title, 'label' => $label, 'label_title' => $label_title, 'arr_hak_akses_koleksi' => $arr_hak_akses_koleksi, 'arr_hak_akses_lokasi' => $arr_hak_akses_lokasi, 'peminjaman' => $peminjaman, 'peminjaman_aktif' => $peminjaman_aktif, 'peminjaman_riwayat' => $peminjaman_riwayat, 'pelanggaran' => $pelanggaran, 'reservasi' => $reservasi, 'usulan' => $usulan)) ?>
<?= $this->endSection('script'); ?>
