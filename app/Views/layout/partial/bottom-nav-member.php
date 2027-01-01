<?php
$uri = service('uri');
$bn1 = $uri->getSegment(1) ?? '';
$bn2 = $uri->getSegment(2) ?? '';
$bn3 = $uri->getSegment(3) ?? '';
$isMember = session()->get('member_id') || session()->get('anggota_id') || session()->get('is_member');
?>
<nav class="bottom-nav bottom-nav-member" aria-label="Navigasi utama member (ponsel)">
  <a class="bn-item<?= ($bn1=='dashboard' || ($bn1=='member' && $bn2=='beranda')) ? ' active' : '' ?>" href="<?= base_url('dashboard') ?>">
    <span class="bn-icon"><i class="fa-solid fa-house"></i></span>
    <span>Beranda</span>
  </a>
  <a class="bn-item<?= ($bn1=='pencarian' || $bn1=='opac' || ($bn1=='member' && $bn2=='pencarian')) ? ' active' : '' ?>" href="<?= base_url('pencarian') ?>">
    <span class="bn-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
    <span>Cari Buku</span>
  </a>
  <a class="bn-item<?= ($bn1=='member' && ($bn2=='peminjaman-aktif' || $bn2=='riwayat-peminjaman' || $bn2=='denda' || $bn2=='reservasi' || $bn2=='koleksi-tersimpan')) ? ' active' : '' ?>" href="<?= base_url('member/peminjaman-aktif') ?>">
    <span class="bn-icon"><i class="fa-solid fa-book-open"></i></span>
    <span>Layanan</span>
  </a>
  <a class="bn-item<?= ($bn1=='member' && ($bn2=='usulan-koleksi' || $bn2=='sumbang-buku')) ? ' active' : '' ?>" href="<?= base_url('member/usulan-koleksi') ?>">
    <span class="bn-icon"><i class="fa-solid fa-lightbulb"></i></span>
    <span>Usulan</span>
  </a>

</nav>
