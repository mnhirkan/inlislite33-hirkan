<?php
$currentUri = uri_string();
$activeNav = $activeNav ?? 'service';
if (strpos($currentUri, 'bebas-pustaka/settings') !== false) {
    $activeNav = 'settings';
} elseif (strpos($currentUri, 'bebas-pustaka/log') !== false) {
    $activeNav = 'log';
} elseif (strpos($currentUri, 'bebas-pustaka') !== false) {
    $activeNav = 'service';
}
?>

<div class="bp-nav-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-3 rounded-lg shadow-sm" style="border: 1px solid #e2e8f0; border-radius: 12px;">
        <div class="d-flex align-items-center">
            <div class="bp-icon-badge mr-3 d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px; border-radius: 10px; background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 4px 10px rgba(37,99,235,0.25);">
                <i class="fa fa-certificate fa-lg"></i>
            </div>
            <div>
                <h5 class="mb-0 font-weight-bold" style="color: #1e293b;">Bebas Pustaka</h5>
                <small class="text-muted">Layanan sertifikat bebas tanggungan perpustakaan, riwayat penerbitan, dan pengaturan</small>
            </div>
        </div>

        <div class="bp-nav-pills d-flex mt-3 mt-md-0" style="gap: 6px;">
            <a href="<?= base_url('anggota/bebas-pustaka') ?>" class="btn btn-sm <?= $activeNav === 'service' ? 'btn-primary shadow-sm text-white font-weight-bold' : 'btn-outline-secondary' ?>" style="border-radius: 8px; padding: 8px 16px;">
                <i class="fa fa-file-text-o mr-1"></i> Layanan Penerbitan
            </a>
            <a href="<?= base_url('anggota/bebas-pustaka/log') ?>" class="btn btn-sm <?= $activeNav === 'log' ? 'btn-primary shadow-sm text-white font-weight-bold' : 'btn-outline-secondary' ?>" style="border-radius: 8px; padding: 8px 16px;">
                <i class="fa fa-history mr-1"></i> Riwayat & Log
            </a>
            <a href="<?= base_url('anggota/bebas-pustaka/settings') ?>" class="btn btn-sm <?= $activeNav === 'settings' ? 'btn-primary shadow-sm text-white font-weight-bold' : 'btn-outline-secondary' ?>" style="border-radius: 8px; padding: 8px 16px;">
                <i class="fa fa-sliders mr-1"></i> Pengaturan
            </a>
        </div>
    </div>
</div>
