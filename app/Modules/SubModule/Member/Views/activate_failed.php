<?= $this->extend('App\Views\layout\opac\layout') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 64px;"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Aktivasi Gagal</h3>
                    <p class="text-muted mb-4">Link aktivasi tidak valid atau sudah kadaluwarsa. Silakan hubungi admin untuk bantuan.</p>
                    <a href="<?= base_url() ?>" class="btn btn-secondary btn-lg rounded-pill px-5">
                        <i class="fas fa-home me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
