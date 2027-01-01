<?= $this->extend('App\Views\layout\opac\layout') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-2">Atur Ulang Kata Sandi</h3>
                    <p class="text-muted mb-4">
                        Masukkan kata sandi baru untuk akun
                        <strong><?= esc($username ?: 'Anda') ?></strong>.
                    </p>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('member/reset/' . esc($hash, 'attr')) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="username" value="<?= esc($username, 'attr') ?>">

                        <div class="mb-3">
                            <label class="form-label" for="password">Kata Sandi Baru</label>
                            <input type="password" name="password" id="password" class="form-control" minlength="6" required autocomplete="new-password">
                            <div class="form-text">Minimal 6 karakter.</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password_confirm">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control" minlength="6" required autocomplete="new-password">
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Kata Sandi</button>
                            <a href="<?= base_url('login') ?>" class="btn btn-link">Kembali ke Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
