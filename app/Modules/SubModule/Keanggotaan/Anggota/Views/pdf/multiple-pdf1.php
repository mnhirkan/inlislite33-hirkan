<?php
// Multiple card print: 5 pairs (front-back) per A4 page, left-right, dotted cut guide.
// Expects: $members_data, $perpus_name, $logo_base64, $npp, $lokasi_perpustakaan.
$nppValue = trim((string) ($npp ?? ($perpus_npp ?? '')));
$lokasi = trim((string) ($lokasi_perpustakaan ?? ''));
// Card is 1004x618px. Fit into 90mm x 55.4mm cell. 1mm = 3.7795px @96dpi -> 90mm=340px.
$scale = (85.6 * 3.7795) / 1004; // kartu standar ID-1 85.6mm lebar
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Anggota Perpustakaan (Kolektif)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @media print {
            * { -webkit-print-color-adjust: exact !important; color-adjust: exact !important; print-color-adjust: exact !important; }
            body { margin: 0; padding: 0; background: #fff !important; }
            .toolbar { display: none !important; }
            .sheet { page-break-after: always; break-after: page; box-shadow: none !important; border: none !important; }
            .sheet:last-child { page-break-after: auto; break-after: auto; }
            @page { margin: 8mm; size: A4 portrait; }
        }
        * { box-sizing: border-box; }
        body {
            background: #eef2f6; margin: 0;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; color: #0f172a;
        }
        .toolbar {
            background: #fff; padding: 12px 22px; border-radius: 16px;
            border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(15,23,42,0.05);
            margin: 18px auto; display: flex; gap: 12px; align-items: center; justify-content: space-between;
            width: 794px; max-width: 100%; flex-wrap: wrap;
        }
        .toolbar-title { font-size: 15px; font-weight: 800; color: #0f172a; letter-spacing: 0.4px; text-transform: uppercase; }
        .btn-print { background: #1565C0; color: #fff; padding: 9px 16px; border: none; border-radius: 9px; cursor: pointer; font-weight: 700; font-size: 13px; }
        .btn-dl { background: #16a34a; color: #fff; padding: 9px 16px; border: none; border-radius: 9px; cursor: pointer; font-weight: 700; font-size: 13px; }
        .btn-dl:disabled { opacity: .6; cursor: not-allowed; }
        .status { font-size: 12px; color: #64748b; margin-left: 8px; }

        /* ===== A4 SHEET ===== */
        .sheet {
            width: 194mm; height: 281mm;
            background: #fff;
            margin: 0 auto 16px;
            position: relative;
            box-shadow: 0 12px 32px rgba(15,23,42,.12);
            border: 1px solid #e2e8f0;
            padding: 4mm;
        }
        .grid {
            display: flex; flex-direction: column;
            width: 100%; height: 100%;
            position: relative;
        }
        .row {
            display: flex;
            flex: 1 1 0;
            min-height: 0;
            position: relative;
        }
        .row + .row { border-top: 1px dashed #cbd5e1; }
        .cell {
            width: 50%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        .cell.right { border-left: 1px dashed #94a3b8; }

        /* card scaled to fit cell */
        .card-wrap {
            width: 1004px; height: 618px;
            transform: scale(<?= $scale ?>);
            transform-origin: center center;
            flex-shrink: 0;
        }

        /* ===== FRONT CARD (sama dengan pdf1) ===== */
        .card {
            --badge-bg: #1565C0;
            --pill-tint: rgba(214,232,252,0.85);
            --frame-tint: #c7e0ff;
            --curve-stroke: #93c5fd;
            width: 1004px; height: 618px;
            background: linear-gradient(135deg, #f4f9ff 0%, #dfeeff 52%, #cbe3ff 100%);
            position: relative; overflow: hidden; border-radius: 24px;
        }
        .card-curves { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; opacity: 0.45; }
        .header-left { position: absolute; top: 40px; left: 48px; z-index: 3; display: flex; align-items: center; gap: 18px; max-width: 660px; }
        .logo-box { width: 78px; height: 78px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .logo-box img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .header-text { display: flex; flex-direction: column; justify-content: center; max-width: 560px; }
        .lib-name { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.18; text-transform: uppercase; letter-spacing: 0.2px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .lib-npp { font-size: 18px; font-weight: 500; color: #1e293b; margin-top: 4px; letter-spacing: 0.3px; }
        .badge-jenis { position: absolute; top: 44px; right: 46px; z-index: 3; background: var(--badge-bg, #1565C0); color: #fff; font-size: 24px; font-weight: 800; text-transform: uppercase; padding: 12px 42px; border-radius: 999px; letter-spacing: 1px; box-shadow: 0 6px 18px rgba(15,23,42,0.14); }
        .photo-wrap { position: absolute; top: 158px; left: 48px; width: 260px; height: 340px; z-index: 3; border-radius: 24px; padding: 5px; background: var(--frame-tint, #c7e0ff); box-shadow: 0 12px 28px rgba(15,23,42,0.12); }
        .foto-card { width: 100%; height: 100%; border-radius: 20px; border: 5px solid #fff; object-fit: cover; display: block; background: #f8fafc; }
        .identity-info { position: absolute; top: 204px; left: 344px; width: 560px; max-width: 560px; z-index: 3; display: flex; flex-direction: column; align-items: flex-start; gap: 16px; }
        .nama-card { font-size: 32px; font-weight: 800; color: #0f172a; text-align: left; line-height: 1.15; text-transform: uppercase; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; width: 100%; }
        .nomor-pill { background: linear-gradient(90deg, rgba(255,255,255,0.92) 0%, var(--pill-tint, rgba(214,232,252,0.85)) 100%); border: 2.5px solid #fff; border-radius: 999px; padding: 12px 30px; box-shadow: 0 8px 22px rgba(15,23,42,0.08); font-family: 'JetBrains Mono', monospace; font-size: 27px; font-weight: 600; color: #0f172a; letter-spacing: 3px; line-height: 1.1; white-space: nowrap; max-width: 430px; overflow: hidden; text-overflow: ellipsis; }
        .expiry-card { font-size: 16px; font-weight: 500; color: #0f172a; letter-spacing: 0.4px; text-transform: uppercase; padding-left: 4px; }
        .footer-label { position: absolute; bottom: 42px; left: 48px; z-index: 3; font-size: 21px; font-weight: 500; color: #0f172a; letter-spacing: 0.5px; text-transform: uppercase; }
        .qr-section { position: absolute; bottom: 34px; right: 46px; z-index: 3; display: flex; flex-direction: column; align-items: center; gap: 7px; }
        .qr-box { width: 152px; height: 152px; background: #fff; border-radius: 14px; box-shadow: 0 8px 22px rgba(15,23,42,0.09); display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .qr-box img { width: 184px; height: 184px; max-width: none; display: block; flex-shrink: 0; }
        .qr-caption { font-size: 11px; font-weight: 600; color: #1e293b; letter-spacing: 0.6px; text-transform: uppercase; text-align: center; }

        /* ===== BACK CARD (sama dengan cetak-kartubelakang) ===== */
        .back-card {
            width: 1004px; height: 618px;
            background: linear-gradient(135deg, #f4f9ff 0%, #dfeeff 52%, #cbe3ff 100%);
            border-radius: 24px; overflow: hidden;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 60px; position: relative;
        }
        .back-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--overlay-color, rgba(21,101,192,0)); z-index: 1; }
        .decorative-shape { position: absolute; z-index: 2; opacity: 0.1; }
        .shape-1 { top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.15); border-radius: 50%; }
        .shape-2 { bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.12); border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        .shape-3 { top: 40%; left: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.08); transform: rotate(45deg); }
        .terms-section { z-index: 10; position: relative; }
        .terms-title { font-size: 32px; font-weight: 700; color: #0f172a; margin-bottom: 40px; text-align: left; letter-spacing: 1px; text-shadow: 1px 1px 2px rgba(255,255,255,0.5); }
        .terms-list { list-style: none; padding: 0; margin: 0; counter-reset: item; }
        .terms-list li { font-size: 24px; font-weight: 500; color: #0f172a; margin-bottom: 20px; line-height: 1.4; display: flex; align-items: flex-start; text-shadow: 1px 1px 2px rgba(255,255,255,0.3); }
        .terms-list li::before { content: counter(item) ". "; counter-increment: item; font-weight: 700; color: #0f172a; margin-right: 8px; min-width: 30px; }
        .separator { width: 100%; height: 3px; background: linear-gradient(90deg, transparent 0%, #1565c0 20%, #1565c0 80%, transparent 100%); margin: 30px 0; z-index: 10; position: relative; }
        .footer-section { text-align: center; z-index: 10; position: relative; }
        .office-name { font-size: 28px; font-weight: 700; color: #0f172a; margin-bottom: 8px; line-height: 1.3; text-shadow: 1px 1px 2px rgba(255,255,255,0.5); }
        .office-address { font-size: 20px; font-weight: 500; color: #0f172a; opacity: 0.9; text-shadow: 1px 1px 2px rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-title">Cetak Kartu Anggota (Kolektif) &mdash; <?= count($members_data) ?> Anggota</div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-print" onclick="window.print()">Cetak</button>
            <button type="button" class="btn-dl" id="btnDownloadPDF" onclick="downloadPDF()">Download PDF</button>
            <span class="status" id="dlStatus"></span>
        </div>
    </div>

    <?php
    $pages = array_chunk($members_data, 5);
    foreach ($pages as $page):
    ?>
    <div class="sheet">
        <div class="grid">
            <?php foreach ($page as $member):
                $anggota = $member['anggota'];
                $rawMemberNo = preg_replace('/\s+/', '', (string) ($anggota->MemberNo ?? ''));
                $formattedMemberNo = trim(chunk_split($rawMemberNo, 4, ' '));
                $fullNameStr = trim((string) ($anggota->Fullname ?? ''));
                $len = mb_strlen($fullNameStr);
                if ($len <= 12) { $nameFontSize = '38px'; $identityTop = '210px'; }
                elseif ($len <= 18) { $nameFontSize = '32px'; $identityTop = '204px'; }
                else { $nameFontSize = '26px'; $identityTop = '196px'; }
                $noLen = strlen($rawMemberNo);
                if ($noLen <= 8) { $memberNoFontSize = '34px'; }
                elseif ($noLen <= 12) { $memberNoFontSize = '27px'; }
                else { $memberNoFontSize = '22px'; }
            ?>
            <div class="row">
                <!-- FRONT (kiri) -->
                <div class="cell left">
                    <div class="card-wrap">
                        <div class="card">
                            <svg class="card-curves" viewBox="0 0 1004 618" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M580 -40 C610 240, 760 440, 1040 530" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.6" fill="none"/>
                                <path d="M260 640 C370 310, 620 130, 1030 130" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.6" fill="none"/>
                                <path d="M620 650 C640 460, 760 320, 1030 280" stroke="var(--curve-stroke, #93c5fd)" stroke-width="1.3" fill="none"/>
                            </svg>
                            <div class="header-left">
                                <div class="logo-box"><img src="<?= $logo_base64 ?>" alt="Logo"></div>
                                <div class="header-text">
                                    <div class="lib-name"><?= htmlspecialchars($perpus_name) ?></div>
                                    <?php if ($nppValue !== ''): ?>
                                        <div class="lib-npp">NPP. <?= htmlspecialchars($nppValue) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="badge-jenis"><?= htmlspecialchars($member['jenis_anggota_nama']) ?></div>
                            <div class="photo-wrap">
                                <img src="<?= $member['photo_base64'] ?>" alt="Foto" class="foto-card">
                            </div>
                            <div class="identity-info" style="top: <?= $identityTop ?>;">
                                <div class="nama-card" style="font-size: <?= $nameFontSize ?>;"><?= htmlspecialchars($anggota->Fullname) ?></div>
                                <div class="nomor-pill" style="font-size: <?= $memberNoFontSize ?>;"><?= htmlspecialchars($formattedMemberNo) ?></div>
                                <div class="expiry-card">BERLAKU HINGGA &bull; <?= htmlspecialchars(strtoupper($member['end_date'])) ?></div>
                            </div>
                            <div class="footer-label">KARTU ANGGOTA PERPUSTAKAAN</div>
                            <div class="qr-section">
                                <div class="qr-box"><img src="<?= $member['qr_image'] ?>" alt="QR"></div>
                                <div class="qr-caption">SCAN DI SINI</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BACK (kanan) -->
                <div class="cell right">
                    <div class="card-wrap">
                        <div class="back-card">
                            <div class="decorative-shape shape-1"></div>
                            <div class="decorative-shape shape-2"></div>
                            <div class="decorative-shape shape-3"></div>
                            <div class="terms-section">
                                <h2 class="terms-title">SYARAT DAN KETENTUAN</h2>
                                <ol class="terms-list">
                                    <li>Kartu ini tidak dapat dipindahtangankan</li>
                                    <li>Berlaku sesuai masa aktif yang tertera</li>
                                    <li>Wajib membawa kartu saat berkunjung</li>
                                    <li>Kehilangan kartu harap segera melapor</li>
                                </ol>
                            </div>
                            <div class="separator"></div>
                            <div class="footer-section">
                                <div class="office-name"><?= htmlspecialchars($perpus_name) ?></div>
                                <div class="office-address"><?= htmlspecialchars($lokasi) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <script>
        async function downloadPDF() {
            const btn = document.getElementById('btnDownloadPDF');
            const status = document.getElementById('dlStatus');
            btn.disabled = true;
            status.textContent = 'Membuat PDF...';
            const { jsPDF } = window.jspdf;
            // A4 portrait in px @96dpi: 794 x 1123
            const pdf = new jsPDF({ orientation: 'portrait', unit: 'px', format: [794, 1123] });
            const sheets = document.querySelectorAll('.sheet');
            for (let i = 0; i < sheets.length; i++) {
                status.textContent = 'Memproses halaman ' + (i + 1) + ' dari ' + sheets.length + '...';
                const canvas = await html2canvas(sheets[i], { scale: 2, backgroundColor: '#ffffff' });
                const img = canvas.toDataURL('image/jpeg', 0.95);
                if (i > 0) pdf.addPage([794, 1123], 'portrait');
                pdf.addImage(img, 'JPEG', 0, 0, 794, 1123);
            }
            status.textContent = 'Mengunduh...';
            pdf.save('kartu-anggota-kolektif.pdf');
            status.textContent = 'Selesai.';
            btn.disabled = false;
        }
    </script>
</body>
</html>
