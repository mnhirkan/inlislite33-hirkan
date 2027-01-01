<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="kiosk-page">
    <div class="kiosk-shell">

        <div class="kiosk-header">
            <span class="kiosk-heading-icon"><i data-lucide="book-open"></i></span>
            <div>
                <h1>Peminjaman Mandiri</h1>
                <p>Sistem Peminjaman Buku Otomatis</p>
            </div>
        </div>

        <?php if (isset($locationData) && $locationData) : ?>
            <div class="kiosk-alert kiosk-alert-info">
                <i data-lucide="map-pin"></i>
                <span>Lokasi: <strong><?= esc($locationData->Name) ?></strong><?= !empty($locationData->Branch_name) ? ' - ' . esc($locationData->Branch_name) : '' ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="kiosk-alert kiosk-alert-error">
                <i data-lucide="alert-circle"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)) : ?>
            <div class="kiosk-alert kiosk-alert-error">
                <i data-lucide="alert-circle"></i>
                <span><?= esc($errorMessage) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($successMessage)) : ?>
            <div class="kiosk-alert kiosk-alert-success">
                <i data-lucide="check-circle-2"></i>
                <span><?= esc($successMessage) ?></span>
            </div>
        <?php endif; ?>

        <div class="kiosk-steps">
            <div class="kiosk-step <?= !$memberData ? 'is-active' : 'is-done' ?>">
                <i data-lucide="id-card"></i>
                <span>Langkah 1 &middot; Nomor Anggota</span>
            </div>
            <div class="kiosk-step <?= $memberData ? (empty($selectedBooks) ? 'is-active' : 'is-done') : '' ?>">
                <i data-lucide="scan-barcode"></i>
                <span>Langkah 2 &middot; Scan Buku</span>
            </div>
            <div class="kiosk-step <?= !empty($selectedBooks) ? 'is-active' : '' ?>">
                <i data-lucide="check-circle-2"></i>
                <span>Langkah 3 &middot; Konfirmasi</span>
            </div>
        </div>

        <?php if (!$memberData) : ?>
            <div class="kiosk-card">
                <div class="kiosk-card-heading">
                    <span class="kiosk-heading-icon"><i data-lucide="user-check"></i></span>
                    <div>
                        <h2>Validasi Anggota</h2>
                        <p>Scan atau ketik nomor anggota Anda</p>
                    </div>
                </div>
                <div class="kiosk-card-body">
                    <div class="kiosk-center" style="margin-bottom:18px;">
                        <i data-lucide="credit-card" style="width:34px;height:34px;color:#1565c0;"></i>
                    </div>
                    <form action="<?= base_url('peminjaman-mandiri') ?>" method="GET">
                        <div class="kiosk-field">
                            <label for="MemberNo">Nomor Anggota</label>
                            <input type="text" class="kiosk-input kiosk-input-lg" name="MemberNo" id="MemberNo" placeholder="Nomor Anggota" value="<?= esc($memberNo ?? '') ?>" autofocus autocomplete="off" required>
                        </div>
                        <button type="submit" class="kiosk-btn kiosk-btn-primary kiosk-btn-lg kiosk-btn-block">
                            <i data-lucide="search"></i> Validasi Anggota
                        </button>
                    </form>
                    <p class="kiosk-note"><i data-lucide="info" class="kiosk-inline-icon"></i>Gunakan scanner barcode atau ketik manual nomor anggota</p>
                </div>
            </div>

        <?php else : ?>
            <div class="kiosk-card">
                <div class="kiosk-card-heading">
                    <span class="kiosk-heading-icon"><i data-lucide="scan-barcode"></i></span>
                    <div>
                        <h2>Scan Barcode Buku</h2>
                        <p>Tambahkan buku yang ingin dipinjam</p>
                    </div>
                </div>
                <div class="kiosk-card-body">

                    <div class="kiosk-member">
                        <div class="kiosk-inline-flex">
                            <div style="display:flex;gap:14px;align-items:center;">
                                <div class="kiosk-member-avatar"><i data-lucide="user"></i></div>
                                <div>
                                    <h3 style="margin-bottom:6px;"><i data-lucide="user-check"></i> Anggota Valid</h3>
                                    <div class="kiosk-member-grid">
                                        <div><span>Nomor</span><strong><?= esc($memberData['member_no']) ?></strong></div>
                                        <div><span>Nama</span><strong><?= esc($memberData['fullname']) ?></strong></div>
                                        <div><span>Sedang Dipinjam</span><strong><?= $memberData['current_loans'] ?> buku</strong></div>
                                        <div><span>Sisa Kuota</span><strong><?= $memberData['remaining_loans'] ?> buku</strong></div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?= base_url('peminjaman-mandiri') ?>" class="kiosk-btn kiosk-btn-ghost kiosk-btn-sm">
                                <i data-lucide="user-plus"></i> Anggota Baru
                            </a>
                        </div>
                    </div>

                    <?php if ($memberData['remaining_loans'] > 0) : ?>
                        <form action="<?= base_url('peminjaman-mandiri') ?>" method="GET">
                            <input type="hidden" name="MemberNo" value="<?= esc($memberData['member_no']) ?>">
                            <div class="kiosk-field">
                                <label for="NomorBarcode">Barcode Buku</label>
                                <div class="kiosk-input-group">
                                    <input type="text" class="kiosk-input" name="NomorBarcode" id="NomorBarcode" placeholder="Scan barcode buku yang ingin dipinjam" autocomplete="off" autofocus required>
                                    <button type="submit" class="kiosk-btn kiosk-btn-primary">
                                        <i data-lucide="plus"></i> Tambah Buku
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>

                    <?php if (!empty($selectedBooks)) : ?>
                        <div class="kiosk-divider"></div>
                        <div class="kiosk-inline-flex" style="margin-bottom:12px;">
                            <h3 style="margin:0;font-size:.95rem;font-weight:700;color:#172b43;">Daftar Buku yang Akan Dipinjam</h3>
                            <span class="kiosk-badge kiosk-badge-orange"><?= count($selectedBooks) ?> Buku</span>
                        </div>

                        <?php foreach ($selectedBooks as $index => $book) : ?>
                            <div class="kiosk-book">
                                <div>
                                    <h4><i data-lucide="book" class="kiosk-inline-icon"></i><?= esc($book['title']) ?></h4>
                                    <div class="kiosk-book-meta">
                                        <span><strong>Pengarang:</strong> <?= esc($book['author']) ?></span>
                                        <span><strong>Penerbit:</strong> <?= esc($book['publisher']) ?> (<?= esc($book['publish_year']) ?>)</span>
                                    </div>
                                    <div class="kiosk-book-meta" style="margin-top:3px;">
                                        <span><strong>Barcode:</strong> <?= esc($book['barcode']) ?></span>
                                        <span><strong>No. Panggil:</strong> <?= esc($book['call_number']) ?></span>
                                    </div>
                                </div>
                                <div class="kiosk-book-actions">
                                    <a href="<?= base_url('peminjaman-mandiri/remove-book?MemberNo=' . urlencode($memberData['member_no']) . '&index=' . $index) ?>" class="kiosk-btn kiosk-btn-danger btn-hapus-buku">
                                        <i data-lucide="trash-2"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="kiosk-center" style="margin-top:18px;">
                            <form action="<?= base_url('peminjaman-mandiri/process-loan') ?>" method="POST" id="form-proses-peminjaman">
                                <input type="hidden" name="MemberNo" value="<?= esc($memberData['member_no']) ?>">
                                <button type="submit" class="kiosk-btn kiosk-btn-primary kiosk-btn-lg kiosk-btn-loose" data-origin-html="Proses Peminjaman (<?= count($selectedBooks) ?> Buku)">
                                    <i data-lucide="check-circle-2"></i> Proses Peminjaman (<?= count($selectedBooks) ?> Buku)
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <div class="kiosk-card">
            <div class="kiosk-card-heading">
                <span class="kiosk-heading-icon"><i data-lucide="help-circle"></i></span>
                <div>
                    <h2>Petunjuk Penggunaan</h2>
                    <p>Ikuti tiga langkah mudah berikut</p>
                </div>
            </div>
            <div class="kiosk-card-body">
                <div class="kiosk-steps" style="margin-bottom:18px;">
                    <div class="kiosk-step is-active">
                        <i data-lucide="id-card"></i>
                        <span class="kiosk-center" style="flex:1;">Langkah 1<br><small class="kiosk-muted">Scan nomor anggota perpustakaan Anda</small></span>
                    </div>
                    <div class="kiosk-step is-active">
                        <i data-lucide="scan-barcode"></i>
                        <span class="kiosk-center" style="flex:1;">Langkah 2<br><small class="kiosk-muted">Scan barcode setiap buku yang ingin dipinjam</small></span>
                    </div>
                    <div class="kiosk-step is-active">
                        <i data-lucide="check-circle-2"></i>
                        <span class="kiosk-center" style="flex:1;">Langkah 3<br><small class="kiosk-muted">Konfirmasi peminjaman dan cetak struk sebagai bukti</small></span>
                    </div>
                </div>

                <div class="kiosk-divider"></div>

                <div class="kiosk-row">
                    <div>
                        <h3 style="margin:0 0 10px;font-size:.9rem;font-weight:700;color:#0d47a1;">Tips Penggunaan</h3>
                        <ul style="margin:0;padding:0;list-style:none;line-height:1.8;font-size:.82rem;color:#64748b;">
                            <li><i data-lucide="check" class="kiosk-inline-icon" style="color:#16a34a;"></i>Pastikan barcode dalam kondisi baik dan tidak rusak</li>
                            <li><i data-lucide="check" class="kiosk-inline-icon" style="color:#16a34a;"></i>Pegang scanner tegak lurus dengan barcode</li>
                            <li><i data-lucide="check" class="kiosk-inline-icon" style="color:#16a34a;"></i>Tunggu bunyi &ldquo;beep&rdquo; setelah scan berhasil</li>
                        </ul>
                    </div>
                    <div>
                        <h3 style="margin:0 0 10px;font-size:.9rem;font-weight:700;color:#0d47a1;">Perhatian</h3>
                        <ul style="margin:0;padding:0;list-style:none;line-height:1.8;font-size:.82rem;color:#64748b;">
                            <li><i data-lucide="alert-triangle" class="kiosk-inline-icon" style="color:#1565c0;"></i>Simpan struk peminjaman dengan baik</li>
                            <li><i data-lucide="alert-triangle" class="kiosk-inline-icon" style="color:#1565c0;"></i>Kembalikan buku sebelum tanggal jatuh tempo</li>
                            <li><i data-lucide="alert-triangle" class="kiosk-inline-icon" style="color:#1565c0;"></i>Hubungi petugas jika ada kendala</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    function kioskFocusFirst() {
        const inputs = document.querySelectorAll('input[autofocus]');
        if (inputs.length > 0) {
            inputs[0].focus();
            inputs[0].select();
        }
    }

    function kioskSwapLoading(btn, loading) {
        if (loading) {
            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2"></i> Memproses...';
        } else {
            btn.disabled = false;
            btn.innerHTML = btn.getAttribute('data-origin-html') || 'Proses';
        }
        if (window.lucide) lucide.createIcons();
    }

    document.addEventListener('DOMContentLoaded', function() {
        kioskFocusFirst();
    });

    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const target = e.target;
            if (target.tagName === 'INPUT' && target.type === 'text') {
                const form = target.closest('form');
                if (form) form.submit();
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.name === 'NomorBarcode' || e.target.name === 'MemberNo') {
            e.target.value = e.target.value.toUpperCase().replace(/\s/g, '');
        }
    });

    document.querySelectorAll('.btn-hapus-buku').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Hapus Buku?',
                text: 'Buku ini akan dihapus dari daftar peminjaman.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
            }).then(function(result) {
                if (result.isConfirmed) window.location.href = href;
            });
        });
    });

    const formProses = document.getElementById('form-proses-peminjaman');
    if (formProses) {
        formProses.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Proses Peminjaman?',
                text: 'Yakin ingin memproses peminjaman ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Proses',
                cancelButtonText: 'Batal',
            }).then(function(result) {
                if (result.isConfirmed) {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) kioskSwapLoading(btn, true);
                    form.submit();
                }
            });
        });
    }
</script>
<?= $this->endSection('script') ?>