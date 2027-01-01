<?php
$request = service('request');
$petugasList = $petugasList ?? [];
$sourceList  = $sourceList ?? [];
$namaPerpustakaan   = $namaPerpustakaan ?? 'Perpustakaan';
$lokasiPerpustakaan = $lokasiPerpustakaan ?? '';
$logoBase64         = $logoBase64 ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('page'); ?>
<style>
:root,
body,
body[data-theme="finexy"] {
    --ls-primary: var(--fx-primary, #0f4c5c);
    --ls-primary-hover: var(--fx-primary-hover, #0f4c5c);
    --ls-primary-soft: var(--fx-primary-soft, #eef6f6);
    --ls-primary-border: color-mix(in srgb, var(--ls-primary) 28%, #ffffff);
    --ls-primary-ring: color-mix(in srgb, var(--ls-primary) 16%, transparent);
    --ls-primary-shadow: color-mix(in srgb, var(--ls-primary) 28%, transparent);
    --ls-border: var(--fx-border, #e5e7eb);
    --ls-border-soft: var(--fx-border-soft, #f0f1f3);
    --ls-surface-muted: var(--fx-surface-muted, #f8fafc);
    --ls-text: var(--fx-text, #1f2937);
    --ls-muted: var(--fx-muted, #6b7280);
}

/* ===== PAGE HEADER FALLBACK (FOR NTB & NON-FINEXY LAYOUTS) ===== */
.app-main__inner > .app-page-title {
    margin: 0 0 18px !important;
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}
.app-main__inner > .app-page-title .page-title-wrapper {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin: 0 !important;
}
.app-main__inner > .app-page-title .page-title-heading {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    font-size: 1.35rem !important;
    font-weight: 700 !important;
    color: var(--ls-text) !important;
}
.app-main__inner > .app-page-title .page-title-icon {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 44px !important;
    height: 44px !important;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 12px !important;
    background: var(--ls-primary-soft) !important;
    color: var(--ls-primary-hover) !important;
    border: 1px solid var(--ls-primary-border) !important;
    box-shadow: none !important;
}
.app-main__inner > .app-page-title .page-title-icon i {
    color: var(--ls-primary-hover) !important;
    background: none !important;
    -webkit-text-fill-color: currentColor !important;
}
.app-main__inner > .app-page-title .page-title-subheading {
    margin: 3px 0 0 !important;
    font-size: 0.82rem !important;
    font-weight: 400 !important;
    color: var(--ls-muted) !important;
    opacity: 1 !important;
}

/* ===== TOP PRESET TABS (PROJECT THEME) ===== */
.ls-top-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--ls-border);
    padding-bottom: 12px;
}
.ls-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    color: #4b5563;
    background: #ffffff;
    border: 1px solid var(--ls-border);
    cursor: pointer;
    transition: all 0.18s ease;
}
.ls-tab-btn:hover {
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
    border-color: var(--ls-primary-border);
}
.ls-tab-btn.active {
    background: var(--ls-primary);
    color: #ffffff;
    border-color: var(--ls-primary);
    box-shadow: 0 4px 12px var(--ls-primary-shadow);
}
.ls-tab-btn.active i {
    color: #ffffff !important;
}

/* ===== FILTER & PREVIEW CARDS ===== */
.ls-card {
    background: #ffffff;
    border: 1px solid var(--ls-border);
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 6px 18px -6px rgba(16, 24, 40, 0.07);
    margin-bottom: 18px;
    overflow: hidden;
}
.ls-card-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid var(--ls-border-soft);
    background: #ffffff;
}
.ls-preview-head-left {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    min-width: 0;
    flex: 1 1 auto;
}
.ls-card-title {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin: 0 !important;
    font-size: 15px;
    font-weight: 700;
    color: var(--ls-text);
    white-space: nowrap;
}
.ls-card-title i {
    color: var(--ls-primary);
}
.ls-card-body {
    padding: 18px 20px;
}
@media (max-width: 768px) {
    .ls-card-header {
        flex-wrap: wrap !important;
    }
}

/* ===== COMPACT 4-COLUMN FILTER GRID ===== */
.ls-filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px 16px;
    align-items: start;
}
.ls-span-2 {
    grid-column: span 2;
}
@media (max-width: 1100px) {
    .ls-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .ls-span-2 {
        grid-column: span 2;
    }
}
@media (max-width: 640px) {
    .ls-filter-grid {
        grid-template-columns: 1fr;
    }
    .ls-span-2 {
        grid-column: span 1;
    }
}
body[data-theme="finexy"] .ls-field label,
.ls-field label {
    display: block;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    color: var(--ls-muted) !important;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 6px !important;
}
.ls-field label i {
    color: var(--ls-primary) !important;
}
body[data-theme="finexy"] .ls-field .form-control,
.ls-field .form-control {
    min-height: 38px !important;
    height: 38px !important;
    padding: 6px 11px !important;
    font-size: 13px !important;
    border: 1px solid var(--ls-border) !important;
    border-radius: 9px !important;
    background-color: #ffffff !important;
    color: var(--ls-text) !important;
}
body[data-theme="finexy"] .ls-field .form-control:focus,
.ls-field .form-control:focus {
    border-color: var(--ls-primary) !important;
    box-shadow: 0 0 0 3px var(--ls-primary-ring) !important;
    outline: none !important;
}

/* ===== UNIFIED DATE RANGE + PRESET PILLS ===== */
.ls-date-range {
    display: flex;
    align-items: center;
    gap: 6px;
}
.ls-date-range .ls-date-sep {
    font-size: 12px;
    font-weight: 600;
    color: var(--ls-muted);
    padding: 0 2px;
}
.ls-date-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 6px;
}
.ls-preset-pill {
    font-size: 11px;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 999px;
    background: var(--ls-surface-muted);
    color: #4b5563;
    border: 1px solid var(--ls-border);
    cursor: pointer;
    transition: all 0.15s;
}
.ls-preset-pill:hover, .ls-preset-pill.active {
    background: var(--ls-primary);
    color: #ffffff;
    border-color: var(--ls-primary);
}

/* ===== ACTIVE FILTER CHIPS ===== */
.ls-chips-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    padding: 8px 20px;
    background: var(--ls-surface-muted);
    border-bottom: 1px solid var(--ls-border-soft);
}
.ls-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
    border: 1px solid var(--ls-primary-border);
}
.ls-chip button {
    border: none;
    background: transparent;
    color: var(--ls-primary-hover);
    font-weight: bold;
    cursor: pointer;
    padding: 0;
    line-height: 1;
}

/* ===== DYNAMIC COLUMN PICKER DRAWER ===== */
.ls-col-drawer {
    margin-top: 14px;
    padding: 14px 16px;
    background: var(--ls-surface-muted);
    border: 1px solid var(--ls-border-soft);
    border-radius: 10px;
}
.ls-col-drawer-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--ls-border);
}
.ls-col-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
    gap: 6px 12px;
}
body[data-theme="finexy"] label.ls-col-item,
.ls-col-item {
    display: flex !important;
    align-items: center !important;
    gap: 7px;
    font-size: 13px !important;
    font-weight: 500 !important;
    color: #374151 !important;
    margin: 0 !important;
    cursor: pointer;
}
.ls-col-item input[type="checkbox"] {
    width: 15px;
    height: 15px;
    margin: 0;
    accent-color: var(--ls-primary);
    cursor: pointer;
}

/* ===== FILTER FOOTER BAR ===== */
.ls-filter-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid var(--ls-border-soft);
}
.ls-btn-col-toggle {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px;
    padding: 6px 14px !important;
    border-radius: 9px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--ls-primary-hover) !important;
    background: var(--ls-primary-soft) !important;
    border: 1px solid var(--ls-primary-border) !important;
    cursor: pointer;
    transition: all 0.15s;
}
.ls-btn-col-toggle:hover {
    background: var(--ls-primary) !important;
    color: #ffffff !important;
    border-color: var(--ls-primary) !important;
}
.ls-btn-col-toggle .badge-col-count {
    background: var(--ls-primary);
    color: #ffffff;
    border-radius: 999px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 700;
}
.ls-btn-col-toggle:hover .badge-col-count {
    background: #ffffff;
    color: var(--ls-primary-hover);
}

/* ===== KOP CHECKBOX PILL & RIGHT ACTION BAR ===== */
.ls-export-btns {
    margin-left: auto !important;
    display: inline-flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
}
body[data-theme="finexy"] label.ls-kop-toggle,
label.ls-kop-toggle {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    height: 35px !important;
    padding: 0 12px !important;
    margin: 0 !important;
    border-radius: 9px !important;
    background: #ffffff !important;
    border: 1px solid var(--ls-border) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #374151 !important;
    cursor: pointer !important;
    user-select: none !important;
    transition: all 0.15s ease !important;
    white-space: nowrap !important;
}
body[data-theme="finexy"] label.ls-kop-toggle:hover,
label.ls-kop-toggle:hover {
    border-color: var(--ls-primary) !important;
    background: var(--ls-primary-soft) !important;
}
body[data-theme="finexy"] label.ls-kop-toggle.active,
label.ls-kop-toggle.active {
    background: var(--ls-primary-soft) !important;
    border-color: var(--ls-primary) !important;
    color: var(--ls-primary-hover) !important;
}
.ls-kop-toggle input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
    pointer-events: none;
}
.ls-kop-box {
    width: 17px;
    height: 17px;
    border-radius: 5px;
    border: 1.5px solid #cbd5e1;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 10px;
    transition: all 0.15s ease;
    flex-shrink: 0;
}
.ls-kop-toggle.active .ls-kop-box {
    background: var(--ls-primary);
    border-color: var(--ls-primary);
    color: #ffffff;
}

/* ===== LIVE KOP SURAT PREVIEW ===== */
.ls-kop-preview {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 14px 20px;
    background: var(--ls-surface-muted);
    border-bottom: 2px solid var(--ls-border);
    text-align: center;
}
.ls-kop-preview.is-hidden {
    display: none !important;
}
.ls-kop-preview img {
    max-height: 52px;
    max-width: 100px;
    object-fit: contain;
}
.ls-kop-preview-text h6 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: var(--ls-text);
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.ls-kop-preview-text p {
    margin: 2px 0 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--ls-muted);
}

/* ===== PREVIEW TABLE & META BADGE ===== */
.ls-preview-meta {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: var(--ls-muted);
    font-weight: 500;
    background: var(--ls-surface-muted);
    border: 1px solid var(--ls-border-soft);
    padding: 3px 10px;
    border-radius: 999px;
}
.preview-table-wrap {
    max-height: 540px;
    overflow: auto;
}
.report-table {
    margin-bottom: 0;
    width: 100%;
    border-collapse: collapse;
}
body[data-theme="finexy"] .report-table thead th,
.report-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background-color: #f9fafb !important;
    color: var(--ls-muted) !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
    white-space: nowrap;
    border-top: 0 !important;
    border-bottom: 1px solid var(--ls-border) !important;
    padding: 11px 14px !important;
}
body[data-theme="finexy"] .report-table tbody td,
.report-table tbody td {
    font-size: 13px !important;
    color: #374151 !important;
    vertical-align: middle !important;
    padding: 10px 14px !important;
    border-bottom: 1px solid var(--ls-border-soft) !important;
}
body[data-theme="finexy"] .report-table tbody tr:hover td,
.report-table tbody tr:hover td {
    background-color: var(--ls-primary-soft) !important;
}
body[data-theme="finexy"] .report-table tfoot td,
.report-table tfoot td {
    background: var(--ls-primary-soft) !important;
    color: var(--ls-primary-hover) !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    padding: 10px 14px !important;
    border-top: 1px solid var(--ls-primary-border) !important;
}
.badge-dipinjam { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge-dikembalikan { background-color: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge-diperpanjang { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge-terlambat { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge-ddc { background-color: var(--ls-primary-soft); color: var(--ls-primary-hover); border: 1px solid var(--ls-primary-border); padding: 2px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700; font-family: monospace; }
.ls-drilldown-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 4px 10px !important;
    border-radius: 7px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    background: var(--ls-primary-soft) !important;
    color: var(--ls-primary-hover) !important;
    border: 1px solid var(--ls-primary-border) !important;
    cursor: pointer !important;
    white-space: nowrap !important;
    transition: all 0.15s ease !important;
}
.ls-drilldown-btn:hover {
    background: var(--ls-primary) !important;
    color: #ffffff !important;
    border-color: var(--ls-primary) !important;
}

/* ===== PREVIEW PAGINATION BAR ===== */
.ls-pagination-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 12px 18px;
    background: #ffffff;
    border-top: 1px solid var(--ls-border-soft);
    font-size: 13px;
    color: var(--ls-muted);
}
.ls-pg-left {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}
.ls-pg-info {
    font-size: 12.5px;
    color: var(--ls-muted);
}
.ls-pg-info strong {
    color: var(--ls-text);
}
.ls-pg-size {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
}
.ls-pg-size select {
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid var(--ls-border);
    font-size: 12px;
    background: #fff;
    color: var(--ls-text);
    outline: none;
    cursor: pointer;
}
.ls-pg-size select:focus {
    border-color: var(--ls-primary);
}
.ls-pg-nav {
    display: flex;
    align-items: center;
    gap: 4px;
}
.ls-pg-btn {
    min-width: 32px;
    height: 32px;
    padding: 0 8px;
    border-radius: 6px;
    border: 1px solid var(--ls-border);
    background: #ffffff;
    color: var(--ls-text);
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
}
.ls-pg-btn:hover:not(:disabled):not(.active) {
    background: var(--ls-surface-muted, #f3f4f6);
    border-color: #d1d5db;
    color: var(--ls-primary);
}
.ls-pg-btn.active {
    background: var(--ls-primary, #3b82f6) !important;
    border-color: var(--ls-primary, #3b82f6) !important;
    color: #ffffff !important;
    cursor: default;
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.25);
}
.ls-pg-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
    background: #f9fafb;
    border-color: #e5e7eb;
}
.ls-pg-ellipsis {
    padding: 0 4px;
    color: #9ca3af;
    font-size: 12px;
}
</style>

<div class="app-main__inner">
    <!-- PAGE HEADER -->
    <div class="app-page-title mb-3">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-note2 icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Laporan Sirkulasi
                    <div class="page-title-subheading">Cetak dan ekspor data sirkulasi serta analisis koleksi terpopuler secara terpadu</div>
                </div>
            </div>
        </div>
    </div>

    <?php if (session('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle mr-1"></i> <?= session('error') ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif ?>

    <!-- 1. TOP PRESET TABS (LEVEL TERTINGGI) -->
    <div class="ls-top-tabs" id="topReportTabs">
        <button type="button" class="ls-tab-btn active" data-preset="detail">
            <i class="fas fa-list-ul"></i> Detail
        </button>
        <button type="button" class="ls-tab-btn" data-preset="ringkasan">
            <i class="fas fa-chart-pie"></i> Ringkasan
        </button>
        <button type="button" class="ls-tab-btn" data-preset="buku_populer">
            <i class="fas fa-book"></i> Buku Sering Dipinjam
        </button>
    </div>

    <!-- 2. COMPACT COLLAPSIBLE FILTER PANEL -->
    <div class="ls-card">
        <div class="ls-card-header">
            <h5 class="ls-card-title">
                <i class="fas fa-filter"></i>
                <span>Filter Laporan</span>
                <small class="text-muted font-weight-normal ml-1 d-none d-sm-inline" id="activeModeSubtext">— Mode Detail Transaksi</small>
            </h5>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnToggleFilter">
                <i class="fas fa-chevron-up mr-1" id="iconToggleFilter"></i> <span id="textToggleFilter">Ciutkan Filter</span>
            </button>
        </div>

        <!-- CHIP FILTER AKTIF (Tetap terlihat walau panel diciutkan) -->
        <div class="ls-chips-bar" id="activeFilterChips" style="display:none;"></div>

        <div class="ls-card-body" id="filterCardBody">
            <form id="filterForm" onsubmit="return false;">
                <?= csrf_field() ?>
                <input type="hidden" id="shared_report_type" value="detail">

                <div class="ls-filter-grid">
                    <!-- Kelompokkan Berdasarkan (Kondisional saat Ringkasan) -->
                    <div class="ls-field" id="group_by_section" style="display:none;">
                        <label for="shared_group_by"><i class="fas fa-layer-group mr-1"></i> Kelompokkan Berdasarkan</label>
                        <select id="shared_group_by" class="form-control">
                            <option value="jenis_anggota">Jenis Keanggotaan</option>
                            <option value="jenis_kelamin">Jenis Kelamin</option>
                            <option value="kelas_ddc">Kelas DDC (000 - 900)</option>
                            <option value="tanggal">Tanggal / Periode Pinjam</option>
                            <option value="judul_buku">Judul Buku (Koleksi Terpopuler)</option>
                            <option value="ruang">Ruang / Lokasi Perpustakaan</option>
                        </select>
                    </div>

                    <!-- Rentang Tanggal Peminjaman Terpadu + Presets -->
                    <div class="ls-field ls-span-2" id="date_field_wrap">
                        <label><i class="fas fa-calendar-alt mr-1"></i> Rentang Tanggal Peminjaman</label>
                        <div class="ls-date-range">
                            <input type="date" id="shared_date_from" class="form-control" title="Dari Tanggal">
                            <span class="ls-date-sep">s.d.</span>
                            <input type="date" id="shared_date_to" class="form-control" title="Sampai Tanggal">
                        </div>
                        <div class="ls-date-presets">
                            <span class="ls-preset-pill" data-range="today">Hari Ini</span>
                            <span class="ls-preset-pill" data-range="7days">7 Hari Terakhir</span>
                            <span class="ls-preset-pill" data-range="this_month">Bulan Ini</span>
                            <span class="ls-preset-pill" data-range="last_month">Bulan Lalu</span>
                            <span class="ls-preset-pill" data-range="this_year">Tahun Ini</span>
                        </div>
                    </div>

                    <!-- Status Peminjaman -->
                    <div class="ls-field">
                        <label for="shared_loan_status"><i class="fas fa-info-circle mr-1"></i> Status Peminjaman</label>
                        <select id="shared_loan_status" class="form-control">
                            <option value="">-- Semua Status --</option>
                            <option value="Loan">Dipinjam</option>
                            <option value="Return">Dikembalikan</option>
                            <option value="Extended">Diperpanjang</option>
                            <option value="overdue">Terlambat / Jatuh Tempo</option>
                        </select>
                    </div>

                    <!-- Kelas DDC (000 - 900) -->
                    <div class="ls-field">
                        <label for="shared_kelas_ddc"><i class="fas fa-list-ol mr-1"></i> Kelas DDC</label>
                        <select id="shared_kelas_ddc" class="form-control">
                            <option value="">-- Semua Kelas DDC --</option>
                            <option value="000">000 - Karya Umum</option>
                            <option value="100">100 - Filsafat &amp; Psikologi</option>
                            <option value="200">200 - Agama</option>
                            <option value="300">300 - Ilmu Sosial</option>
                            <option value="400">400 - Bahasa</option>
                            <option value="500">500 - Ilmu Murni / Sains</option>
                            <option value="600">600 - Teknologi / Ilmu Terapan</option>
                            <option value="700">700 - Seni &amp; Olahraga</option>
                            <option value="800">800 - Sastra</option>
                            <option value="900">900 - Sejarah &amp; Geografi</option>
                        </select>
                    </div>

                    <!-- Petugas Peminjaman -->
                    <div class="ls-field">
                        <label for="shared_petugas"><i class="fas fa-user-tie mr-1"></i> Petugas Sirkulasi</label>
                        <select id="shared_petugas" class="form-control">
                            <option value="">-- Semua Petugas --</option>
                            <?php foreach ($petugasList as $pt): ?>
                                <option value="<?= esc($pt['id']) ?>"><?= esc($pt['first_name'] ?? $pt['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Nama Anggota -->
                    <div class="ls-field">
                        <label for="shared_member_name"><i class="fas fa-user mr-1"></i> Nama Anggota</label>
                        <input type="text" id="shared_member_name" class="form-control" placeholder="Ketik nama anggota...">
                    </div>

                    <!-- Judul Buku -->
                    <div class="ls-field">
                        <label for="shared_book_title"><i class="fas fa-book mr-1"></i> Judul Buku</label>
                        <input type="text" id="shared_book_title" class="form-control" placeholder="Ketik judul buku...">
                    </div>

                    <!-- Sumber Koleksi -->
                    <div class="ls-field">
                        <label for="shared_source_id"><i class="fas fa-archive mr-1"></i> Sumber Koleksi</label>
                        <select id="shared_source_id" class="form-control">
                            <option value="">-- Semua Sumber --</option>
                            <?php foreach ($sourceList as $src): ?>
                                <option value="<?= esc($src['ID']) ?>"><?= esc($src['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jenis Kelamin Anggota -->
                    <div class="ls-field">
                        <label for="shared_gender_id"><i class="fas fa-venus-mars mr-1"></i> Jenis Kelamin</label>
                        <select id="shared_gender_id" class="form-control">
                            <option value="">-- Semua Jenis Kelamin --</option>
                            <?php if (!empty($genderList)): ?>
                                <?php foreach ($genderList as $g): ?>
                                    <option value="<?= esc($g['id']) ?>"><?= esc($g['Name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <!-- 3. DYNAMIC COLUMN PICKER (COLLAPSIBLE) -->
                <div class="ls-col-drawer" id="columnDrawer" style="display:none;">
                    <div class="ls-col-drawer-head">
                        <strong style="font-size:13px; color: var(--ls-text);">
                            <i class="fas fa-columns mr-1" style="color: var(--ls-primary);"></i> Pilih Kolom yang Ditampilkan &amp; Diekspor
                        </strong>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <label class="ls-col-item font-weight-bold" style="color: var(--ls-primary-hover) !important;">
                                <input type="checkbox" id="select_all_columns"> Pilih Semua
                            </label>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" id="reset_columns" style="font-size:12px;">
                                <i class="fas fa-undo"></i> Reset Default
                            </button>
                        </div>
                    </div>

                    <!-- Kolom Mode Detail -->
                    <div class="ls-col-grid" id="detailColumnsGroup">
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="nama_anggota" data-default="1" checked> Nama Anggota</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="MemberNo" data-default="0"> Nomor Anggota</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="jenis_kelamin" data-default="0"> Jenis Kelamin</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="NomorBarcode" data-default="1" checked> Nomor Barcode</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="judul_buku" data-default="1" checked> Judul Buku</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="kelas_ddc" data-default="1" checked> Kelas DDC</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="tanggal_peminjaman" data-default="1" checked> Tgl Peminjaman</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="tanggal_jatuh_tempo" data-default="0"> Tgl Jatuh Tempo</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="tanggal_pengembalian" data-default="1" checked> Tgl Pengembalian</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="hari_terlambat" data-default="1" checked> Hari Terlambat</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="petugas_peminjaman" data-default="0"> Petugas Pinjam</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="petugas_pengembalian" data-default="1" checked> Petugas Kembali</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="status_peminjaman" data-default="0"> Status (Kode)</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="status_display" data-default="1" checked> Status (Detail)</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="status_perpanjangan" data-default="0"> Status Perpanjangan</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-detail" value="sumber_koleksi" data-default="0"> Sumber Koleksi</label>
                    </div>

                    <!-- Kolom Mode Ringkasan -->
                    <div class="ls-col-grid" id="summaryColumnsGroup" style="display:none;">
                        <label class="ls-col-item text-muted"><input type="checkbox" class="column-checkbox-summary" value="kelompok" data-default="1" checked disabled> Kelompok / Kategori</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_transaksi" data-default="1" checked> Total Transaksi</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_judul" data-default="1" checked> Total Judul Buku</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_buku" data-default="1" checked> Total Eksemplar Buku</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_kembali" data-default="1" checked> Total Buku Kembali</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_terlambat" data-default="1" checked> Transaksi Terlambat</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="total_hari_terlambat" data-default="1" checked> Total Hari Terlambat</label>
                    </div>
                </div>

                <!-- FILTER FOOTER ACTIONS -->
                <div class="ls-filter-footer">
                    <div>
                        <button type="button" class="ls-btn-col-toggle" id="btnToggleColumns">
                            <i class="fas fa-columns"></i>
                            <span>Pilih Kolom</span>
                            <span class="badge-col-count" id="badgeColCount">9/15</span>
                            <i class="fas fa-caret-down"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearFilters">
                            <i class="fas fa-undo mr-1"></i> Bersihkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. PREVIEW TABLE CARD + RIGHT-ALIGNED KOP & EXPORT BAR -->
    <div class="ls-card" id="previewSection">
        <div class="ls-card-header">
            <div class="ls-preview-head-left">
                <h5 class="ls-card-title">
                    <i class="fas fa-eye"></i>
                    <span id="previewTitleText">Preview Data Peminjaman (Detail)</span>
                </h5>
                <span class="ls-preview-meta" id="previewMetaText">
                    <i class="fas fa-sync-alt fa-spin"></i> Memuat...
                </span>
            </div>
            <div class="ls-export-btns">
                <label class="ls-kop-toggle active" for="show_kop" id="labelShowKop" title="Tampilkan atau sembunyikan Kop Surat pada Preview dan Export">
                    <input type="checkbox" id="show_kop" value="1" checked>
                    <span class="ls-kop-box"><i class="fas fa-check"></i></span>
                    <span>Kop</span>
                </label>
                <button type="button" class="btn btn-sm btn-success font-weight-bold px-3" id="btnExport">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </button>
                <button type="button" class="btn btn-sm btn-danger font-weight-bold px-3" id="btnExportPdf">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnRefreshPreview" title="Muat Ulang Preview">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        <div class="ls-card-body p-0">
            <!-- LIVE KOP SURAT PREVIEW -->
            <div class="ls-kop-preview" id="previewKopHeader">
                <?php if (!empty($logoBase64)) : ?>
                    <img src="<?= $logoBase64 ?>" alt="Logo Perpustakaan">
                <?php endif; ?>
                <div class="ls-kop-preview-text">
                    <h6><?= esc($namaPerpustakaan) ?></h6>
                    <p id="kopReportTitle">LAPORAN DATA PEMINJAMAN</p>
                </div>
            </div>

            <div class="preview-table-wrap" id="preview-table">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2 d-block" style="color: var(--ls-primary);"></i>
                    Memuat pratinjau data...
                </div>
            </div>
            <div id="previewPagination"></div>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function() {
    let previewDebounceTimer = null;
    let currentXhr = null;

    function triggerAutoPreview(debounceMs) {
        if (previewDebounceTimer) {
            clearTimeout(previewDebounceTimer);
        }
        if (debounceMs && debounceMs > 0) {
            previewDebounceTimer = setTimeout(function() {
                loadPreviewData();
            }, debounceMs);
        } else {
            loadPreviewData();
        }
    }

    // ===== TOGGLE KOP SURAT =====
    function syncKopToggleUI() {
        const isChecked = $('#show_kop').is(':checked');
        $('#labelShowKop').toggleClass('active', isChecked);
        $('#previewKopHeader').toggleClass('is-hidden', !isChecked);
    }

    $('#show_kop').on('change', syncKopToggleUI);
    syncKopToggleUI();

    // ===== HELPER FORMAT TANGGAL YYYY-MM-DD =====
    function fmtDate(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return yyyy + '-' + mm + '-' + dd;
    }

    // ===== QUICK DATE PRESETS =====
    $('.ls-preset-pill').on('click', function() {
        $('.ls-preset-pill').removeClass('active');
        $(this).addClass('active');
        const range = $(this).data('range');
        const now = new Date();
        let start = new Date(), end = new Date();

        if (range === 'today') {
            start = now; end = now;
        } else if (range === '7days') {
            start = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6);
            end = now;
        } else if (range === 'this_month') {
            start = new Date(now.getFullYear(), now.getMonth(), 1);
            end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
        } else if (range === 'last_month') {
            start = new Date(now.getFullYear(), now.getMonth() - 1, 1);
            end = new Date(now.getFullYear(), now.getMonth(), 0);
        } else if (range === 'this_year') {
            start = new Date(now.getFullYear(), 0, 1);
            end = new Date(now.getFullYear(), 11, 31);
        }

        $('#shared_date_from').val(fmtDate(start));
        $('#shared_date_to').val(fmtDate(end));
        renderActiveChips();
        triggerAutoPreview(0);
    });

    $('#shared_date_from, #shared_date_to').on('change', function() {
        $('.ls-preset-pill').removeClass('active');
        renderActiveChips();
        triggerAutoPreview(0);
    });

    // ===== COLLAPSIBLE FILTER PANEL =====
    $('#btnToggleFilter').on('click', function() {
        const body = $('#filterCardBody');
        const isVisible = body.is(':visible');
        body.slideToggle(180);
        if (isVisible) {
            $('#iconToggleFilter').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            $('#textToggleFilter').text('Tampilkan Filter');
        } else {
            $('#iconToggleFilter').removeClass('fa-chevron-down').addClass('fa-chevron-up');
            $('#textToggleFilter').text('Ciutkan Filter');
        }
    });

    // ===== TOGGLE PILIH KOLOM DRAWER =====
    $('#btnToggleColumns').on('click', function() {
        $('#columnDrawer').slideToggle(160);
    });

    // ===== GET ACTIVE CHECKBOXES SELECTOR BASED ON REPORT TYPE =====
    function getActiveCheckboxSelector() {
        return $('#shared_report_type').val() === 'ringkasan'
            ? '.column-checkbox-summary'
            : '.column-checkbox-detail';
    }

    function getSelectedColumns() {
        const sel = getActiveCheckboxSelector();
        return $(sel + ':checked').map(function() { return $(this).val(); }).get();
    }

    function updateColBadgeAndSelectAll() {
        const sel = getActiveCheckboxSelector();
        const total = $(sel).length;
        const checked = $(sel + ':checked').length;
        $('#badgeColCount').text(checked + '/' + total);
        $('#select_all_columns').prop('checked', checked === total);
        $('#select_all_columns').prop('indeterminate', checked > 0 && checked < total);
    }

    // ===== TOP PRESET TABS LOGIC =====
    function syncTopTabHighlight() {
        const rType = $('#shared_report_type').val();
        const gBy   = $('#shared_group_by').val();
        $('.ls-tab-btn').removeClass('active');
        if (rType === 'detail') {
            $('.ls-tab-btn[data-preset="detail"]').addClass('active');
            $('#activeModeSubtext').text('— Mode Detail Transaksi Peminjaman');
            $('#previewTitleText').text('Preview Data Peminjaman (Detail)');
            $('#kopReportTitle').text('LAPORAN DATA PEMINJAMAN');
        } else {
            if (gBy === 'judul_buku') {
                $('.ls-tab-btn[data-preset="buku_populer"]').addClass('active');
                $('#activeModeSubtext').text('— Mode Ringkasan: Buku Sering Dipinjam');
                $('#previewTitleText').text('Preview Buku Paling Sering Dipinjam');
                $('#kopReportTitle').text('LAPORAN RINGKASAN PEMINJAMAN (PER JUDUL BUKU)');
            } else {
                $('.ls-tab-btn[data-preset="ringkasan"]').addClass('active');
                const groupLabelText = $('#shared_group_by option:selected').text().toUpperCase();
                $('#activeModeSubtext').text('— Mode Ringkasan Sirkulasi');
                $('#previewTitleText').text('Preview Ringkasan Sirkulasi');
                $('#kopReportTitle').text('LAPORAN RINGKASAN PEMINJAMAN (' + groupLabelText + ')');
            }
        }
    }

    function applyReportTypeUI() {
        const isSummary = $('#shared_report_type').val() === 'ringkasan';
        if (isSummary) {
            $('#group_by_section').show();
            $('#detailColumnsGroup').hide();
            $('#summaryColumnsGroup').show();
        } else {
            $('#group_by_section').hide();
            $('#summaryColumnsGroup').hide();
            $('#detailColumnsGroup').show();
        }
        updateColBadgeAndSelectAll();
        syncTopTabHighlight();
        renderActiveChips();
    }

    $('.ls-tab-btn').on('click', function() {
        const preset = $(this).data('preset');
        if (preset === 'detail') {
            $('#shared_report_type').val('detail');
        } else if (preset === 'ringkasan') {
            $('#shared_report_type').val('ringkasan');
            if ($('#shared_group_by').val() === 'judul_buku') {
                $('#shared_group_by').val('jenis_anggota');
            }
        } else if (preset === 'buku_populer') {
            $('#shared_report_type').val('ringkasan');
            $('#shared_group_by').val('judul_buku');
        }
        applyReportTypeUI();
        triggerAutoPreview(0);
    });

    $('#shared_group_by').on('change', function() {
        applyReportTypeUI();
        triggerAutoPreview(0);
    });

    // ===== SELECT ALL & RESET COLUMNS =====
    $('#select_all_columns').on('change', function() {
        const sel = getActiveCheckboxSelector();
        $(sel + ':not(:disabled)').prop('checked', $(this).is(':checked'));
        updateColBadgeAndSelectAll();
        triggerAutoPreview(0);
    });

    $(document).on('change', '.column-checkbox-detail, .column-checkbox-summary', function() {
        updateColBadgeAndSelectAll();
        triggerAutoPreview(0);
    });

    $('#reset_columns').on('click', function() {
        const sel = getActiveCheckboxSelector();
        $(sel + ':not(:disabled)').each(function() {
            $(this).prop('checked', $(this).data('default') == 1);
        });
        updateColBadgeAndSelectAll();
        triggerAutoPreview(0);
    });

    // ===== ACTIVE FILTER CHIPS =====
    function renderActiveChips() {
        const chips = [];
        const from = $('#shared_date_from').val();
        const to   = $('#shared_date_to').val();
        if (from || to) {
            chips.push({ label: 'Tanggal: ' + (from || '...') + ' s.d. ' + (to || '...'), clear: function() { $('#shared_date_from, #shared_date_to').val(''); $('.ls-preset-pill').removeClass('active'); } });
        }
        const statusVal = $('#shared_loan_status').val();
        if (statusVal) {
            chips.push({ label: 'Status: ' + $('#shared_loan_status option:selected').text(), clear: function() { $('#shared_loan_status').val(''); } });
        }
        const ddcVal = $('#shared_kelas_ddc').val();
        if (ddcVal) {
            chips.push({ label: 'DDC: ' + $('#shared_kelas_ddc option:selected').text(), clear: function() { $('#shared_kelas_ddc').val(''); } });
        }
        const petugasVal = $('#shared_petugas').val();
        if (petugasVal) {
            chips.push({ label: 'Petugas: ' + $('#shared_petugas option:selected').text(), clear: function() { $('#shared_petugas').val(''); } });
        }
        const memberVal = $.trim($('#shared_member_name').val());
        if (memberVal) {
            chips.push({ label: 'Anggota: ' + memberVal, clear: function() { $('#shared_member_name').val(''); } });
        }
        const bookVal = $.trim($('#shared_book_title').val());
        if (bookVal) {
            chips.push({ label: 'Judul: ' + bookVal, clear: function() { $('#shared_book_title').val(''); } });
        }
        const sourceVal = $('#shared_source_id').val();
        if (sourceVal) {
            chips.push({ label: 'Sumber: ' + $('#shared_source_id option:selected').text(), clear: function() { $('#shared_source_id').val(''); } });
        }
        const genderVal = $('#shared_gender_id').val();
        if (genderVal) {
            chips.push({ label: 'Gender: ' + $('#shared_gender_id option:selected').text(), clear: function() { $('#shared_gender_id').val(''); } });
        }

        const bar = $('#activeFilterChips');
        bar.empty();
        if (chips.length === 0) {
            bar.hide();
            return;
        }
        bar.append('<span class="text-muted small font-weight-bold mr-1"><i class="fas fa-tag mr-1" style="color:var(--ls-primary);"></i>Filter Aktif:</span>');
        chips.forEach(function(c) {
            const chipEl = $('<span class="ls-chip"></span>').text(c.label + ' ');
            const closeBtn = $('<button type="button" title="Hapus filter">&times;</button>');
            closeBtn.on('click', function() {
                c.clear();
                renderActiveChips();
                triggerAutoPreview(0);
            });
            chipEl.append(closeBtn);
            bar.append(chipEl);
        });
        bar.show();
    }

    $('#shared_loan_status, #shared_kelas_ddc, #shared_petugas, #shared_source_id, #shared_gender_id').on('change', function() {
        renderActiveChips();
        triggerAutoPreview(0);
    });

    $('#shared_member_name, #shared_book_title').on('input', function() {
        renderActiveChips();
        triggerAutoPreview(350);
    });

    // ===== COLLECT FILTERS =====
    function getSharedFilters() {
        return {
            start_date:  $('#shared_date_from').val(),
            end_date:    $('#shared_date_to').val(),
            loan_status: $('#shared_loan_status').val(),
            kelas_ddc:   $('#shared_kelas_ddc').val(),
            petugas:     $('#shared_petugas').val(),
            member_name: $('#shared_member_name').val(),
            book_title:  $('#shared_book_title').val(),
            source_id:   $('#shared_source_id').val(),
            gender_id:   $('#shared_gender_id').val(),
            report_type: $('#shared_report_type').val(),
            group_by:    $('#shared_group_by').val()
        };
    }

    // ===== CLEAR FILTERS =====
    $('#btnClearFilters').on('click', function() {
        $('#shared_date_from, #shared_date_to, #shared_member_name, #shared_book_title').val('');
        $('#shared_loan_status, #shared_kelas_ddc, #shared_petugas, #shared_source_id, #shared_gender_id').prop('selectedIndex', 0);
        $('.ls-preset-pill').removeClass('active');
        renderActiveChips();
        triggerAutoPreview(0);
    });

    // ===== PREVIEW AJAX =====
    function loadPreviewData(keepPage) {
        const columns = getSelectedColumns();
        if (columns.length === 0) {
            $('#preview-table').html('<div class="text-center text-warning py-4"><i class="fas fa-exclamation-circle mr-1"></i> Pilih minimal satu kolom pada bagian <strong>Pilih Kolom</strong> untuk menampilkan pratinjau data.</div>');
            return;
        }

        if (!keepPage && typeof sirkulasiPaginator !== 'undefined') {
            sirkulasiPaginator.resetPage();
        }

        if (currentXhr && currentXhr.readyState !== 4) {
            currentXhr.abort();
        }

        const data = Object.assign({
            columns: columns,
            page: typeof sirkulasiPaginator !== 'undefined' ? sirkulasiPaginator.getPage() : 1,
            per_page: typeof sirkulasiPaginator !== 'undefined' ? sirkulasiPaginator.getPageSize() : 25
        }, getSharedFilters());
        $('#btnRefreshPreview').find('i').addClass('fa-spin');
        $('#preview-table').css('opacity', '0.55');

        currentXhr = $.ajax({
            url: '<?= base_url('laporan-sirkulasi/preview') ?>',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(r) {
                $('#preview-table').css('opacity', '1');
                if (r.status === 'success') {
                    displayPreview(r);
                } else {
                    $('#preview-table').html('<div class="text-center text-danger py-4"><i class="fas fa-exclamation-circle mr-1"></i> ' + (r.message || 'Gagal memuat data') + '</div>');
                }
            },
            error: function(xhr, status) {
                $('#preview-table').css('opacity', '1');
                if (status !== 'abort') {
                    $('#preview-table').html('<div class="text-center text-danger py-4"><i class="fas fa-exclamation-triangle mr-1"></i> Terjadi kesalahan saat memuat data.</div>');
                }
            },
            complete: function() {
                $('#btnRefreshPreview').find('i').removeClass('fa-spin');
            }
        });
    }

    $('#btnRefreshPreview').on('click', function() {
        triggerAutoPreview(0);
    });

    // ===== PREVIEW PAGINATOR HELPER (SERVER-SIDE + CLIENT-SIDE HYBRID) =====
    function createPreviewPaginator(targetSelector, onServerFetch) {
        let currentPage = 1;
        let pageSize = 25;
        let allData = [];
        let onPageRender = null;
        let isServerMode = false;
        let serverTotalRows = 0;
        let serverStartNo = 0;

        function getTotalPages() {
            const totalRows = isServerMode ? serverTotalRows : allData.length;
            if (!isServerMode && pageSize === 'all') return 1;
            const size = pageSize === 'all' ? 500 : pageSize;
            return Math.max(1, Math.ceil(totalRows / size));
        }

        function renderNav(totalRows) {
            if (!allData || allData.length === 0) {
                $(targetSelector).empty();
                return;
            }
            const totalPages = getTotalPages();
            if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIdx = isServerMode
                ? (serverStartNo + 1)
                : (pageSize === 'all' ? 1 : (currentPage - 1) * pageSize + 1);
            const endIdx = isServerMode
                ? (serverStartNo + allData.length)
                : (pageSize === 'all' ? totalRows : Math.min(currentPage * pageSize, totalRows));

            let pageBtns = '';
            if (totalPages > 1) {
                const delta = 2;
                const left = Math.max(1, currentPage - delta);
                const right = Math.min(totalPages, currentPage + delta);

                if (left > 1) {
                    pageBtns += `<button type="button" class="ls-pg-btn ls-pg-num" data-page="1">1</button>`;
                    if (left > 2) pageBtns += `<span class="ls-pg-ellipsis">&hellip;</span>`;
                }
                for (let p = left; p <= right; p++) {
                    pageBtns += `<button type="button" class="ls-pg-btn ls-pg-num${p === currentPage ? ' active' : ''}" data-page="${p}">${p}</button>`;
                }
                if (right < totalPages) {
                    if (right < totalPages - 1) pageBtns += `<span class="ls-pg-ellipsis">&hellip;</span>`;
                    pageBtns += `<button type="button" class="ls-pg-btn ls-pg-num" data-page="${totalPages}">${totalPages}</button>`;
                }
            } else {
                pageBtns = '<button type="button" class="ls-pg-btn active">1</button>';
            }

            const allOptionHtml = isServerMode
                ? ''
                : `<option value="all"${pageSize === 'all' ? ' selected' : ''}>Semua</option>`;

            const html = `
                <div class="ls-pagination-bar">
                    <div class="ls-pg-left">
                        <span class="ls-pg-info">Menampilkan <strong>${startIdx.toLocaleString('id-ID')}</strong> - <strong>${endIdx.toLocaleString('id-ID')}</strong> dari <strong>${totalRows.toLocaleString('id-ID')}</strong> data</span>
                        <div class="ls-pg-size">
                            <span>Tampilkan:</span>
                            <select class="ls-pg-size-select">
                                <option value="10"${pageSize == 10 ? ' selected' : ''}>10</option>
                                <option value="25"${pageSize == 25 ? ' selected' : ''}>25</option>
                                <option value="50"${pageSize == 50 ? ' selected' : ''}>50</option>
                                <option value="100"${pageSize == 100 ? ' selected' : ''}>100</option>
                                <option value="250"${pageSize == 250 ? ' selected' : ''}>250</option>
                                <option value="500"${pageSize == 500 ? ' selected' : ''}>500</option>
                                ${allOptionHtml}
                            </select>
                            <span>baris per halaman</span>
                        </div>
                    </div>
                    <div class="ls-pg-nav">
                        <button type="button" class="ls-pg-btn ls-btn-first" title="Halaman Pertama"${currentPage <= 1 ? ' disabled' : ''}>
                            <i class="fas fa-angle-double-left"></i>
                        </button>
                        <button type="button" class="ls-pg-btn ls-btn-prev" title="Halaman Sebelumnya"${currentPage <= 1 ? ' disabled' : ''}>
                            <i class="fas fa-angle-left"></i>
                        </button>
                        ${pageBtns}
                        <button type="button" class="ls-pg-btn ls-btn-next" title="Halaman Berikutnya"${currentPage >= totalPages ? ' disabled' : ''}>
                            <i class="fas fa-angle-right"></i>
                        </button>
                        <button type="button" class="ls-pg-btn ls-btn-last" title="Halaman Terakhir"${currentPage >= totalPages ? ' disabled' : ''}>
                            <i class="fas fa-angle-double-right"></i>
                        </button>
                    </div>
                </div>
            `;
            $(targetSelector).html(html);
        }

        function triggerPageChange() {
            if (isServerMode && typeof onServerFetch === 'function') {
                onServerFetch(currentPage, pageSize);
            } else {
                apply();
            }
        }

        $(targetSelector).off('change', '.ls-pg-size-select').on('change', '.ls-pg-size-select', function() {
            const val = $(this).val();
            pageSize = val === 'all' ? 'all' : parseInt(val, 10);
            currentPage = 1;
            triggerPageChange();
        });

        $(targetSelector).off('click', '.ls-pg-num').on('click', '.ls-pg-num', function() {
            const p = parseInt($(this).data('page'), 10);
            if (p && p !== currentPage) {
                currentPage = p;
                triggerPageChange();
            }
        });

        $(targetSelector).off('click', '.ls-btn-first').on('click', '.ls-btn-first', function() {
            if (currentPage > 1) {
                currentPage = 1;
                triggerPageChange();
            }
        });

        $(targetSelector).off('click', '.ls-btn-prev').on('click', '.ls-btn-prev', function() {
            if (currentPage > 1) {
                currentPage--;
                triggerPageChange();
            }
        });

        $(targetSelector).off('click', '.ls-btn-next').on('click', '.ls-btn-next', function() {
            const totalPages = getTotalPages();
            if (currentPage < totalPages) {
                currentPage++;
                triggerPageChange();
            }
        });

        $(targetSelector).off('click', '.ls-btn-last').on('click', '.ls-btn-last', function() {
            const totalPages = getTotalPages();
            if (currentPage < totalPages) {
                currentPage = totalPages;
                triggerPageChange();
            }
        });

        function apply() {
            if (isServerMode) {
                renderNav(serverTotalRows);
                if (typeof onPageRender === 'function') {
                    onPageRender(allData, serverStartNo, serverTotalRows);
                }
                return;
            }
            renderNav(allData.length);
            const start = pageSize === 'all' ? 0 : (currentPage - 1) * pageSize;
            const sliced = pageSize === 'all' ? allData : allData.slice(start, start + pageSize);
            if (typeof onPageRender === 'function') {
                onPageRender(sliced, start, allData.length);
            }
        }

        return {
            setData: function(data, resetPage = true, serverMeta = null) {
                allData = data || [];
                if (serverMeta && serverMeta.server_pagination) {
                    isServerMode = true;
                    if (pageSize === 'all') pageSize = 25;
                    currentPage = parseInt(serverMeta.page, 10) || 1;
                    pageSize = parseInt(serverMeta.per_page, 10) || pageSize;
                    serverTotalRows = parseInt(serverMeta.total_all, 10) || allData.length;
                    serverStartNo = parseInt(serverMeta.start_no, 10) || ((currentPage - 1) * pageSize);
                } else {
                    isServerMode = false;
                    if (resetPage) currentPage = 1;
                }
                apply();
            },
            setRenderer: function(fn) {
                onPageRender = fn;
            },
            resetPage: function() {
                currentPage = 1;
            },
            getPage: function() {
                return currentPage;
            },
            getPageSize: function() {
                return pageSize === 'all' ? 500 : pageSize;
            },
            clear: function() {
                allData = [];
                serverTotalRows = 0;
                serverStartNo = 0;
                $(targetSelector).empty();
            }
        };
    }

    const sirkulasiPaginator = createPreviewPaginator('#previewPagination', function() {
        loadPreviewData(true);
    });

    // ===== RENDER PREVIEW TABLE =====
    function escapeHtml(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function displayPreview(r) {
        if (r.report_type === 'ringkasan') {
            const groupLabels = {
                anggota: 'Nama Anggota',
                judul_buku: 'Judul Buku',
                kelas_ddc: 'Kelas DDC',
                tanggal: 'Tanggal Peminjaman',
                jenis_anggota: 'Jenis Keanggotaan',
                jenis_kelamin: 'Jenis Kelamin',
                ruang: 'Ruang / Lokasi'
            };
            const names = {
                kelompok: groupLabels[r.group_by] || 'Kelompok',
                jumlah_transaksi: 'Total Transaksi',
                jumlah_judul: 'Total Judul Buku',
                jumlah_buku: 'Total Eksemplar',
                jumlah_kembali: 'Sudah Kembali',
                jumlah_terlambat: 'Transaksi Terlambat',
                total_hari_terlambat: 'Total Hari Terlambat'
            };
            const columns = r.columns || ['kelompok', 'jumlah_transaksi', 'jumlah_judul', 'jumlah_buku', 'jumlah_kembali', 'jumlah_terlambat', 'total_hari_terlambat'];
            const canDrillDown = (r.group_by === 'anggota' || r.group_by === 'judul_buku' || r.group_by === 'tanggal' || r.group_by === 'kelas_ddc' || r.group_by === 'jenis_kelamin');

            $('#previewMetaText').html(
                '<i class="fas fa-layer-group" style="color:var(--ls-primary);"></i> <span>Menampilkan <strong>' + r.total + ' kelompok</strong> (' + (groupLabels[r.group_by] || 'Ringkasan') + ')</span>'
            );

            let h = '<div class="table-responsive"><table class="table table-hover report-table"><thead><tr><th width="45">No</th>';
            columns.forEach(function(c) { h += '<th>' + escapeHtml(names[c] || c) + '</th>'; });
            if (canDrillDown) {
                h += '<th width="85" class="text-center">Aksi</th>';
            }
            h += '</tr></thead><tbody id="sirkulasiPreviewTbody"></tbody>';

            if (r.total_row && r.data && r.data.length) {
                h += '<tfoot><tr><td></td>';
                columns.forEach(function(c) {
                    if (c === 'kelompok') {
                        h += '<td>TOTAL (' + r.total + ' Kelompok)</td>';
                    } else if (c === 'total_hari_terlambat') {
                        h += '<td>' + Number(r.total_row[c] || 0).toLocaleString('id-ID') + ' hari</td>';
                    } else {
                        h += '<td>' + Number(r.total_row[c] || 0).toLocaleString('id-ID') + '</td>';
                    }
                });
                if (canDrillDown) h += '<td></td>';
                h += '</tr></tfoot>';
            }

            h += '</table></div>';
            $('#preview-table').html(h);

            if (!r.data || !r.data.length) {
                $('#sirkulasiPreviewTbody').html('<tr><td colspan="' + (columns.length + (canDrillDown ? 2 : 1)) + '" class="text-center text-muted py-4">Tidak ada data untuk filter yang dipilih.</td></tr>');
                sirkulasiPaginator.clear();
                return;
            }

            sirkulasiPaginator.setRenderer(function(pageRows, startIdx) {
                let bodyHtml = '';
                pageRows.forEach(function(row, idx) {
                    bodyHtml += '<tr><td>' + (startIdx + idx + 1) + '</td>';
                    columns.forEach(function(c) {
                        let val = row[c] !== undefined ? row[c] : '-';
                        if (c === 'kelompok') {
                            bodyHtml += '<td class="font-weight-bold">' + escapeHtml(val) + '</td>';
                        } else if (c === 'jumlah_terlambat' && Number(val) > 0) {
                            bodyHtml += '<td><span class="badge-terlambat">' + Number(val).toLocaleString('id-ID') + '</span></td>';
                        } else if (c === 'total_hari_terlambat' && Number(val) > 0) {
                            bodyHtml += '<td class="text-danger font-weight-bold">' + Number(val).toLocaleString('id-ID') + ' hari</td>';
                        } else if (typeof val === 'number') {
                            bodyHtml += '<td>' + Number(val).toLocaleString('id-ID') + '</td>';
                        } else {
                            bodyHtml += '<td>' + escapeHtml(val) + '</td>';
                        }
                    });
                    if (canDrillDown) {
                        bodyHtml += '<td class="text-center"><button type="button" class="ls-drilldown-btn btn-drilldown" data-groupby="' + escapeHtml(r.group_by) + '" data-val="' + escapeHtml(row.kelompok) + '" title="Lihat rincian transaksi"><i class="fas fa-search-plus"></i> Detail</button></td>';
                    }
                    bodyHtml += '</tr>';
                });
                $('#sirkulasiPreviewTbody').html(bodyHtml);
            });
            sirkulasiPaginator.setData(r.data, true);
            return;
        }

        // ===== DETAIL MODE =====
        const data = r.data || [], columns = r.columns || [], shown = r.total || 0;
        const totalAll = r.total_all !== undefined ? r.total_all : shown;
        const startNo = (r.start_no || 0) + 1;
        const endNo = (r.start_no || 0) + data.length;

        $('#previewMetaText').html(
            '<i class="fas fa-list-ol" style="color:var(--ls-primary);"></i> <span>Menampilkan <strong>' + (data.length > 0 ? (startNo.toLocaleString('id-ID') + ' - ' + endNo.toLocaleString('id-ID')) : '0') + '</strong> dari total <strong>' + Number(totalAll).toLocaleString('id-ID') + ' baris</strong></span>'
        );

        const names = {
            nama_anggota: 'Nama Anggota',
            MemberNo: 'No. Anggota',
            jenis_kelamin: 'Jenis Kelamin',
            NomorBarcode: 'Barcode',
            judul_buku: 'Judul Buku',
            kelas_ddc: 'Kelas DDC',
            tanggal_peminjaman: 'Tgl Pinjam',
            tanggal_jatuh_tempo: 'Jatuh Tempo',
            tanggal_pengembalian: 'Tgl Kembali',
            hari_terlambat: 'Hari Terlambat',
            petugas_peminjaman: 'Petugas Pinjam',
            petugas_pengembalian: 'Petugas Kembali',
            status_peminjaman: 'Status (Kode)',
            status_perpanjangan: 'Perpanjangan',
            status_display: 'Status',
            sumber_koleksi: 'Sumber Koleksi'
        };

        let h = '<div class="table-responsive"><table class="table table-hover report-table"><thead><tr><th width="45">No</th>';
        columns.forEach(function(c) { h += '<th>' + escapeHtml(names[c] || c) + '</th>'; });
        h += '</tr></thead><tbody id="sirkulasiPreviewTbody"></tbody>';
        h += '<tfoot><tr><td colspan="' + (columns.length + 1) + '">Total ' + Number(totalAll).toLocaleString('id-ID') + ' baris transaksi sirkulasi</td></tr></tfoot></table></div>';
        $('#preview-table').html(h);

        if (!data.length) {
            $('#sirkulasiPreviewTbody').html('<tr><td colspan="' + (columns.length + 1) + '" class="text-center text-muted py-4">Tidak ada data transaksi untuk filter yang dipilih.</td></tr>');
            sirkulasiPaginator.clear();
            return;
        }

        sirkulasiPaginator.setRenderer(function(pageRows, startIdx) {
            let bodyHtml = '';
            pageRows.forEach(function(row, idx) {
                bodyHtml += '<tr><td>' + (startIdx + idx + 1) + '</td>';
                columns.forEach(function(c) {
                    let v = (row[c] !== null && row[c] !== undefined && row[c] !== '') ? row[c] : '-';
                    if (c.indexOf('tanggal_') === 0 && v !== '-') {
                        const d = new Date(v);
                        if (!isNaN(d)) {
                            v = escapeHtml(d.toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }));
                        } else {
                            v = escapeHtml(v);
                        }
                    } else if (c === 'kelas_ddc') {
                        v = v !== '-' ? '<span class="badge-ddc">' + escapeHtml(v) + '</span>' : '<span class="text-muted">-</span>';
                    } else if (c === 'hari_terlambat') {
                        const days = parseInt(row[c] || 0, 10);
                        v = days > 0
                            ? '<span class="badge-terlambat">' + days + ' hari</span>'
                            : '<span class="text-muted">0 hari</span>';
                    } else if (c === 'status_peminjaman') {
                        if (v === 'Loan') v = '<span class="badge-dipinjam">Dipinjam</span>';
                        else if (v === 'Return') v = '<span class="badge-dikembalikan">Dikembalikan</span>';
                        else v = escapeHtml(v);
                    } else if (c === 'status_display') {
                        if (v === 'Dipinjam') v = '<span class="badge-dipinjam">Dipinjam</span>';
                        else if (v === 'Dikembalikan') v = '<span class="badge-dikembalikan">Dikembalikan</span>';
                        else if (v === 'Jatuh Tempo') v = '<span class="badge-terlambat">Jatuh Tempo</span>';
                        else v = escapeHtml(v);
                    } else if (c === 'status_perpanjangan' && v === 'Diperpanjang') {
                        v = '<span class="badge-diperpanjang">Diperpanjang</span>';
                    } else {
                        v = escapeHtml(v);
                    }
                    bodyHtml += '<td>' + v + '</td>';
                });
                bodyHtml += '</tr>';
            });
            $('#sirkulasiPreviewTbody').html(bodyHtml);
        });
        sirkulasiPaginator.setData(data, false, r);
    }

    // ===== DRILL-DOWN DARI RINGKASAN KE DETAIL =====
    $(document).on('click', '.btn-drilldown', function() {
        const gBy = $(this).data('groupby');
        const val = String($(this).data('val') || '');
        if (!val || val === '-' || val === 'Tanpa Nama' || val === 'Tanpa Judul' || val === 'Tanpa Kelas DDC' || val === 'Tanpa Keterangan') return;

        if (gBy === 'anggota') {
            $('#shared_member_name').val(val);
        } else if (gBy === 'judul_buku') {
            $('#shared_book_title').val(val);
        } else if (gBy === 'tanggal') {
            $('#shared_date_from').val(val);
            $('#shared_date_to').val(val);
        } else if (gBy === 'kelas_ddc') {
            const ddcCode = val.substring(0, 3);
            $('#shared_kelas_ddc').val(ddcCode);
        } else if (gBy === 'jenis_kelamin') {
            $('#shared_gender_id option').filter(function() {
                return $(this).text().trim().toLowerCase() === val.toLowerCase();
            }).prop('selected', true);
        }
        $('#shared_report_type').val('detail');
        applyReportTypeUI();
        triggerAutoPreview(0);
    });

    // ===== EXPORT EXCEL & PDF =====
    function submitExport(actionUrl, btnSelector, defaultHtml) {
        const columns = getSelectedColumns();
        if (columns.length === 0) {
            alert('Pilih minimal satu kolom untuk diekspor!');
            return;
        }
        const btn = $(btnSelector);
        btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengekspor...').prop('disabled', true);
        const f = $('<form>', { method: 'POST', action: actionUrl });
        f.append($('<input>', { type: 'hidden', name: '<?= csrf_token() ?>', value: '<?= csrf_hash() ?>' }));
        f.append($('<input>', { type: 'hidden', name: 'show_kop', value: $('#show_kop').is(':checked') ? '1' : '0' }));
        columns.forEach(function(c) {
            f.append($('<input>', { type: 'hidden', name: 'columns[]', value: c }));
        });
        const sf = getSharedFilters();
        Object.keys(sf).forEach(function(k) {
            f.append($('<input>', { type: 'hidden', name: k, value: sf[k] }));
        });
        $('body').append(f);
        f.submit();
        f.remove();
        setTimeout(function() {
            btn.html(defaultHtml).prop('disabled', false);
        }, 2000);
    }

    $('#btnExport').on('click', function() {
        submitExport('<?= base_url('laporan-sirkulasi/export') ?>', '#btnExport', '<i class="fas fa-file-excel mr-1"></i> Export Excel');
    });

    $('#btnExportPdf').on('click', function() {
        submitExport('<?= base_url('laporan-sirkulasi/export_pdf') ?>', '#btnExportPdf', '<i class="fas fa-file-pdf mr-1"></i> Export PDF');
    });

    // Init state & auto-load preview immediately
    applyReportTypeUI();
    triggerAutoPreview(0);
});
</script>
<?= $this->endSection('script'); ?>
