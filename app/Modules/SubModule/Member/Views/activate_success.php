<?= $this->extend('App\Views\layout\opac\layout') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Aktivasi Berhasil!</h3>
                    <p class="text-muted mb-4">Akun Anda telah berhasil diaktivasi. Silakan login untuk mengakses layanan.</p>
                    <a href="<?= getenv('view.loginUrl') ?: base_url('auth/login') ?>" class="btn btn-primary btn-lg rounded-pill px-5">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
