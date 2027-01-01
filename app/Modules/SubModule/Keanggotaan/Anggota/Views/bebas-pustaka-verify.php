<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian Surat Bebas Pustaka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1e293b;
            padding: 24px 12px;
        }
        .verify-card {
            max-width: 620px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .verify-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #ffffff;
            padding: 28px 20px;
            text-align: center;
        }
        .verify-header h4 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .verify-header p {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 0;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            margin-top: 18px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .status-valid { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .status-expired { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .status-invalid { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

        .verify-body {
            padding: 24px 24px 16px 24px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 14px;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #64748b;
            font-weight: 500;
            width: 40%;
        }
        .info-value {
            color: #0f172a;
            font-weight: 600;
            width: 60%;
            text-align: right;
        }
        .verify-footer {
            background: #f8fafc;
            padding: 16px 20px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="verify-card">
    <div class="verify-header">
        <i class="fa fa-university fa-2x mb-2"></i>
        <h4><?= esc($nama_perpustakaan ?? 'Perpustakaan') ?></h4>
        <p>Sistem Informasi Layanan Perpustakaan (INLISLite)</p>

        <?php if ($not_found): ?>
            <div class="status-badge status-invalid">
                <i class="fa fa-times-circle"></i> DOKUMEN TIDAK TERDAFTAR
            </div>
        <?php elseif ($log->status === 'batal'): ?>
            <div class="status-badge status-invalid">
                <i class="fa fa-ban"></i> SURAT TELAH DIBATALKAN
            </div>
        <?php elseif ($is_expired): ?>
            <div class="status-badge status-expired">
                <i class="fa fa-clock-o"></i> SUDAH KEDALUWARSA
            </div>
        <?php else: ?>
            <div class="status-badge status-valid">
                <i class="fa fa-check-circle"></i> DOKUMEN ASLI & VALID
            </div>
        <?php endif; ?>
    </div>

    <div class="verify-body">
        <?php if ($not_found): ?>
            <div class="text-center py-4">
                <i class="fa fa-question-circle fa-3x text-danger mb-3"></i>
                <h5 class="font-weight-bold text-dark">Data Tidak Ditemukan</h5>
                <p class="text-muted small">Token verifikasi yang Anda pindai tidak valid atau surat belum pernah diterbitkan melalui sistem resmi perpustakaan.</p>
            </div>
        <?php else: ?>
            <div class="info-row">
                <div class="info-label">Nomor Surat</div>
                <div class="info-value text-primary font-weight-bold"><?= esc($log->nomor_surat) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Nama Penerima</div>
                <div class="info-value"><?= esc($log->nama) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label"><?= $log->tipe_subjek === 'anggota' ? 'Nomor Anggota' : 'No. Identitas / NIK' ?></div>
                <div class="info-value"><?= esc($log->tipe_subjek === 'anggota' ? ($log->no_anggota ?: '-') : ($log->identitas ?: '-')) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Tipe Subjek</div>
                <div class="info-value text-capitalize"><?= esc($log->tipe_subjek) ?></div>
            </div>
            <?php if (!empty($log->keperluan)): ?>
                <div class="info-row">
                    <div class="info-label">Keperluan</div>
                    <div class="info-value"><?= esc($log->keperluan) ?></div>
                </div>
            <?php endif; ?>
            <div class="info-row">
                <div class="info-label">Tanggal Terbit</div>
                <div class="info-value"><?= date('d F Y', strtotime($log->tgl_terbit)) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Masa Berlaku</div>
                <div class="info-value">
                    <?php if (!empty($log->tgl_berlaku_hingga)): ?>
                        <?= date('d F Y', strtotime($log->tgl_berlaku_hingga)) ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Pejabat Pengesah</div>
                <div class="info-value">
                    <?= esc($log->pejabat_nama ?: '-') ?><br>
                    <small class="text-muted"><?= esc($log->pejabat_jabatan ?: 'Kepala Perpustakaan') ?> (NIP: <?= esc($log->pejabat_nip ?: '-') ?>)</small>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Petugas Penerbit</div>
                <div class="info-value"><?= esc($log->petugas ?: '-') ?></div>
            </div>

            <?php if ($log->status === 'batal' && !empty($log->keterangan_batal)): ?>
                <div class="alert alert-danger mt-3 mb-0 small">
                    <strong>Alasan Pembatalan:</strong><br>
                    <?= nl2br(esc($log->keterangan_batal)) ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="verify-footer">
        <div><i class="fa fa-lock mr-1 text-success"></i> Sistem Verifikasi Dokumen Elektronik</div>
        <div class="text-muted mt-1">Dicek pada: <?= date('d M Y H:i:s') ?> WIB</div>
    </div>
</div>

</body>
</html>
