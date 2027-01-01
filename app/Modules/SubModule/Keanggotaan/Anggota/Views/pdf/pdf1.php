<?php
$rawMemberNo = preg_replace('/\s+/', '', (string) ($anggota->MemberNo ?? ''));
$formattedMemberNo = trim(chunk_split($rawMemberNo, 4, ' '));
$memberNoLen = strlen($rawMemberNo);
if ($memberNoLen > 14) {
    $memberNoFontSize = '22px';
} elseif ($memberNoLen > 10) {
    $memberNoFontSize = '27px';
} else {
    $memberNoFontSize = '34px';
}

$fullNameStr = trim((string) ($anggota->Fullname ?? ''));
$nameLen = function_exists('mb_strlen') ? mb_strlen($fullNameStr) : strlen($fullNameStr);
if ($nameLen > 30) {
    $nameFontSize = '26px';
    $identityTop = '196px';
} elseif ($nameLen > 22) {
    $nameFontSize = '32px';
    $identityTop = '204px';
} else {
    $nameFontSize = '38px';
    $identityTop = '210px';
}

$perpusNameStr = trim((string) ($perpus_name ?? 'Perpustakaan'));
$perpusNameLen = function_exists('mb_strlen') ? mb_strlen($perpusNameStr) : strlen($perpusNameStr);
if ($perpusNameLen > 52) {
    $perpusFontSize = '21px';
} elseif ($perpusNameLen > 36) {
    $perpusFontSize = '24px';
} else {
    $perpusFontSize = '27px';
}

$nppValue = trim((string) ($perpus_npp ?? ($npp ?? '')));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Anggota Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @media print {
            * { -webkit-print-color-adjust: exact !important; color-adjust: exact !important; print-color-adjust: exact !important; }
            body { margin: 0; padding: 0; background: white !important; overflow: hidden; }
            .toolbar, .settings, #status { display: none !important; }
            .workspace, .card-stage { width: auto !important; height: auto !important; display: block !important; }
            .card-wrap { transform: none !important; box-shadow: none !important; }
            .card { transform: scale(.82); transform-origin: top left; position: absolute; top: 0; left: 0; }
            @page { margin: 0; size: landscape; }
        }
        * { box-sizing: border-box; }
        body {
            background: #eef2f6;
            display: flex; flex-direction: column; align-items: center;
            justify-content: center;
            min-height: 100vh; margin: 0;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            padding: 20px 16px 28px;
            color: #0f172a;
        }

        /* --- Toolbar Atas --- */
        .toolbar {
            background: #ffffff;
            padding: 12px 22px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            margin-bottom: 18px;
            display: flex; gap: 12px; align-items: center; justify-content: space-between;
            width: 1164px; max-width: 100%;
            flex-wrap: wrap;
        }
        .toolbar-title {
            font-size: 15px; font-weight: 800; color: #0f172a;
            letter-spacing: 0.4px; text-transform: uppercase;
            display: flex; align-items: center; gap: 10px;
        }
        .toolbar-title::before {
            content: ''; display: inline-block; width: 8px; height: 20px;
            border-radius: 4px; background: #1565C0;
        }
        .toolbar-actions {
            display: flex; gap: 8px; align-items: center; flex-wrap: wrap;
        }
        .toolbar .btn {
            padding: 9px 16px; border: none; border-radius: 9px;
            cursor: pointer; font-weight: 700; font-size: 13px;
            font-family: inherit; transition: all 0.15s ease;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .toolbar .btn:hover { filter: brightness(0.95); transform: translateY(-1px); }
        .btn-print { background: #1565C0; color: #fff; }
        .btn-pdf { background: #0284c7; color: #fff; }
        .btn-email { background: #e11d48; color: #fff; }
        .btn-wa { background: #16a34a; color: #fff; }
        .btn-reset {
            background: #f8fafc; color: #475569;
            border: 1px solid #cbd5e1 !important;
        }
        .btn-reset:hover { background: #f1f5f9; color: #0f172a; }

        /* --- Workspace 2 Kolom (Kartu Kiri + Menu Samping Kanan) --- */
        .workspace {
            display: flex;
            align-items: stretch;
            justify-content: center;
            gap: 20px;
            width: 1164px;
            max-width: 100%;
        }
        @media (max-width: 1190px) {
            .toolbar, .workspace { width: 824px; }
            .workspace { flex-direction: column; align-items: center; }
        }

        /* --- Stage & Wrapper Kartu --- */
        .card-stage {
            width: 824px; height: 507px;
            position: relative;
            flex-shrink: 0;
        }
        .card-wrap {
            width: 1004px; height: 618px; position: absolute; top: 0; left: 0;
            border-radius: 24px; overflow: hidden;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
            transform: scale(0.8207); transform-origin: top left;
        }
        .card-wrap.no-scale { transform: none; position: relative; }

        /* --- Kanvas Kartu (1004 x 618 px) --- */
        .card {
            --badge-bg: #1565C0;
            --pill-tint: rgba(214, 232, 252, 0.85);
            --frame-tint: #c7e0ff;
            --curve-stroke: #93c5fd;
            width: 1004px; height: 618px;
            background: linear-gradient(135deg, #f4f9ff 0%, #dfeeff 52%, #cbe3ff 100%);
            background-size: cover; background-position: center; background-repeat: no-repeat;
            position: relative; overflow: hidden;
            border-radius: 24px;
        }
        .card::before {
            content: ''; position: absolute; inset: 0;
            background: var(--overlay, rgba(21, 101, 192, 0));
            z-index: 1; pointer-events: none;
        }
        .card-curves {
            position: absolute; inset: 0; width: 100%; height: 100%;
            z-index: 1; pointer-events: none; opacity: 0.45;
        }

        /* [1] Header Kiri: Logo Tanpa BG + Nama Perpustakaan + NPP */
        .header-left {
            position: absolute; top: 40px; left: 48px; z-index: 3;
            display: flex; align-items: center; gap: 18px;
            max-width: 660px;
        }
        .logo-box {
            width: 78px; height: 78px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-box img {
            width: 100%; height: 100%; object-fit: contain; display: block;
        }
        .header-text {
            display: flex; flex-direction: column; justify-content: center;
            max-width: 560px;
        }
        .lib-name {
            font-size: <?= $perpusFontSize ?>; font-weight: 800; color: #0f172a;
            line-height: 1.18; text-transform: uppercase; letter-spacing: 0.2px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .lib-npp {
            font-size: 18px; font-weight: 500; color: #1e293b;
            margin-top: 4px; letter-spacing: 0.3px;
        }

        /* [2] Header Kanan: Badge Jenis Anggota */
        .badge-jenis {
            position: absolute; top: 44px; right: 46px; z-index: 3;
            background: var(--badge-bg, #1565C0); color: #ffffff;
            font-size: 24px; font-weight: 800; text-transform: uppercase;
            padding: 12px 42px; border-radius: 999px; letter-spacing: 1px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
        }

        /* [3] Sisi Kiri Tengah: Foto Anggota */
        .photo-wrap {
            position: absolute; top: 158px; left: 48px;
            width: 260px; height: 340px; z-index: 3;
            border-radius: 24px; padding: 5px;
            background: var(--frame-tint, #c7e0ff);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }
        .foto-card {
            width: 100%; height: 100%;
            border-radius: 20px; border: 5px solid #ffffff;
            object-fit: cover; display: block; background: #f8fafc;
        }

        /* [4] Area Tengah: Nama Anggota, Kapsul Nomor Anggota, Masa Berlaku */
        .identity-info {
            position: absolute; top: <?= $identityTop ?>; left: 344px;
            width: 560px; max-width: 560px; z-index: 3;
            display: flex; flex-direction: column; align-items: flex-start;
            gap: 16px;
        }
        .nama-card {
            font-size: <?= $nameFontSize ?>; font-weight: 800; color: #0f172a;
            text-align: left; line-height: 1.15; text-transform: uppercase;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden; word-break: break-word; width: 100%;
        }
        .nomor-pill {
            background: linear-gradient(90deg, rgba(255,255,255,0.92) 0%, var(--pill-tint, rgba(214,232,252,0.85)) 100%);
            border: 2.5px solid #ffffff;
            border-radius: 999px;
            padding: 12px 30px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
            font-family: 'JetBrains Mono', monospace;
            font-size: <?= $memberNoFontSize ?>; font-weight: 600; color: #0f172a;
            letter-spacing: 3px; line-height: 1.1;
            white-space: nowrap; max-width: 430px; overflow: hidden; text-overflow: ellipsis;
        }
        .expiry-card {
            font-size: 16px; font-weight: 500; color: #0f172a;
            letter-spacing: 0.4px; text-transform: uppercase;
            padding-left: 4px;
        }

        /* [5] Pojok Kiri Bawah: Label Kartu */
        .footer-label {
            position: absolute; bottom: 42px; left: 48px; z-index: 3;
            font-size: 21px; font-weight: 500; color: #0f172a;
            letter-spacing: 0.5px; text-transform: uppercase;
        }

        /* [6] Pojok Kanan Bawah: QR Code (Border Putih Tipis & Presisi) + Caption */
        .qr-section {
            position: absolute; bottom: 34px; right: 46px; z-index: 3;
            display: flex; flex-direction: column; align-items: center; gap: 7px;
        }
        .qr-box {
            width: 152px; height: 152px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.09);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .qr-box img {
            width: 184px; height: 184px; max-width: none;
            display: block; flex-shrink: 0;
        }
        .qr-caption {
            font-size: 11px; font-weight: 600; color: #1e293b;
            letter-spacing: 0.6px; text-transform: uppercase; text-align: center;
        }

        /* --- Panel Pengaturan Samping (Sidebar Kanan) --- */
        .settings {
            background: #ffffff;
            padding: 18px 20px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            display: flex; flex-direction: column; justify-content: space-between;
            gap: 12px;
            width: 320px;
            min-height: 507px;
            flex-shrink: 0;
        }
        @media (max-width: 1190px) {
            .settings { width: 824px; min-height: auto; }
        }
        .settings-header {
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;
        }
        .settings-title {
            font-size: 13px; font-weight: 800; color: #0f172a;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .settings-body {
            display: flex; flex-direction: column; gap: 13px; flex: 1;
            justify-content: space-between;
        }
        .settings .g {
            display: flex; flex-direction: column; gap: 6px;
        }
        .settings .g-row {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
        }
        .settings .g-center {
            align-items: center;
        }
        .settings label {
            font-size: 11px; font-weight: 700; color: #64748b;
            text-transform: uppercase; letter-spacing: 0.4px;
        }
        .settings input[type="text"] {
            width: 100%; height: 36px; padding: 6px 12px;
            border: 1px solid #cbd5e1; border-radius: 9px;
            font-size: 12.5px; font-family: inherit; color: #0f172a;
            background: #f8fafc; outline: none; transition: border-color .15s, background .15s;
        }
        .settings input[type="text"]:focus { border-color: #1565C0; background: #fff; }
        .settings input[type="color"] {
            width: 34px; height: 34px; border: 2px solid #e2e8f0;
            border-radius: 8px; cursor: pointer; padding: 0; background: none;
        }
        .settings input[type="range"] { width: 100%; accent-color: #1565C0; cursor: pointer; }
        .settings input[type="file"] {
            width: 100%; font-size: 11.5px; color: #475569;
            background: #f8fafc; padding: 7px 10px;
            border: 1px dashed #cbd5e1; border-radius: 9px; cursor: pointer;
        }
        .presets { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .presets button {
            width: 28px; height: 28px; border-radius: 50%;
            border: 2.5px solid #fff;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.22);
            cursor: pointer; transition: transform .15s;
        }
        .presets button:hover { transform: scale(1.15); }
        .divider-h {
            width: 100%; height: 1px; background: #f1f5f9;
        }
        .btn-saved-bg {
            width: 100%; height: 32px; margin-top: 4px; padding: 0 12px;
            border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc;
            cursor: pointer; font-size: 11.5px; font-weight: 700; color: #334155;
            font-family: inherit; transition: all .15s;
        }
        .btn-saved-bg:hover { background: #f1f5f9; color: #0f172a; }
        #status { margin-top: 10px; font-weight: 700; font-size: 13px; min-height: 20px; text-align: center; }
        #status.success { color: #1565C0; }
        #status.error { color: #c62828; }
    </style>
</head>
<body>

<div class="toolbar">
    <div class="toolbar-title">Kartu Anggota Perpustakaan</div>
    <div class="toolbar-actions">
        <button class="btn btn-print" onclick="printCard()">Print</button>
        <button class="btn btn-pdf" onclick="dlPdf()">Download PDF</button>
        <button class="btn btn-email" onclick="sendEmail()">Kirim Email</button>
        <button class="btn btn-wa" onclick="sendWA()">Kirim WA</button>
        <button class="btn btn-reset" onclick="resetCard()">Reset</button>
    </div>
</div>

<div class="workspace">
    <div class="card-stage">
    <div class="card-wrap">
    <div class="card" id="card" data-member="<?= $anggota->ID ?>" data-phone="<?= $anggota->Phone ?>" data-nama="<?= htmlspecialchars($anggota->Fullname) ?>" data-memberno="<?= $anggota->MemberNo ?>">
        <!-- Ornamen Kurva Geometris Halus -->
        <svg class="card-curves" viewBox="0 0 1004 618" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M580 -40 C610 240, 760 440, 1040 530" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.6" fill="none"/>
            <path d="M260 640 C370 310, 620 130, 1030 130" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.6" fill="none"/>
            <path d="M620 650 C640 460, 760 320, 1030 280" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.3" fill="none"/>
        </svg>

        <!-- [1] Header Kiri (Logo Tanpa Background) -->
        <div class="header-left">
            <div class="logo-box">
                <img src="<?= $logo_base64 ?>" alt="Logo">
            </div>
            <div class="header-text">
                <div class="lib-name"><?= htmlspecialchars($perpus_name) ?></div>
                <?php if ($nppValue !== ''): ?>
                    <div class="lib-npp">NPP. <?= htmlspecialchars($nppValue) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- [2] Badge Jenis Anggota -->
        <div class="badge-jenis" id="badgeJenis"><?= htmlspecialchars($jenis_anggota_nama) ?></div>

        <!-- [3] Foto Anggota -->
        <div class="photo-wrap">
            <img src="<?= $photo_base64 ?>" alt="Foto" class="foto-card" id="photo">
        </div>

        <!-- [4] Identitas Utama Anggota -->
        <div class="identity-info">
            <div class="nama-card"><?= htmlspecialchars($anggota->Fullname) ?></div>
            <div class="nomor-pill"><?= htmlspecialchars($formattedMemberNo) ?></div>
            <div class="expiry-card">BERLAKU HINGGA &bull; <?= htmlspecialchars(strtoupper($end_date)) ?></div>
        </div>

        <!-- [5] Label Kartu Kiri Bawah -->
        <div class="footer-label">KARTU ANGGOTA PERPUSTAKAAN</div>

        <!-- [6] QR Code Kanan Bawah -->
        <div class="qr-section">
            <div class="qr-box"><img src="<?= $qr_image ?>" alt="QR"></div>
            <div class="qr-caption">SCAN DI SINI</div>
        </div>
    </div>
    </div>
    </div>

    <div class="settings">
        <div class="settings-header">
            <div class="settings-title">Pengaturan Kartu</div>
        </div>

        <div class="settings-body">
            <div class="g">
                <label>Nama Instansi</label>
                <input type="text" id="libNameInput" value="<?= htmlspecialchars($perpus_name) ?>" oninput="document.querySelector('.lib-name').textContent=this.value">
            </div>

            <div class="divider-h"></div>

            <div class="g">
                <label>Preset Background</label>
                <div class="presets">
                    <button style="background:linear-gradient(135deg,#dff0ff,#b8dcff)" onclick="applyThemePreset('blue')" title="Biru (Default)"></button>
                    <button style="background:linear-gradient(135deg,#dcfce7,#86efac)" onclick="applyThemePreset('green')" title="Hijau"></button>
                    <button style="background:linear-gradient(135deg,#ffedd5,#fdba74)" onclick="applyThemePreset('orange')" title="Oranye"></button>
                    <button style="background:linear-gradient(135deg,#fef9c3,#fde047)" onclick="applyThemePreset('yellow')" title="Kuning"></button>
                    <button style="background:linear-gradient(135deg,#f8fafc,#cbd5e1)" onclick="applyThemePreset('silver')" title="Silver / Putih"></button>
                    <button style="background:linear-gradient(135deg,#f3e8ff,#d8b4fe)" onclick="applyThemePreset('violet')" title="Violet"></button>
                    <button style="background:linear-gradient(135deg,#cffafe,#67e8f9)" onclick="applyThemePreset('cyan')" title="Cyan"></button>
                </div>
            </div>

            <div class="divider-h"></div>

            <div class="g">
                <label>Warna Badge Jenis Anggota</label>
                <div class="presets">
                    <button style="background:#1565C0" onclick="setBadgeColor('#1565C0')" title="Biru Corporate (Default)"></button>
                    <button style="background:#2E7D32" onclick="setBadgeColor('#2E7D32')" title="Hijau"></button>
                    <button style="background:#F26522" onclick="setBadgeColor('#F26522')" title="Oranye"></button>
                    <button style="background:#D97706" onclick="setBadgeColor('#D97706')" title="Kuning / Amber"></button>
                    <button style="background:#1E293B" onclick="setBadgeColor('#1E293B')" title="Navy Gelap"></button>
                </div>
            </div>

            <div class="divider-h"></div>

            <div class="g-row">
                <div class="g g-center">
                    <label>Warna</label>
                    <input type="color" id="bgColor" value="#dfeeff" onchange="setBg(this.value)">
                </div>
                <div class="g g-center">
                    <label>Overlay</label>
                    <input type="color" id="overlayColor" value="#1565c0" onchange="updOverlay()">
                </div>
                <div class="g" style="flex:1;">
                    <label>Opacity</label>
                    <input type="range" id="overlayOpacity" min="0" max="100" value="0" oninput="updOverlay()">
                </div>
            </div>

            <div class="divider-h"></div>

            <div class="g">
                <label>Gambar Background Kustom</label>
                <input type="file" id="bgImage" accept="image/*" onchange="uploadBg(event)">
                <?php if (!empty($backgroundStyle)): ?>
                    <button type="button" class="btn-saved-bg" onclick="useSavedBg()">Gunakan Gambar Tersimpan</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div id="status"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
const SAVED_BG_STYLE = <?= json_encode($backgroundStyle ?? '') ?>;
const THEME_PRESETS = {
    blue: {
        bg: 'linear-gradient(135deg, #f4f9ff 0%, #dfeeff 52%, #cbe3ff 100%)',
        pill: 'rgba(214, 232, 252, 0.85)',
        frame: '#c7e0ff',
        curve: '#93c5fd',
        colorInput: '#dfeeff'
    },
    green: {
        bg: 'linear-gradient(135deg, #f2fdf6 0%, #dcfce7 52%, #bbf7d0 100%)',
        pill: 'rgba(209, 250, 229, 0.85)',
        frame: '#a7f3d0',
        curve: '#6ee7b7',
        colorInput: '#dcfce7'
    },
    orange: {
        bg: 'linear-gradient(135deg, #fffaf5 0%, #ffedd5 52%, #fed7aa 100%)',
        pill: 'rgba(255, 237, 213, 0.85)',
        frame: '#fed7aa',
        curve: '#fdba74',
        colorInput: '#ffedd5'
    },
    yellow: {
        bg: 'linear-gradient(135deg, #fefef4 0%, #fef9c3 52%, #fef08a 100%)',
        pill: 'rgba(254, 249, 195, 0.85)',
        frame: '#fde68a',
        curve: '#fcd34d',
        colorInput: '#fef9c3'
    },
    silver: {
        bg: 'linear-gradient(135deg, #ffffff 0%, #f1f5f9 52%, #e2e8f0 100%)',
        pill: 'rgba(226, 232, 240, 0.85)',
        frame: '#cbd5e1',
        curve: '#94a3b8',
        colorInput: '#f1f5f9'
    },
    violet: {
        bg: 'linear-gradient(135deg, #fbf7ff 0%, #f3e8ff 52%, #e9d5ff 100%)',
        pill: 'rgba(237, 233, 254, 0.85)',
        frame: '#ddd6fe',
        curve: '#c4b5fd',
        colorInput: '#f3e8ff'
    },
    cyan: {
        bg: 'linear-gradient(135deg, #f2feff 0%, #cffafe 52%, #a5f3fc 100%)',
        pill: 'rgba(207, 250, 254, 0.85)',
        frame: '#a5f3fc',
        curve: '#67e8f9',
        colorInput: '#cffafe'
    }
};

function showSettingsTab(tab) {
    document.getElementById('tab-color').style.display = tab === 'color' ? 'flex' : 'none';
    document.getElementById('tab-bg').style.display = tab === 'bg' ? 'flex' : 'none';
    document.querySelectorAll('.settings-tabs .tab-btn').forEach(function(b, i) {
        if ((tab === 'color' && i === 0) || (tab === 'bg' && i === 1)) {
            b.classList.add('active');
        } else {
            b.classList.remove('active');
        }
    });
}

function useSavedBg() {
    if (!SAVED_BG_STYLE) return;
    const m = SAVED_BG_STYLE.match(/url\(['"]?([^'"]+)['"]?\)/);
    if (m && m[1]) {
        document.getElementById('card').style.background = `url('${m[1]}') center/cover no-repeat`;
    }
}

function st(m,t='success'){ const d=document.getElementById('status'); d.textContent=m; d.className=t; setTimeout(()=>{d.textContent='';d.className=''},2500); }

async function uploadBg(e) {
    const f=e.target.files[0]; if(!f) return;
    const r=new FileReader();
    r.onload=ev=>{document.getElementById('card').style.background=`url('${ev.target.result}') center/cover no-repeat`};
    r.readAsDataURL(f);
    const fd=new FormData(); fd.append('bgImage',f);
    try {
        const res=await fetch('<?= site_url("anggota/uploadBackground") ?>',{method:'POST',body:fd});
        const j=await res.json();
        st(j.success?j.message:'Error',j.success?'success':'error');
    } catch(e){st('Gagal upload','error');}
}

function setBg(c){
    const card=document.getElementById('card');
    card.style.background=`linear-gradient(135deg, #ffffff 0%, ${c} 100%)`;
}

function updOverlay(){
    const c=document.getElementById('overlayColor').value;
    const o=document.getElementById('overlayOpacity').value/100;
    const r=parseInt(c.substr(1,2),16),g=parseInt(c.substr(3,2),16),b=parseInt(c.substr(5,2),16);
    document.getElementById('card').style.setProperty('--overlay',`rgba(${r},${g},${b},${o})`);
}

function applyThemePreset(key){
    const p=THEME_PRESETS[key]||THEME_PRESETS.blue;
    const card=document.getElementById('card');
    card.style.background=p.bg;
    card.style.setProperty('--pill-tint',p.pill);
    card.style.setProperty('--frame-tint',p.frame);
    card.style.setProperty('--curve-stroke',p.curve);
    document.getElementById('bgColor').value=p.colorInput;
}

function setBadgeColor(c){
    document.getElementById('card').style.setProperty('--badge-bg',c);
}

function resetCard(){
    applyThemePreset('blue');
    setBadgeColor('#1565C0');
    document.getElementById('overlayColor').value='#1565c0';
    document.getElementById('overlayOpacity').value=0;
    document.getElementById('bgImage').value='';
    updOverlay();
    st('Reset OK');
}

async function captureCard(){const w=document.querySelector('.card-wrap');w.classList.add('no-scale');await new Promise(r=>setTimeout(r,50));const c=await html2canvas(document.getElementById('card'),{scale:2,useCORS:true,allowTaint:true,backgroundColor:null,width:1004,height:618});w.classList.remove('no-scale');return c;}

function printCard(){
    document.querySelector('.toolbar').style.display='none';
    document.querySelector('.settings').style.display='none';
    document.getElementById('status').style.display='none';
    const s=document.createElement('style');
    s.textContent=`@page{size:landscape;margin:0}@media print{body{margin:0!important;padding:0!important}.card{transform:scale(.82)!important;transform-origin:top left!important;position:absolute;top:0;left:0}}`;
    document.head.appendChild(s);
    window.print();
    setTimeout(()=>{document.querySelector('.toolbar').style.display='';document.querySelector('.settings').style.display='';document.getElementById('status').style.display='';document.head.removeChild(s);},1000);
}

async function sendEmail(){
    st('Mengirim email...');
    document.querySelector('.toolbar').style.display='none';
    document.querySelector('.settings').style.display='none';
    document.getElementById('status').style.display='none';
    await new Promise(r=>setTimeout(r,200));
    try {
        const c=await captureCard();
        document.querySelector('.toolbar').style.display='';
        document.querySelector('.settings').style.display='';
        document.getElementById('status').style.display='';
        const imgData=c.toDataURL('image/png');
        const mid=document.getElementById('card').dataset.member;
        const res=await fetch('<?= site_url("anggota/sendEmail") ?>',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'member_id='+encodeURIComponent(mid)+'&image='+encodeURIComponent(imgData)});
        const j=await res.json();
        if(j.success){alert(j.message);st(j.message,'success');}
        else{st(j.message,'error');}
    } catch(e){st('Error: '+e.message,'error');}
}

async function sendWA(){
    const waPhone=document.getElementById('card').dataset.phone;
    if(!waPhone){st('Nomor telepon tidak tersedia','error');return;}
    st('Menyiapkan gambar...');
    document.querySelector('.toolbar').style.display='none';
    document.querySelector('.settings').style.display='none';
    document.getElementById('status').style.display='none';
    await new Promise(r=>setTimeout(r,200));
    try {
        const c=await captureCard();
        document.querySelector('.toolbar').style.display='';
        document.querySelector('.settings').style.display='';
        document.getElementById('status').style.display='';
        const imgData=c.toDataURL('image/png');
        const mid=document.getElementById('card').dataset.member;
        const res=await fetch('<?= site_url("anggota/sendWhatsApp") ?>',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'member_id='+encodeURIComponent(mid)+'&image='+encodeURIComponent(imgData)});
        const j=await res.json();
        if(j.success){
            const nama=document.getElementById('card').dataset.nama;
            const noang=document.getElementById('card').dataset.memberno;
            const txt='Halo '+nama+'\nNomor Anggota '+noang+'\nBerikut kartu anggota perpustakaan Anda!\n\n'+j.url;
            location.href='https://wa.me/'+j.phone+'?text='+encodeURIComponent(txt);
            st('WhatsApp terbuka...','success');
        } else {
            st(j.message,'error');
        }
    } catch(e){st('Error: '+e.message,'error');}
}

async function dlPdf(){
    st('Membuat PDF...');
    document.querySelector('.toolbar').style.display='none';
    document.querySelector('.settings').style.display='none';
    document.getElementById('status').style.display='none';
    await new Promise(r=>setTimeout(r,200));
    try {
        const c=await captureCard();
        document.querySelector('.toolbar').style.display='';
        document.querySelector('.settings').style.display='';
        document.getElementById('status').style.display='';
        const {jsPDF}=window.jspdf;
        const pdf=new jsPDF({orientation:'landscape',unit:'mm',format:[254,157]});
        pdf.addImage(c.toDataURL('image/png'),'PNG',0,0,254,157);
        pdf.save('kartu-anggota.pdf');
        st('PDF siap');
    } catch(e){st('Error: '+e.message,'error');}
}

updOverlay();
</script>
</body>
</html>
