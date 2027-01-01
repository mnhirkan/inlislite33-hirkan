<?php
// Cetak QR Buku Tamu (Daftar Semua QR + Cetak Per QR Ukuran A4 Modern)
// Included from app/Config/Routes.php via:
//     $routes->get('admin-qr', fn() => include FCPATH . 'admin-qr.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rooms       = [];
$dbError     = null;
$guestPath   = 'guest.php';
$libraryName = 'Perpustakaan';
$libraryAddr = '';
$libraryLogo = '';

$connect = static function (): ?object {
    try {
        if (class_exists('\Config\Database')) {
            return \Config\Database::connect('data');
        }
    } catch (\Throwable $e) {
    }
    try {
        if (function_exists('db')) {
            return db();
        }
    } catch (\Throwable $e) {
    }
    return null;
};

$conn = $connect();

if ($conn === null) {
    $dbError = 'Koneksi database tidak tersedia.';
} else {
    try {
        $rows = $conn->table('locations')
            ->select(['Code', 'Name'])
            ->where('active', 1)
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $rooms[] = [
                'code' => (string) ($row['Code'] ?? ''),
                'name' => (string) ($row['Name'] ?? ''),
            ];
        }

        $params = $conn->table('settingparameters')
            ->select(['Name', 'Value'])
            ->whereIn('Name', ['NamaPerpustakaan', 'NamaLokasiPerpustakaan', 'Logo'])
            ->get()
            ->getResultArray();
        foreach ($params as $p) {
            if (($p['Name'] ?? '') === 'NamaPerpustakaan' && !empty($p['Value'])) {
                $libraryName = (string) $p['Value'];
            } elseif (($p['Name'] ?? '') === 'NamaLokasiPerpustakaan' && !empty($p['Value'])) {
                $libraryAddr = (string) $p['Value'];
            } elseif (($p['Name'] ?? '') === 'Logo' && !empty($p['Value'])) {
                $libraryLogo = (string) $p['Value'];
            }
        }
    } catch (\Throwable $e) {
        $dbError = 'Gagal memuat data lokasi: ' . $e->getMessage();
    }
}

$scheme  = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
$host    = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $scheme . '://' . $host;

$selectedCode = isset($_GET['room']) ? trim((string) $_GET['room']) : '';
$selectedRoom = null;
if ($selectedCode !== '') {
    foreach ($rooms as $r) {
        if ($r['code'] === $selectedCode) {
            $selectedRoom = $r;
            break;
        }
    }
}

$pageTitle = $selectedRoom
    ? 'Cetak QR A4 - ' . $selectedRoom['name']
    : 'Cetak QR Buku Tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> &mdash; <?= esc($libraryName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/themes/uigniter/css/base.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/finexy-table-ui.css?v=3">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body[data-theme="finexy"] {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            color: #0f172a;
            margin: 0;
        }

        /* ====== MODERN BUTTONS ====== */
        .qr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all .18s ease;
            line-height: 1.2;
        }
        .qr-btn-primary {
            background: var(--fx-primary, #FF6B35);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .12);
        }
        .qr-btn-primary:hover {
            background: var(--fx-primary-hover, #e85a24);
            transform: translateY(-1px);
        }
        .qr-btn-soft {
            background: var(--fx-primary-soft, #fff3ee);
            color: var(--fx-primary, #FF6B35) !important;
            border-color: rgba(15, 23, 42, .06);
        }
        .qr-btn-soft:hover {
            filter: brightness(.96);
            transform: translateY(-1px);
        }
        .qr-btn-ghost {
            background: #fff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }
        .qr-btn-ghost:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        /* ====== LIST PAGE ====== */
        .qr-page-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px 20px 48px;
        }
        .qr-hero-bar {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 18px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
        }
        .qr-hero-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .qr-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--fx-primary-soft, #fff3ee);
            color: var(--fx-primary, #FF6B35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .qr-hero-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            color: #0f172a;
        }
        .qr-hero-sub {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }
        .qr-hero-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .qr-info-banner {
            background: #fff;
            border-left: 4px solid var(--fx-primary, #FF6B35);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #334155;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 20px;
        }
        .qr-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px 18px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: transform .18s ease, box-shadow .18s ease;
            position: relative;
            overflow: hidden;
        }
        .qr-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--fx-primary, #FF6B35);
        }
        .qr-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, .08);
        }
        .qr-room-name {
            font-weight: 800;
            font-size: 16px;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .qr-room-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--fx-primary-soft, #fff3ee);
            color: var(--fx-primary, #FF6B35);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .qr-code-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            margin-bottom: 10px;
        }
        .qr-code-wrap img {
            display: block;
            width: 185px;
            height: 185px;
        }
        .qr-room-url {
            font-size: 11px;
            color: #94a3b8;
            word-break: break-all;
            margin-bottom: 14px;
        }
        .qr-card-actions {
            display: flex;
            justify-content: center;
            gap: 8px;
        }
        .qr-card-actions .qr-btn {
            flex: 1;
            padding: 8px 12px;
            font-size: 12.5px;
        }

        /* ====== SINGLE QR A4 MODERN COLORFUL-CLEAN POSTER ====== */
        .a4-toolbar {
            max-width: 210mm;
            margin: 18px auto 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 18px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .05);
        }
        .a4-stage {
            padding: 8px 16px 40px;
            display: flex;
            justify-content: center;
        }
        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, .16);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .a4-top-banner {
            background: linear-gradient(135deg, var(--fx-primary, #FF6B35) 0%, var(--fx-primary-hover, #d9480f) 100%);
            color: #fff;
            padding: 16mm 18mm 12mm;
            position: relative;
        }
        .a4-top-banner::after {
            content: '';
            position: absolute;
            right: -35mm;
            top: -35mm;
            width: 90mm;
            height: 90mm;
            border-radius: 50%;
            background: rgba(255, 255, 255, .10);
        }
        .a4-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: relative;
            z-index: 1;
        }
        .a4-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .a4-brand img {
            width: 56px;
            height: 56px;
            object-fit: contain;
            border-radius: 14px;
            background: #fff;
            padding: 5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
        }
        .a4-lib-name {
            font-size: 17px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.01em;
        }
        .a4-lib-addr {
            font-size: 12px;
            color: rgba(255, 255, 255, .86);
            margin-top: 2px;
        }
        .a4-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .2);
            backdrop-filter: blur(6px);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .a4-hero {
            text-align: center;
            padding: 10mm 18mm 6mm;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .a4-kicker {
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--fx-primary, #FF6B35);
            margin-bottom: 8px;
        }
        .a4-title {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
            letter-spacing: -.02em;
            margin: 0 0 10px;
        }
        .a4-code-chip {
            display: inline-block;
            margin: 0 auto;
            padding: 5px 16px;
            border-radius: 999px;
            background: var(--fx-primary-soft, #fff3ee);
            color: var(--fx-primary, #FF6B35);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .a4-qr-frame {
            margin: 9mm auto;
            width: 104mm;
            height: 104mm;
            padding: 8mm;
            border-radius: 28px;
            background: #ffffff;
            border: 3px solid var(--fx-primary-soft, #fff3ee);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .09), 0 0 0 1px #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .a4-qr-frame img {
            width: 100%;
            height: 100%;
            display: block;
        }

        .a4-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 2mm;
        }
        .a4-step {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: 3px solid var(--fx-primary, #FF6B35);
            border-radius: 14px;
            padding: 12px 10px;
            text-align: center;
        }
        .a4-step-num {
            width: 28px;
            height: 28px;
            line-height: 28px;
            margin: 0 auto 7px;
            border-radius: 50%;
            background: var(--fx-primary, #FF6B35);
            color: #fff;
            font-size: 12.5px;
            font-weight: 800;
        }
        .a4-step-txt {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            line-height: 1.35;
        }

        .a4-foot {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 10mm 18mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 11.5px;
            color: #475569;
        }
        .a4-foot-url {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10.5px;
            color: #64748b;
        }

        @media print {
            @page { size: A4 portrait; margin: 0; }
            body[data-theme="finexy"] {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print, .a4-toolbar, .qr-hero-bar, .qr-info-banner, .qr-card-actions {
                display: none !important;
            }
            .a4-stage, .qr-page-wrap { padding: 0 !important; }
            .a4-sheet {
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
            .qr-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
                padding: 12mm;
            }
            .qr-card {
                box-shadow: none !important;
                border: 1px dashed #cbd5e1 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .qr-code-wrap img { width: 210px; height: 210px; }
        }
    </style>
</head>
<body data-theme="finexy">

<?php if ($selectedRoom):
    $roomUrl = $baseUrl . '/' . $guestPath . '?room_code=' . rawurlencode($selectedRoom['code']);
    $qrImg   = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=' . rawurlencode($roomUrl);
    $logoUrl = $libraryLogo !== '' ? $baseUrl . '/uploads/branch/' . rawurlencode($libraryLogo) : '';
?>
    <div class="a4-toolbar no-print">
        <a href="<?= $baseUrl ?>/admin-qr" class="qr-btn qr-btn-ghost">
            <i class="fa fa-arrow-left"></i> Kembali ke Daftar QR
        </a>
        <div style="font-size:13px;font-weight:700;color:#475569;">
            Pratinjau Cetak A4 &mdash; <?= esc($selectedRoom['name']) ?>
        </div>
        <button type="button" class="qr-btn qr-btn-primary" onclick="window.print()">
            <i class="fa fa-print"></i> Cetak / Simpan PDF (A4)
        </button>
    </div>

    <div class="a4-stage">
        <div class="a4-sheet">
            <div class="a4-top-banner">
                <div class="a4-head">
                    <div class="a4-brand">
                        <?php if ($logoUrl !== ''): ?>
                            <img src="<?= esc($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
                        <?php endif; ?>
                        <div>
                            <div class="a4-lib-name"><?= esc($libraryName) ?></div>
                            <?php if ($libraryAddr !== ''): ?>
                                <div class="a4-lib-addr"><?= esc($libraryAddr) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="a4-pill">
                        <i class="fa fa-qrcode"></i> Buku Tamu Digital
                    </div>
                </div>
            </div>

            <div class="a4-hero">
                <div class="a4-kicker">Pindai Untuk Check-In Pengunjung</div>
                <h1 class="a4-title"><?= esc($selectedRoom['name']) ?></h1>
                <span class="a4-code-chip">Kode Ruang: <?= esc($selectedRoom['code']) ?></span>

                <div class="a4-qr-frame">
                    <img src="<?= esc($qrImg) ?>" alt="QR <?= esc($selectedRoom['code']) ?>">
                </div>

                <div class="a4-steps">
                    <div class="a4-step">
                        <div class="a4-step-num">1</div>
                        <div class="a4-step-txt">Buka Kamera HP atau Aplikasi QR Scanner</div>
                    </div>
                    <div class="a4-step">
                        <div class="a4-step-num">2</div>
                        <div class="a4-step-txt">Arahkan ke Kode QR di Atas</div>
                    </div>
                    <div class="a4-step">
                        <div class="a4-step-num">3</div>
                        <div class="a4-step-txt">Isi Nomor Anggota / Nama &amp; Simpan</div>
                    </div>
                </div>
            </div>

            <div class="a4-foot">
                <div class="a4-foot-url"><?= esc($roomUrl) ?></div>
                <div><strong>Terima kasih atas kunjungan Anda</strong></div>
            </div>
        </div>
    </div>

<?php else: ?>
<div class="qr-page-wrap">
    <div class="qr-hero-bar no-print">
        <div class="qr-hero-left">
            <div class="qr-hero-icon"><i class="fa fa-qrcode"></i></div>
            <div>
                <h1 class="qr-hero-title"><?= esc($pageTitle) ?></h1>
                <div class="qr-hero-sub">Cetak semua QR atau cetak per QR ukuran A4 untuk setiap ruang perpustakaan</div>
            </div>
        </div>
        <div class="qr-hero-actions">
            <a href="<?= $baseUrl ?>/dashboard" class="qr-btn qr-btn-ghost">
                <i class="fa fa-arrow-left"></i> Dashboard
            </a>
            <a href="<?= $baseUrl ?>/guest.php" target="_blank" rel="noopener" class="qr-btn qr-btn-soft">
                <i class="fa fa-external-link-alt"></i> Buka Buku Tamu
            </a>
            <button type="button" class="qr-btn qr-btn-primary" onclick="window.print();return false">
                <i class="fa fa-print"></i> Cetak Semua (Grid)
            </button>
        </div>
    </div>

    <?php if ($dbError !== null): ?>
        <div class="qr-info-banner no-print" style="border-left-color:#ef4444;color:#991b1b;">
            <i class="fa fa-exclamation-triangle mr-1"></i> <?= esc($dbError) ?>
        </div>
    <?php elseif (empty($rooms)): ?>
        <div class="qr-info-banner no-print">
            <i class="fa fa-info-circle mr-1"></i>
            Belum ada lokasi ruang aktif. Tambahkan data pada
            <a href="<?= $baseUrl ?>/master-lokasi-ruang">Lokasi Ruang</a> terlebih dahulu.
        </div>
    <?php else: ?>
        <div class="qr-info-banner no-print">
            <i class="fa fa-info-circle mr-1"></i>
            Klik <strong>Cetak A4</strong> pada masing-masing kartu ruang untuk mencetak poster QR ukuran A4 modern.
        </div>
    <?php endif; ?>

    <div class="qr-grid">
        <?php foreach ($rooms as $room):
            $url = $baseUrl . '/' . $guestPath . '?room_code=' . rawurlencode($room['code']);
        ?>
        <div class="qr-card">
            <div class="qr-room-name"><?= esc($room['name']) ?></div>
            <span class="qr-room-badge"><?= esc($room['code']) ?></span>
            <div>
                <div class="qr-code-wrap">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&amp;data=<?= rawurlencode($url) ?>"
                         alt="QR <?= esc($room['code']) ?>" loading="lazy">
                </div>
            </div>
            <div class="qr-room-url"><?= esc($url) ?></div>
            <div class="qr-card-actions no-print">
                <a href="<?= $baseUrl ?>/admin-qr?room=<?= rawurlencode($room['code']) ?>" class="qr-btn qr-btn-primary">
                    <i class="fa fa-print"></i> Cetak A4
                </a>
                <a href="<?= esc($url) ?>" target="_blank" rel="noopener" class="qr-btn qr-btn-ghost">
                    <i class="fa fa-external-link-alt"></i> Buka
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
</body>
</html>
