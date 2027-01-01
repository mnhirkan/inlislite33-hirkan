<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<style>
    @media print {
        .kiosk-no-print { display: none !important; }
        .kiosk-page { padding: 0; background: #fff; }
        .kiosk-header, .kiosk-card { box-shadow: none; border-color: #e2e8f0; }
        .kiosk-book { break-inside: avoid; }
    }
</style>
<div class="kiosk-page">
    <div class="kiosk-shell" style="max-width:760px;">

        <div class="kiosk-center kiosk-no-print" style="margin-bottom:16px;">
            <i data-lucide="check-circle-2" style="width:52px;height:52px;color:#16a34a;"></i>
            <h1 style="margin:10px 0 2px;font-size:clamp(1.4rem,2.6vw,1.9rem);font-weight:800;color:#172b43;">Peminjaman Berhasil!</h1>
            <p style="margin:0;color:#64748b;font-size:.9rem;">Transaksi peminjaman telah berhasil diproses</p>
        </div>

        <div class="kiosk-card">
            <div class="kiosk-card-heading">
                <span class="kiosk-heading-icon" style="color:#16a34a;background:#f0fdf4;"><i data-lucide="check-circle-2"></i></span>
                <div>
                    <h2>Transaksi Berhasil</h2>
                    <p>Struk Peminjaman</p>
                </div>
            </div>
            <div class="kiosk-card-body">

                <div class="kiosk-member" style="background:linear-gradient(135deg,#34d399,#10b981 55%,#059669);">
                    <h3 style="margin-bottom:14px;"><i data-lucide="receipt"></i> Rincian Transaksi</h3>
                    <div class="kiosk-member-grid">
                        <div><span>Nomor Anggota</span><strong><?= esc($loan->MemberNo) ?></strong></div>
                        <div><span>Nama</span><strong><?= esc($loan->Fullname) ?></strong></div>
                        <div><span>Email</span><strong><?= esc($loan->Email ?: '-') ?></strong></div>
                        <div><span>Telepon</span><strong><?= esc($loan->Phone ?: '-') ?></strong></div>
                        <div><span>ID Peminjaman</span><strong><?= esc($loan->ID) ?></strong></div>
                        <div><span>Jumlah Buku</span><strong><?= $loan->CollectionCount ?> buku</strong></div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 22px;">
                    <?php
                    $loanDays = 0;
                    if (!empty($loanItems) && !empty($loanItems[0]->DueDate)) {
                        $loanDays = (int) ((strtotime($loanItems[0]->DueDate) - strtotime($loan->CreateDate)) / 86400);
                    }
                    $firstDueDate = '';
                    if (!empty($loanItems)) {
                        $firstDueDate = $loanItems[0]->DueDate;
                    }
                    ?>
                    <div class="kiosk-detail"><span>Tanggal Pinjam</span><span><strong><?= date('d/m/Y H:i', strtotime($loan->CreateDate)) ?></strong></span></div>
                    <div class="kiosk-detail"><span>Masa Peminjaman</span><span><strong><?= $loanDays ?> hari</strong></span></div>
                </div>

                <?php if ($firstDueDate) : ?>
                    <div class="kiosk-alert kiosk-alert-info" style="margin-top:14px;">
                        <i data-lucide="calendar-clock"></i>
                        <span>
                            <strong>Tanggal Kembali: <?= date('d/m/Y', strtotime($firstDueDate)) ?></strong><br>
                            Harap kembalikan buku sebelum tanggal jatuh tempo untuk menghindari denda
                        </span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($loanItems)): ?>
                    <div class="kiosk-divider"></div>
                    <h3 style="margin:0 0 12px;font-size:.95rem;font-weight:700;color:#172b43;">Daftar Buku yang Dipinjam</h3>
                    <?php foreach ($loanItems as $index => $item): ?>
                        <div class="kiosk-book">
                            <div>
                                <h4><span class="kiosk-badge kiosk-badge-orange" style="margin-right:8px;"><?= $index + 1 ?></span><?= esc($item->Title) ?></h4>
                                <div class="kiosk-book-meta">
                                    <span><strong>Pengarang:</strong> <?= esc($item->Author ?: 'Tidak diketahui') ?></span>
                                    <span><strong>Barcode:</strong> <?= esc($item->NomorBarcode) ?></span>
                                    <span><strong>No. Panggil:</strong> <?= esc($item->CallNumber ?: '-') ?></span>
                                    <span><strong>Tanggal Kembali:</strong> <strong style="color:#dc2626;"><?= date('d/m/Y', strtotime($item->DueDate)) ?></strong></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="kiosk-divider"></div>

                <div style="padding:18px;border:2px dashed #f1d5bd;border-radius:12px;text-align:center;background:#fffaf5;">
                    <div style="font-size:.74rem;letter-spacing:.06em;color:#64748b;font-weight:700;margin-bottom:12px;">BUKTI PEMINJAMAN</div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
                        <div><small class="kiosk-muted">ID Transaksi</small><br><strong><?= esc($loan->ID) ?></strong></div>
                        <div><small class="kiosk-muted">Tanggal</small><br><strong><?= date('d/m/Y', strtotime($loan->CreateDate)) ?></strong></div>
                        <div><small class="kiosk-muted">Jumlah</small><br><strong><?= $loan->CollectionCount ?> Buku</strong></div>
                    </div>
                    <hr style="border:0;border-top:1px dashed #f1d5bd;margin:14px 0;">
                    <small class="kiosk-muted">
                        Simpan struk ini sebagai bukti peminjaman<br>
                        Dicetak pada: <?= date('d/m/Y H:i:s') ?>
                    </small>
                </div>

                <div class="kiosk-alert kiosk-alert-info" style="margin-top:16px;">
                    <i data-lucide="info"></i>
                    <span>
                        <strong>Informasi Penting:</strong>
                        <ul style="margin:6px 0 0 0;padding-left:18px;">
                            <li>Simpan struk ini dengan baik sebagai bukti peminjaman</li>
                            <li>Buku harus dikembalikan sebelum tanggal jatuh tempo</li>
                            <li>Keterlambatan pengembalian akan dikenakan denda</li>
                            <li>Hubungi petugas perpustakaan jika ada kendala</li>
                        </ul>
                    </span>
                </div>

                <div class="kiosk-actions kiosk-actions-center kiosk-no-print" style="margin-top:22px;">
                    <button type="button" class="kiosk-btn kiosk-btn-primary kiosk-btn-lg" onclick="window.print()">
                        <i data-lucide="printer"></i> Cetak Struk
                    </button>
                    <a href="<?= base_url('peminjaman-mandiri') ?>" class="kiosk-btn kiosk-btn-outline kiosk-btn-lg">
                        <i data-lucide="plus"></i> Peminjaman Baru
                    </a>
                </div>

                <div class="kiosk-row kiosk-no-print" style="margin-top:14px;grid-template-columns:1fr 1fr;">
                    <div class="kiosk-card" style="margin:0;">
                        <div class="kiosk-card-body kiosk-center">
                            <i data-lucide="undo-2" style="width:26px;height:26px;color:#1565c0;"></i>
                            <h6 style="margin:8px 0 4px;font-size:.85rem;font-weight:700;color:#172b43;">Pengembalian Mandiri</h6>
                            <p class="kiosk-muted" style="margin:0 0 10px;font-size:.76rem;">Kembalikan buku secara mandiri</p>
                            <a href="<?= base_url('pengembalian-mandiri') ?>" class="kiosk-btn kiosk-btn-outline kiosk-btn-sm">Ke Pengembalian</a>
                        </div>
                    </div>
                    <div class="kiosk-card" style="margin:0;">
                        <div class="kiosk-card-body kiosk-center">
                            <i data-lucide="search" style="width:26px;height:26px;color:#1565c0;"></i>
                            <h6 style="margin:8px 0 4px;font-size:.85rem;font-weight:700;color:#172b43;">Katalog Online</h6>
                            <p class="kiosk-muted" style="margin:0 0 10px;font-size:.76rem;">Cari koleksi perpustakaan</p>
                            <a href="<?= base_url('opac') ?>" class="kiosk-btn kiosk-btn-outline kiosk-btn-sm">Ke OPAC</a>
                        </div>
                    </div>
                </div>

                <div class="kiosk-center kiosk-no-print" style="margin-top:16px;">
                    <a href="<?= base_url() ?>" class="kiosk-btn kiosk-btn-ghost">
                        <i data-lucide="home"></i> Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
<?= $this->endSection('content') ?>

<?= $this->section('script') ?>
<script>
    window.addEventListener('beforeprint', function() {
        document.title = 'Struk Peminjaman - <?= esc($loan->ID) ?>';
    });

    let countdown = 300;
    const countdownInterval = setInterval(function() {
        countdown--;
        if (countdown <= 0) {
            clearInterval(countdownInterval);
            window.location.href = '<?= base_url('peminjaman-mandiri') ?>';
        }
    }, 1000);

    document.addEventListener('click', function() {
        clearInterval(countdownInterval);
    });
</script>
<?= $this->endSection('script') ?>