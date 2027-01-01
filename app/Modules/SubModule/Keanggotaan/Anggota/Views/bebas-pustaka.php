<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Bebas Pustaka</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }
        body {
            font-family: "DejaVu Sans", "Helvetica Neue", Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        /* HEADER KOP */
        .kop-custom-img {
            width: 100%;
            max-height: 120px;
            object-fit: contain;
            margin-bottom: 12px;
        }
        .kop-default {
            width: 100%;
            border-bottom: 3px double #1f2937;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-logo {
            width: 75px;
            text-align: left;
            vertical-align: middle;
        }
        .kop-logo img {
            max-width: 70px;
            max-height: 70px;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
        }
        .kop-perpus {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #111827;
            margin-bottom: 2px;
        }
        .kop-sub {
            font-size: 9pt;
            color: #4b5563;
            line-height: 1.3;
        }

        /* TITLE */
        .doc-title-box {
            text-align: center;
            margin-top: 15px;
            margin-bottom: 20px;
        }
        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 4px 0;
        }
        .doc-nomor {
            font-size: 10.5pt;
            font-weight: bold;
            color: #374151;
            margin: 0;
        }

        /* CONTENT */
        p {
            margin: 0 0 10pt 0;
            text-align: justify;
        }
        .data-table {
            width: 100%;
            margin: 12pt 0 16pt 15pt;
            border-collapse: collapse;
        }
        .data-table td {
            vertical-align: top;
            padding: 3pt 0;
            font-size: 10.5pt;
        }
        .data-label {
            width: 170px;
            color: #374151;
        }
        .data-colon {
            width: 15px;
            text-align: center;
        }
        .data-value {
            font-weight: 500;
            color: #111827;
        }

        .highlight-box {
            background-color: #f8fafc;
            border-left: 3px solid #2563eb;
            padding: 8pt 12pt;
            margin: 12pt 0;
            font-size: 10pt;
        }

        /* SIGNATURE & QR */
        .footer-table {
            width: 100%;
            margin-top: 25pt;
            border-collapse: collapse;
        }
        .footer-table td {
            vertical-align: top;
        }
        .qr-col {
            width: 45%;
            text-align: left;
        }
        .qr-img {
            width: 90px;
            height: 90px;
            margin-bottom: 4px;
        }
        .qr-note {
            font-size: 7.5pt;
            color: #6b7280;
            line-height: 1.2;
            max-width: 180px;
        }
        .sign-col {
            width: 55%;
            text-align: center;
            padding-left: 20pt;
        }
        .sign-city-date {
            font-size: 10.5pt;
            margin-bottom: 2pt;
        }
        .sign-jabatan {
            font-size: 10.5pt;
            font-weight: 600;
            margin-bottom: 50pt; /* Space for signature / stamp */
        }
        .sign-name {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 2pt 0;
        }
        .sign-nip {
            font-size: 9.5pt;
            color: #374151;
            margin: 0;
        }
    </style>
</head>
<body>

    <?php
    $_bp = $anggota ?? ($non_member ?? null);
    $_isNonMember = !empty($is_non_member);
    ?>

    <!-- KOP SURAT -->
    <?php if (!empty($kop_image_base64)): ?>
        <div style="text-align:center;">
            <img src="<?= $kop_image_base64 ?>" class="kop-custom-img" alt="Kop Surat">
        </div>
    <?php else: ?>
        <table class="kop-default">
            <tr>
                <?php if (!empty($logo_base64)): ?>
                    <td class="kop-logo">
                        <img src="<?= $logo_base64 ?>" alt="Logo">
                    </td>
                <?php endif; ?>
                <td class="kop-text">
                    <div class="kop-perpus"><?= esc($nama_perpustakaan ?? 'PERPUSTAKAAN') ?></div>
                    <div class="kop-sub">
                        <?= esc($lokasi_perpustakaan ?? '') ?>
                        <?php if (!empty($npp)): ?> | NPP: <?= esc($npp) ?><?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>
    <?php endif; ?>

    <!-- JUDUL DOKUMEN -->
    <div class="doc-title-box">
        <div class="doc-title">SURAT KETERANGAN BEBAS PUSTAKA</div>
        <div class="doc-nomor">Nomor: <?= esc($nomor_surat ?? ('BP-' . date('Ymd') . '-001')) ?></div>
    </div>

    <!-- PARAGRAF PEMBUKA -->
    <p><?= esc($redaksi_pembuka ?? 'Saya yang bertanda tangan di bawah ini menerangkan bahwa :') ?></p>

    <!-- BIODATA -->
    <table class="data-table">
        <tr>
            <td class="data-label">Nama Lengkap</td>
            <td class="data-colon">:</td>
            <td class="data-value"><strong><?= esc($_bp->Fullname ?? ($_bp->FullName ?? '')) ?></strong></td>
        </tr>

        <?php if (!$_isNonMember): ?>
            <tr>
                <td class="data-label">Nomor Anggota</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($_bp->MemberNo ?? '-') ?></td>
            </tr>
        <?php endif; ?>

        <tr>
            <td class="data-label">No. Identitas (KTP / NIK)</td>
            <td class="data-colon">:</td>
            <td class="data-value"><?= esc($_bp->IdentityNo ?? '-') ?></td>
        </tr>

        <?php if (!empty($jenis_anggota_nama) && !$_isNonMember): ?>
            <tr>
                <td class="data-label">Jenis Anggota</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($jenis_anggota_nama) ?></td>
            </tr>
        <?php endif; ?>

        <?php if ($jenis_perpustakaan === 'SEKOLAH'): ?>
            <tr>
                <td class="data-label">Kelas</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($kelas_nama ?? '-') ?></td>
            </tr>
        <?php elseif ($jenis_perpustakaan === 'PERGURUAN TINGGI'): ?>
            <tr>
                <td class="data-label">Fakultas</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($fakultas_nama ?? '-') ?></td>
            </tr>
            <tr>
                <td class="data-label">Jurusan / Program Studi</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($jurusan_nama ?? '-') ?></td>
            </tr>
        <?php endif; ?>

        <?php if (!empty($instansi)): ?>
            <tr>
                <td class="data-label">Asal Instansi</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($instansi) ?></td>
            </tr>
        <?php endif; ?>

        <?php if (!empty($_bp->Address)): ?>
            <tr>
                <td class="data-label">Alamat</td>
                <td class="data-colon">:</td>
                <td class="data-value"><?= esc($_bp->Address) ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- PERNYATAAN BEBAS PUSTAKA -->
    <p>
        <?= nl2br(esc($redaksi_pernyataan ?? ('Telah terbebas dari tanggungan / tunggakan peminjaman koleksi dan denda keterlambatan di ' . ($nama_perpustakaan ?? 'Perpustakaan') . '.'))) ?>
    </p>

    <?php if (!empty($keperluan)): ?>
        <p><strong>Keperluan:</strong> <?= esc($keperluan) ?></p>
    <?php endif; ?>

    <?php if (!empty($tgl_berlaku_hingga)): ?>
        <p><em>Surat keterangan ini berlaku sampai dengan: <strong><?= date('d F Y', strtotime($tgl_berlaku_hingga)) ?></strong>.</em></p>
    <?php endif; ?>

    <?php if (!empty($syarat_ketentuan)): ?>
        <div class="highlight-box">
            <?= nl2br(esc($syarat_ketentuan)) ?>
        </div>
    <?php endif; ?>

    <!-- PENUTUP -->
    <p><?= esc($redaksi_penutup ?? 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.') ?></p>

    <!-- FOOTER: QR VERIFIKASI & TANDA TANGAN -->
    <table class="footer-table">
        <tr>
            <td class="qr-col">
                <?php if (!empty($qr_base64) && !empty($enable_qr)): ?>
                    <img src="<?= $qr_base64 ?>" class="qr-img" alt="QR Verifikasi">
                    <div class="qr-note">
                        Pindai QR Code untuk memeriksa keabsahan dokumen ini secara daring.<br>
                        Token: <span style="font-family:monospace;"><?= substr($token_verifikasi ?? '', 0, 12) ?>...</span>
                    </div>
                <?php endif; ?>
            </td>
            <td class="sign-col">
                <div class="sign-city-date">
                    <?= esc($kota_terbit ?? 'Mataram') ?>, <?= date('d F Y', !empty($tgl_terbit) ? strtotime($tgl_terbit) : time()) ?>
                </div>
                <div class="sign-jabatan">
                    <?= esc($pejabat_jabatan ?? 'Kepala Perpustakaan') ?>
                </div>
                <div class="sign-name">
                    <?= esc($pejabat_nama ?? 'Kepala Perpustakaan') ?>
                </div>
                <?php if (!empty($pejabat_nip) && $pejabat_nip !== '-'): ?>
                    <div class="sign-nip">NIP. <?= esc($pejabat_nip) ?></div>
                <?php endif; ?>
            </td>
        </tr>
    </table>

</body>
</html>
