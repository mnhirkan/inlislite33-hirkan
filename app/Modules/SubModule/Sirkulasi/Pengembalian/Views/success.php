<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style'); ?>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --ts-bg-stage: #e8eef5;
        --ts-ink: #0f172a;
        --ts-muted: #64748b;
        --ts-border: #e2e8f0;
        --ts-green: #16a34a;
        --ts-green-hover: #15803d;
        --ts-navy: #0f172a;
        --ts-blue: #2563eb;
    }

    body {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f1f5f9;
        color: var(--ts-ink);
    }

    .app-main__inner {
        padding: 12px 18px 28px !important;
    }

    /* ── Top Bar ── */
    .ts-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid var(--ts-border);
        border-radius: 14px;
        padding: 10px 18px;
        margin-bottom: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        flex-wrap: wrap;
        gap: 10px;
    }
    .ts-topbar-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        transition: all .15s;
    }
    .ts-topbar-back:hover {
        background: #f1f5f9;
        color: #0f172a;
        text-decoration: none;
    }
    .ts-topbar-title {
        font-size: 13.5px;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ts-topbar-title .dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--ts-green);
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.18);
    }
    .ts-topbar-meta {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ts-muted);
    }

    /* ── Split Screen Grid ── */
    .ts-workspace {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 20px;
        align-items: start;
        margin-bottom: 30px;
    }

    /* ── Left Column: Thermal / A4 Receipt Stage ── */
    .receipt-stage {
        background: linear-gradient(145deg, #e9eff6 0%, #dde6f1 100%);
        border: 1px solid #d5e0ec;
        border-radius: 20px;
        padding: 28px 18px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 580px;
        box-shadow: inset 0 2px 8px rgba(15, 23, 42, 0.04);
        overflow-x: auto;
    }

    .receipt-paper {
        width: 380px;
        max-width: 100%;
        background: #ffffff;
        color: #0f172a;
        font-family: 'JetBrains Mono', 'Consolas', 'Courier New', monospace;
        padding: 26px 24px 28px;
        position: relative;
        box-shadow: 0 20px 38px -10px rgba(15, 23, 42, 0.18), 0 6px 14px -4px rgba(15, 23, 42, 0.08);
        transition: all 0.2s ease;
    }
    .receipt-paper.paper-58 {
        width: 286px;
        padding: 20px 15px 22px;
        font-size: 11px;
    }

    /* ── Half-A4 Mode (Setengah Halaman A4) ── */
    .receipt-paper.paper-a4 {
        width: 680px;
        max-width: 100%;
        padding: 24px 28px 20px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
    }
    .receipt-paper.paper-a4::before,
    .receipt-paper.paper-a4::after {
        display: none !important;
    }
    .receipt-paper.paper-a4 .rc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: left;
        border-bottom: 2px solid #0f172a;
        padding-bottom: 10px;
        margin-bottom: 12px;
        gap: 12px;
    }
    .receipt-paper.paper-a4 .rc-header-titles {
        order: 1;
    }
    .receipt-paper.paper-a4 .rc-type-pill {
        order: 2;
        margin-bottom: 0;
        font-size: 11px;
        padding: 4px 12px;
    }
    .receipt-paper.paper-a4 .rc-sep-double,
    .receipt-paper.paper-a4 .rc-sep-dashed {
        display: none;
    }
    .receipt-paper.paper-a4 .rc-meta-wrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 12px;
    }
    .receipt-paper.paper-a4 .rc-meta-group {
        margin-bottom: 0;
        font-size: 12px;
    }
    .receipt-paper.paper-a4 .rc-due-box {
        padding: 7px 12px;
        margin: 10px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        text-align: center;
    }
    .receipt-paper.paper-a4 .rc-due-title {
        margin-bottom: 0;
        font-size: 12px;
    }
    .receipt-paper.paper-a4 .rc-book-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 6px 0;
        margin-bottom: 4px;
        width: 100%;
        box-sizing: border-box;
    }
    .receipt-paper.paper-a4 .rc-book-item > .rc-book-main {
        flex: 1 1 0%;
        min-width: 0;
        max-width: 100%;
    }
    .receipt-paper.paper-a4 .rc-book-item > .rc-book-due {
        flex: 0 0 auto;
        white-space: nowrap;
        text-align: right;
        padding-left: 0;
    }
    .receipt-paper.paper-a4 .rc-bottom-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        border-top: 1.5px dashed #94a3b8;
        padding-top: 10px;
        margin-top: 10px;
    }
    .receipt-paper.paper-a4 .rc-bottom-left {
        text-align: left;
    }
    .receipt-paper.paper-a4 .rc-summary {
        margin: 0 0 6px;
    }
    .receipt-paper.paper-a4 .rc-footer {
        text-align: left;
        margin-top: 0;
    }
    .receipt-paper.paper-a4 .rc-qr-wrap {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: right;
    }
    .receipt-paper.paper-a4 .rc-qr-box {
        width: 82px;
        height: 82px;
        margin: 0;
        order: 2;
    }
    .receipt-paper.paper-a4 .rc-qr-box img {
        width: 98px;
        height: 98px;
    }
    .receipt-paper.paper-a4 .rc-qr-caption {
        order: 1;
        max-width: 130px;
        font-size: 9.5px;
        line-height: 1.35;
    }

    /* Zig-zag serrated paper edges */
    .receipt-paper::before,
    .receipt-paper::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        height: 10px;
        background-size: 16px 10px;
        background-repeat: repeat-x;
    }
    .receipt-paper::before {
        top: -10px;
        background-image:
            linear-gradient(-45deg, #ffffff 5px, transparent 0),
            linear-gradient(45deg, #ffffff 5px, transparent 0);
    }
    .receipt-paper::after {
        bottom: -10px;
        background-image:
            linear-gradient(135deg, #ffffff 5px, transparent 0),
            linear-gradient(-135deg, #ffffff 5px, transparent 0);
    }

    /* Receipt Typography & Elements */
    .rc-header {
        text-align: center;
        margin-bottom: 10px;
    }
    .rc-type-pill {
        display: inline-block;
        background: #dbeafe;
        color: #1e40af;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 6px;
        text-transform: uppercase;
    }
    .rc-lib-name {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        letter-spacing: -0.3px;
        margin-bottom: 3px;
        word-break: break-word;
    }
    .receipt-paper.paper-58 .rc-lib-name {
        font-size: 15px;
    }
    .rc-subtitle {
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
    }
    .rc-sep-double {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        overflow: hidden;
        white-space: nowrap;
        margin: 8px 0 12px;
        letter-spacing: 0.5px;
        text-align: center;
    }
    .rc-sep-dashed {
        border-top: 1.5px dashed #94a3b8;
        margin: 12px 0;
    }
    .rc-meta-group {
        font-size: 12.5px;
        line-height: 1.55;
        margin-bottom: 10px;
        color: #0f172a;
    }
    .receipt-paper.paper-58 .rc-meta-group {
        font-size: 11px;
    }
    .rc-meta-line {
        word-break: break-word;
    }
    .rc-meta-line strong {
        font-weight: 800;
    }

    /* Status / Denda Highlight Box */
    .rc-due-box {
        border: 1.5px solid #0f172a;
        background: #f0fdf4;
        border-radius: 6px;
        padding: 9px 10px;
        text-align: center;
        margin: 12px 0;
    }
    .rc-due-box.is-late {
        background: #fef2f2;
        border-color: #991b1b;
    }
    .rc-due-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .rc-due-box.is-late .rc-due-title {
        color: #991b1b;
    }
    .receipt-paper.paper-58 .rc-due-title {
        font-size: 11px;
    }
    .rc-due-sub {
        font-size: 10.5px;
        color: #334155;
        line-height: 1.35;
    }

    /* Book Items on Receipt */
    .rc-book-list {
        margin: 10px 0;
    }
    .rc-book-item {
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dotted #cbd5e1;
        font-size: 12.5px;
        line-height: 1.45;
    }
    .rc-book-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .receipt-paper.paper-58 .rc-book-item {
        font-size: 11px;
    }
    .rc-book-main {
        min-width: 0;
        width: 100%;
    }
    .rc-book-title {
        display: flex;
        align-items: baseline;
        gap: 6px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 2px;
        width: 100%;
    }
    .rc-book-num {
        flex: 0 0 auto;
        min-width: 24px;
    }
    .receipt-paper.paper-58 .rc-book-num {
        min-width: 18px;
    }
    .rc-book-text {
        flex: 1 1 0%;
        min-width: 0;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .rc-book-detail {
        color: #1e293b;
        font-size: 12px;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .rc-book-sub,
    .rc-book-due {
        padding-left: 30px;
    }
    .receipt-paper.paper-58 .rc-book-sub,
    .receipt-paper.paper-58 .rc-book-due {
        padding-left: 24px;
    }
    .receipt-paper.paper-58 .rc-book-detail {
        font-size: 10.5px;
    }
    .rc-summary {
        font-size: 13px;
        font-weight: 800;
        margin: 10px 0 12px;
        color: #0f172a;
    }

    /* QR Code Section on Receipt */
    .rc-qr-wrap {
        text-align: center;
        margin: 12px 0 10px;
    }
    .rc-qr-box {
        width: 112px;
        height: 112px;
        margin: 0 auto 6px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
    }
    .rc-qr-box img {
        width: 134px;
        height: 134px;
        max-width: none;
        display: block;
    }
    .rc-qr-caption {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.4px;
        color: #0f172a;
        text-transform: uppercase;
    }
    .rc-footer {
        text-align: center;
        margin-top: 12px;
        font-size: 11.5px;
        line-height: 1.45;
    }
    .rc-footer-thanks {
        font-weight: 800;
        text-transform: uppercase;
        color: #0f172a;
    }
    .rc-footer-sub {
        font-size: 10.5px;
        color: #475569;
    }

    /* ── Right Column: Sticky Control Panel ── */
    .control-panel {
        background: #ffffff;
        border: 1px solid var(--ts-border);
        border-radius: 20px;
        padding: 20px 20px;
        position: sticky;
        top: 72px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .cp-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .cp-head-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #dcfce7;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .cp-head h3 {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .cp-head p {
        font-size: 11.5px;
        color: var(--ts-muted);
        margin: 2px 0 0;
    }

    /* Action Buttons Stack */
    .cp-btn-stack {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-bottom: 16px;
    }
    .cp-btn {
        width: 100%;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s ease;
        border: 1.5px solid transparent;
    }
    .cp-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }
    .cp-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }
    .cp-btn-print {
        background: var(--ts-green);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.28);
    }
    .cp-btn-print:hover {
        background: var(--ts-green-hover);
        color: #ffffff;
    }
    .cp-btn-outline {
        background: #ffffff;
        color: #1e293b;
        border-color: #cbd5e1;
    }
    .cp-btn-outline:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }
    .cp-btn-outline .fa-download { color: #0284c7; }
    .cp-btn-outline .fa-envelope { color: #2563eb; }
    .cp-btn-outline .fa-whatsapp { color: #16a34a; font-size: 16px; }
    .cp-btn-new {
        background: var(--ts-navy);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }
    .cp-btn-new:hover {
        background: #1e293b;
        color: #ffffff;
    }

    /* Sections inside Control Panel */
    .cp-section {
        border-top: 1px solid #f1f5f9;
        padding-top: 14px;
        margin-top: 14px;
    }
    .cp-section-title {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .cp-sub-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }
    .cp-radio-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }
    .cp-radio-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        margin: 0;
    }
    .cp-radio-label input[type="radio"] {
        width: 16px;
        height: 16px;
        accent-color: #2563eb;
        cursor: pointer;
    }

    /* Mobile Sticky Bar */
    .ts-mobile-bar {
        display: none;
    }

    @media screen and (max-width: 992px) {
        .ts-workspace {
            grid-template-columns: 1fr;
        }
        .control-panel {
            position: static;
        }
    }

    @media screen and (max-width: 768px) {
        body { padding-bottom: 78px; }
        .app-main__inner { padding: 8px 10px 24px !important; }
        .ts-topbar { padding: 10px 12px; }
        .ts-topbar-title { font-size: 12px; }
        .receipt-stage { padding: 18px 10px; min-height: auto; }
        .receipt-paper.paper-a4 {
            padding: 16px 14px;
        }
        .receipt-paper.paper-a4 .rc-header,
        .receipt-paper.paper-a4 .rc-due-box,
        .receipt-paper.paper-a4 .rc-book-item,
        .receipt-paper.paper-a4 .rc-bottom-wrap {
            flex-direction: column;
            align-items: flex-start;
        }
        .receipt-paper.paper-a4 .rc-book-item > .rc-book-due {
            padding-left: 30px;
            text-align: left;
        }
        .receipt-paper.paper-a4 .rc-meta-wrap {
            grid-template-columns: 1fr;
            gap: 8px;
        }
        .receipt-paper.paper-a4 .rc-qr-wrap {
            align-self: center;
            flex-direction: column;
            text-align: center;
        }
        .receipt-paper.paper-a4 .rc-qr-box { order: 1; }
        .receipt-paper.paper-a4 .rc-qr-caption { order: 2; max-width: none; }
        .ts-mobile-bar {
            display: flex;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid #cbd5e1;
            padding: 9px 12px;
            gap: 8px;
            z-index: 1050;
            box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
        }
        .ts-mobile-bar .cp-btn {
            padding: 10px 10px;
            font-size: 12.5px;
        }
    }

    /* ── Print Rules (80mm, 58mm, & Half-A4 Multi-Page) ── */
    @media print {
        html,
        body {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
        }
        .navbar-dash,
        .sidebar-dash,
        .sidebar-overlay-dash,
        .sidebar-collapse-btn,
        .sidebar-argon,
        .argon-header,
        .mobile-menu-toggle,
        .app-page-title,
        .footer-dash-credit,
        .bottom-nav-member,
        .ts-topbar,
        .control-panel,
        .ts-mobile-bar,
        .no-print {
            display: none !important;
        }
        .main-dash,
        .app-main__outer,
        .app-main__inner,
        .ts-workspace,
        .receipt-stage {
            position: static !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            overflow: visible !important;
        }
        #thermal-receipt {
            position: static !important;
            display: block !important;
            width: 80mm !important;
            margin: 0 !important;
            padding: 4mm 5mm !important;
            box-shadow: none !important;
            border: none !important;
            background: #ffffff !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            page-break-inside: auto !important;
            break-inside: auto !important;
        }
        #thermal-receipt.paper-58 {
            width: 58mm !important;
            padding: 3mm 3.5mm !important;
        }
        #thermal-receipt.paper-a4 {
            width: 100% !important;
            max-width: 100% !important;
            padding: 8mm 8mm 6mm 8mm !important;
            border: 1px solid #334155 !important;
            border-radius: 6px !important;
            box-sizing: border-box !important;
            -webkit-box-decoration-break: clone;
            box-decoration-break: clone;
        }
        #thermal-receipt::before,
        #thermal-receipt::after {
            display: none !important;
        }
        .rc-book-list {
            page-break-inside: auto !important;
            break-inside: auto !important;
        }
        .rc-book-item,
        .rc-bottom-wrap,
        .rc-due-box,
        .rc-meta-wrap,
        .rc-header {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .rc-type-pill {
            border: 1px solid #000 !important;
            background: transparent !important;
            color: #000 !important;
        }
        .rc-due-box {
            background: transparent !important;
            border: 1.5px solid #000 !important;
        }
    }
    <?php
    helper('auth');
    $isLoggedIn = function_exists('logged_in') && logged_in();
    ?>
    <?php if (!$isLoggedIn): ?>
    .sidebar-dash,
    .sidebar-overlay-dash,
    .sidebar-collapse-btn,
    .sidebar-toggle-dash,
    .user-dropdown-wrap {
        display: none !important;
    }
    .main-dash {
        margin-left: auto !important;
        margin-right: auto !important;
        max-width: 1140px;
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    <?php endif; ?>
</style>
<style id="print-page-style">
    @media print {
        @page { size: A4 portrait; margin: 15mm 10mm 10mm 10mm; }
    }
</style>
<?= $this->endSection('style'); ?>

<?php if (!$isLoggedIn): ?>
<?= $this->section('sidebar'); ?>
<!-- Mode Verifikasi Publik -->
<?= $this->endSection('sidebar'); ?>
<?php endif; ?>

<?= $this->section('page'); ?>
<?php
$perpusName = trim((string) ($perpus_name ?? ''));
if ($perpusName === '') {
    $db = db_connect();
    $perpusName = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
}
$nppVal     = trim((string) ($perpus_npp ?? ''));
if ($nppVal === '') {
    $db = db_connect();
    $nppVal = $db->table('settingparameters')->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value
           ?? $db->table('settingparameters')->where('Name', 'NPP')->get()->getRow()->Value
           ?? '-';
}
$transNo     = !empty($loan_id) ? $loan_id : (!empty($items[0]->CollectionLoan_id) ? $items[0]->CollectionLoan_id : '-');
if (empty($qr_image) && !empty($items)) {
    try {
        $qrOpts   = new \chillerlan\QRCode\QROptions(['scale' => 6, 'imageBase64' => true]);
        $qrCode   = new \chillerlan\QRCode\QRCode($qrOpts);
        $qr_image = $qrCode->render(site_url('sirkulasi-pengembalian/success?item_ids=' . implode(',', array_column($items, 'ID'))));
    } catch (\Throwable $e) {
        $qr_image = '';
    }
}
$memberName  = $member->Fullname ?? '-';
$memberNo    = $member->MemberNo ?? '-';
$memberPhone = trim((string) ($member->Phone ?? ''));
$displayPhone = $memberPhone ?: '-';
if (!$isLoggedIn && strlen($memberPhone) > 6) {
    $displayPhone = substr($memberPhone, 0, 4) . str_repeat('*', max(3, strlen($memberPhone) - 7)) . substr($memberPhone, -3);
}
$memberEmail = $member->Email ?? '';
$returnTime  = !empty($return_date) ? strtotime($return_date) : time();
?>
<div class="app-main__inner">

    <!-- Top Navigation Bar -->
    <div class="ts-topbar no-print">
        <?php if ($isLoggedIn): ?>
        <a href="<?= base_url('sirkulasi-pengembalian') ?>" class="ts-topbar-back">
            <i class="fa fa-arrow-left"></i> Daftar Pengembalian
        </a>
        <div class="ts-topbar-title">
            <span class="dot"></span> TRANSAKSI PENGEMBALIAN SELESAI
        </div>
        <?php else: ?>
        <a href="<?= base_url('opac') ?>" class="ts-topbar-back">
            <i class="fa fa-search"></i> Katalog OPAC
        </a>
        <div class="ts-topbar-title" style="color:#15803d;">
            <span class="dot"></span> BUKTI PENGEMBALIAN TERVERIFIKASI SISTEM
        </div>
        <?php endif; ?>
        <div class="ts-topbar-meta">
            No. Transaksi: <strong>#<?= esc($transNo) ?></strong>
        </div>
    </div>

    <!-- Split Screen 2-Column Workspace -->
    <div class="ts-workspace">

        <!-- Kolom Kiri: Kertas Struk Thermal / Setengah A4 -->
        <div class="receipt-stage">
            <div class="receipt-paper paper-a4" id="thermal-receipt">
                <div class="rc-header">
                    <div class="rc-type-pill">BUKTI PENGEMBALIAN</div>
                    <div class="rc-header-titles">
                        <div class="rc-lib-name"><?= esc($perpusName) ?></div>
                        <div class="rc-subtitle">NPP: <?= esc($nppVal ?: '-') ?></div>
                    </div>
                </div>

                <div class="rc-sep-double">==================================</div>

                <div class="rc-meta-wrap">
                    <div class="rc-meta-group">
                        <div class="rc-meta-line">No. Transaksi: <strong>#<?= esc($transNo) ?></strong></div>
                        <div class="rc-meta-line">Waktu Kembali: <?= date('d/m/Y H:i:s', $returnTime) ?></div>
                    </div>

                    <div class="rc-meta-group">
                        <div class="rc-meta-line">Nama: <strong><?= esc(strtoupper($memberName)) ?></strong></div>
                        <div class="rc-meta-line">NO. ANGGOTA: <?= esc($memberNo) ?></div>
                        <div class="rc-meta-line">Telp: <?= esc($displayPhone) ?></div>
                    </div>
                </div>

                <?php if (($violation_count ?? 0) > 0): ?>
                <div class="rc-due-box is-late">
                    <div class="rc-due-title">[!] TERLAMBAT: <?= (int) $violation_count ?> BUKU</div>
                    <div class="rc-due-sub">
                        Total Denda: <strong>Rp <?= number_format((float) ($total_denda ?? 0), 0, ',', '.') ?></strong>
                    </div>
                </div>
                <?php else: ?>
                <div class="rc-due-box">
                    <div class="rc-due-title">[✓] STATUS: TEPAT WAKTU</div>
                    <div class="rc-due-sub">Terima kasih telah mengembalikan buku tepat waktu</div>
                </div>
                <?php endif; ?>

                <div class="rc-book-list">
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $idx => $item): ?>
                        <?php $lateDays = (int) ($item->LateDays ?? 0); ?>
                        <div class="rc-book-item">
                            <div class="rc-book-main">
                                <div class="rc-book-title">
                                    <span class="rc-book-num"><?= ($idx + 1) ?>.</span>
                                    <span class="rc-book-text"><?= esc(preg_replace('/\s+/', ' ', trim((string) $item->Title))) ?></span>
                                </div>
                                <div class="rc-book-detail rc-book-sub">
                                    Barcode: <?= esc($item->NomorBarcode) ?>
                                    | Jatuh Tempo: <?= !empty($item->DueDate) ? date('d/m/Y', strtotime($item->DueDate)) : '-' ?>
                                </div>
                            </div>
                            <div class="rc-book-detail rc-book-due">
                                Status: <strong><?= $lateDays > 0 ? 'TERLAMBAT +' . $lateDays . ' HARI' : 'TEPAT WAKTU' ?></strong>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="rc-sep-dashed"></div>

                <div class="rc-bottom-wrap">
                    <div class="rc-bottom-left">
                        <div class="rc-summary">
                            Jumlah Kembali: <?= count($items ?? []) ?> Buku
                            <?php if (($total_denda ?? 0) > 0): ?>
                            <br>Total Denda: Rp <?= number_format((float) $total_denda, 0, ',', '.') ?>
                            <?php endif; ?>
                        </div>
                        <div class="rc-footer">
                            <div class="rc-footer-thanks">TERIMA KASIH TELAH BERKUNJUNG</div>
                            <div class="rc-footer-sub">Dicetak: <?= date('d/m/Y H:i') ?></div>
                        </div>
                    </div>

                    <?php if (!empty($qr_image)): ?>
                    <div class="rc-qr-wrap">
                        <div class="rc-qr-box">
                            <img src="<?= $qr_image ?>" alt="QR Verifikasi">
                        </div>
                        <div class="rc-qr-caption">PINDAI UNTUK VERIFIKASI PENGEMBALIAN</div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="rc-sep-double" style="margin-top:8px;margin-bottom:0;">==================================</div>
            </div>
        </div>

        <!-- Kolom Kanan: Panel Kontrol & Aksi -->
        <div class="control-panel no-print">
            <div class="cp-head">
                <div class="cp-head-icon"><i class="fa fa-check"></i></div>
                <div>
                    <h3><?= $isLoggedIn ? 'Pengembalian Selesai' : 'Struk Terverifikasi' ?></h3>
                    <p><?= $isLoggedIn ? 'Struk siap dicetak atau disimpan (.JPG)' : 'Bukti pengembalian resmi terdaftar di sistem' ?></p>
                </div>
            </div>

            <!-- Pengaturan Cetak -->
            <div class="cp-section" style="border-top:none;padding-top:0;margin-top:0;margin-bottom:14px;">
                <div class="cp-sub-label">Format Kertas:</div>
                <div class="cp-radio-group">
                    <label class="cp-radio-label">
                        <input type="radio" name="paper_size" value="a4" checked onchange="setPaperSize('a4')"> A4 (1/2 Hal)
                    </label>
                    <label class="cp-radio-label">
                        <input type="radio" name="paper_size" value="80" onchange="setPaperSize('80')"> 80 mm
                    </label>
                    <label class="cp-radio-label">
                        <input type="radio" name="paper_size" value="58" onchange="setPaperSize('58')"> 58 mm
                    </label>
                </div>
            </div>

            <div class="cp-btn-stack">
                <button type="button" class="cp-btn cp-btn-print" onclick="window.print()">
                    <i class="fa fa-print"></i> Cetak Struk (Enter)
                </button>

                <button type="button" class="cp-btn cp-btn-outline" id="btn-save-jpg"
                        onclick="simpanStrukJpg()">
                    <i class="fa fa-download"></i> Simpan Struk (JPG)
                </button>

                <?php if ($isLoggedIn): ?>
                <button type="button" class="cp-btn cp-btn-outline" id="btn-send-email"
                        onclick="kirimStrukEmail()">
                    <i class="fa fa-envelope"></i> Kirim ke Email (JPG)
                </button>

                <button type="button" class="cp-btn cp-btn-outline" id="btn-send-wa"
                        onclick="kirimStrukWA()">
                    <i class="fa fa-whatsapp"></i> Kirim ke WA (JPG)
                </button>

                <a href="<?= base_url('sirkulasi-pengembalian/create') ?>" class="cp-btn cp-btn-new" id="btn-new-trans">
                    <i class="fa fa-undo"></i> Pengembalian Baru (Space)
                </a>
                <?php endif; ?>
            </div>

            <!-- Pintasan Sirkulasi -->
            <div class="cp-section">
                <div class="cp-section-title"><?= $isLoggedIn ? 'Pintasan Sirkulasi' : 'Navigasi Layanan' ?></div>
                <div class="cp-btn-stack" style="margin-bottom:0;">
                    <?php if ($isLoggedIn): ?>
                    <a href="<?= base_url('sirkulasi-pengembalian') ?>" class="cp-btn cp-btn-outline">
                        <i class="fa fa-list"></i> Daftar Pengembalian
                    </a>
                    <a href="<?= base_url('sirkulasi-peminjaman/create') ?>" class="cp-btn cp-btn-outline">
                        <i class="fa fa-book"></i> Sirkulasi Peminjaman
                    </a>
                    <a href="<?= base_url('dashboard') ?>" class="cp-btn cp-btn-outline">
                        <i class="fa fa-home"></i> Kembali ke Beranda
                    </a>
                    <?php else: ?>
                    <a href="<?= base_url('opac') ?>" class="cp-btn cp-btn-outline">
                        <i class="fa fa-search"></i> Cari Buku di Katalog OPAC
                    </a>
                    <a href="<?= base_url('login') ?>" class="cp-btn cp-btn-outline">
                        <i class="fa fa-lock"></i> Login Petugas Sirkulasi
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- Mobile Sticky Bottom Action Bar -->
    <div class="ts-mobile-bar no-print">
        <button type="button" class="cp-btn cp-btn-print" onclick="window.print()">
            <i class="fa fa-print"></i> Cetak
        </button>
        <button type="button" class="cp-btn cp-btn-outline" onclick="simpanStrukJpg()">
            <i class="fa fa-download"></i> Simpan JPG
        </button>
        <?php if ($isLoggedIn): ?>
        <button type="button" class="cp-btn cp-btn-outline" onclick="kirimStrukWA()">
            <i class="fa fa-whatsapp"></i> WA
        </button>
        <?php endif; ?>
    </div>

</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    const ITEM_IDS     = <?= json_encode(array_column($items ?? [], 'ID')) ?>;
    const MEMBER_ID    = <?= (int) ($member->ID ?? 0) ?>;
    const MEMBER_EMAIL = <?= json_encode((string) $memberEmail) ?>;
    const MEMBER_PHONE = <?= json_encode((string) $memberPhone) ?>;
    const MEMBER_NAME  = <?= json_encode((string) $memberName) ?>;
    const MEMBER_NO    = <?= json_encode((string) $memberNo) ?>;
    const TRANS_NO     = <?= json_encode((string) $transNo) ?>;
    const PERPUS_NAME  = <?= json_encode((string) $perpusName) ?>;
    const RETURN_STR   = <?= json_encode(date('d/m/Y H:i', $returnTime)) ?>;
    const TOTAL_DENDA  = <?= (float) ($total_denda ?? 0) ?>;
    const BOOKS_LIST   = <?= json_encode(array_map(function($b) {
        return $b->Title . ' (' . $b->NomorBarcode . ')';
    }, $items ?? [])) ?>;

    function setPaperSize(size) {
        const paper = document.getElementById('thermal-receipt');
        const styleEl = document.getElementById('print-page-style');
        paper.classList.remove('paper-58', 'paper-a4');
        if (size === '58') {
            paper.classList.add('paper-58');
            styleEl.innerHTML = '@media print { @page { size: 58mm auto; margin: 0; } }';
        } else if (size === 'a4') {
            paper.classList.add('paper-a4');
            styleEl.innerHTML = '@media print { @page { size: A4 portrait; margin: 15mm 10mm 10mm 10mm; } }';
        } else {
            styleEl.innerHTML = '@media print { @page { size: 80mm auto; margin: 0; } }';
        }
    }

    async function captureReceiptJpg() {
        const el = document.getElementById('thermal-receipt');
        const canvas = await html2canvas(el, {
            scale: 2,
            useCORS: true,
            backgroundColor: '#ffffff'
        });
        return {
            canvas: canvas,
            dataUrl: canvas.toDataURL('image/jpeg', 0.92)
        };
    }

    async function simpanStrukJpg() {
        const btn = document.getElementById('btn-save-jpg');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan JPG...';
        }
        try {
            const snap = await captureReceiptJpg();
            const a = document.createElement('a');
            a.href = snap.dataUrl;
            a.download = 'struk-kembali-' + TRANS_NO + '.jpg';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        } catch (err) {
            Swal.fire('Error', 'Gagal menyimpan gambar struk: ' + err.message, 'error');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-download"></i> Simpan Struk (JPG)';
            }
        }
    }

    function normalizePhone(phone) {
        let p = String(phone || '').replace(/[^0-9]/g, '');
        if (p.startsWith('0')) {
            p = '62' + p.slice(1);
        } else if (p.startsWith('8')) {
            p = '62' + p;
        }
        return p;
    }

    async function kirimStrukEmail() {
        if (!MEMBER_EMAIL || MEMBER_EMAIL.endsWith('@noemail.local')) {
            Swal.fire('Gagal', 'Email anggota tidak tersedia.', 'warning');
            return;
        }
        const confirm = await Swal.fire({
            title: 'Kirim Struk (.JPG) ke Email?',
            html: 'Gambar struk pengembalian akan dikirim ke <strong>' + MEMBER_EMAIL + '</strong>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Kirim Email',
            cancelButtonText: 'Batal'
        });
        if (!confirm.isConfirmed) return;

        const btn = document.getElementById('btn-send-email');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Merender & Mengirim...';

        try {
            const snap = await captureReceiptJpg();
            const body = new URLSearchParams();
            body.append('item_ids', JSON.stringify(ITEM_IDS));
            body.append('member_id', String(MEMBER_ID));
            body.append('image_base64', snap.dataUrl);
            body.append('mode', 'email');

            const r = await fetch('<?= base_url('sirkulasi-pengembalian/send-struk') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                },
                body: body.toString()
            });
            const data = await r.json();
            Swal.fire(data.success ? 'Berhasil' : 'Gagal', data.message, data.success ? 'success' : 'error');
        } catch (err) {
            Swal.fire('Error', 'Gagal mengirim struk: ' + err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-envelope"></i> Kirim ke Email (JPG)';
        }
    }

    async function kirimStrukWA() {
        let phone = normalizePhone(MEMBER_PHONE);
        if (!phone) {
            const input = await Swal.fire({
                title: 'Nomor WhatsApp Anggota',
                input: 'text',
                inputLabel: 'Masukkan nomor WA (contoh: 08123456789)',
                inputPlaceholder: '08xxxxxxxxxx',
                showCancelButton: true,
                confirmButtonText: 'Lanjutkan',
                cancelButtonText: 'Batal'
            });
            if (!input.isConfirmed || !input.value) return;
            phone = normalizePhone(input.value);
        }
        if (!phone) {
            Swal.fire('Gagal', 'Nomor WhatsApp tidak valid.', 'warning');
            return;
        }

        const btn = document.getElementById('btn-send-wa');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyiapkan JPG...';
        }

        try {
            const snap = await captureReceiptJpg();

            const a = document.createElement('a');
            a.href = snap.dataUrl;
            a.download = 'struk-kembali-' + TRANS_NO + '.jpg';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);

            let imgUrl = '';
            try {
                const body = new URLSearchParams();
                body.append('item_ids', JSON.stringify(ITEM_IDS));
                body.append('member_id', String(MEMBER_ID));
                body.append('image_base64', snap.dataUrl);
                body.append('mode', 'wa_save');
                const r = await fetch('<?= base_url('sirkulasi-pengembalian/send-struk') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: body.toString()
                });
                const res = await r.json();
                if (res && res.image_url) imgUrl = res.image_url;
            } catch (e) {}

            let bookLines = BOOKS_LIST.map((b, i) => `${i + 1}. ${b}`).join('\n');
            let msg = `*${PERPUS_NAME.toUpperCase()}*\n`
                + `_Bukti Pengembalian Buku_\n`
                + `--------------------------------\n`
                + `No. Transaksi: #${TRANS_NO}\n`
                + `Nama: ${MEMBER_NAME} (${MEMBER_NO})\n`
                + `Waktu Kembali: ${RETURN_STR}\n`
                + (TOTAL_DENDA > 0 ? `Total Denda: Rp ${TOTAL_DENDA.toLocaleString('id-ID')}\n` : `Status: Tepat Waktu\n`)
                + `\n*Buku Dikembalikan:*\n${bookLines}\n`
                + `--------------------------------\n`
                + (imgUrl ? `Gambar Struk (JPG):\n${imgUrl}\n\n` : '')
                + `Terima kasih atas kunjungan Anda!`;

            const waUrl = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(msg);
            window.open(waUrl, '_blank');
        } catch (err) {
            Swal.fire('Error', 'Gagal menyiapkan struk WA: ' + err.message, 'error');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-whatsapp"></i> Kirim ke WA (JPG)';
            }
        }
    }

    document.addEventListener('keydown', function(e) {
        const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || document.querySelector('.swal2-container')) {
            return;
        }
        if (e.key === 'Enter') {
            e.preventDefault();
            window.print();
        } else if (e.code === 'Space' && document.getElementById('btn-new-trans')) {
            e.preventDefault();
            window.location.href = '<?= base_url('sirkulasi-pengembalian/create') ?>';
        }
    });

    window.addEventListener('beforeprint', function() {
        document.title = 'Struk Pengembalian - #' + TRANS_NO;
    });
</script>
<?= $this->endSection('script'); ?>
