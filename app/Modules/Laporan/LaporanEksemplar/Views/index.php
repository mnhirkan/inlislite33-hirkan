<?php
$request = service('request');
$columns            = $columns ?? [];
$userOptions        = $userOptions ?? [];
$sourceList         = $sourceList ?? [];
$statusList         = $statusList ?? [];
$categoryList       = $categoryList ?? [];
$libraryList        = $libraryList ?? [];
$ruangList          = $ruangList ?? [];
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

/* ===== PAGE HEADER FALLBACK ===== */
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

/* ===== TOP PRESET TABS ===== */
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
.badge-ddc { background-color: var(--ls-primary-soft); color: var(--ls-primary-hover); border: 1px solid var(--ls-primary-border); padding: 2px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700; font-family: monospace; }
.badge-ya { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge-tidak { background-color: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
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
                    <i class="pe-7s-notebook icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Laporan Eksemplar
                    <div class="page-title-subheading">Cetak dan ekspor data eksemplar koleksi serta rekapitulasi pengadaan secara terpadu</div>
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

    <!-- 1. TOP PRESET TABS -->
    <div class="ls-top-tabs" id="topReportTabs">
        <button type="button" class="ls-tab-btn active" data-preset="detail">
            <i class="fas fa-list-ul"></i> Detail
        </button>
        <button type="button" class="ls-tab-btn" data-preset="ringkasan">
            <i class="fas fa-chart-pie"></i> Ringkasan
        </button>
    </div>

    <!-- 2. COMPACT COLLAPSIBLE FILTER PANEL -->
    <div class="ls-card">
        <div class="ls-card-header">
            <h5 class="ls-card-title">
                <i class="fas fa-filter"></i>
                <span>Filter Laporan</span>
                <small class="text-muted font-weight-normal ml-1 d-none d-sm-inline" id="activeModeSubtext">— Mode Detail Eksemplar</small>
            </h5>
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnToggleFilterBody">
                    <i class="fas fa-chevron-up mr-1" id="iconToggleFilter"></i>
                    <span id="textToggleFilter">Ciutkan Filter</span>
                </button>
            </div>
        </div>

        <!-- ACTIVE FILTER CHIPS -->
        <div class="ls-chips-bar" id="activeFilterChipsBar" style="display:none;">
            <span class="text-muted font-weight-bold mr-1" style="font-size:11.5px;"><i class="fas fa-tags mr-1"></i>Filter Aktif:</span>
            <div id="activeFilterChipsList" class="d-flex flex-wrap" style="gap:6px;"></div>
        </div>

        <div class="ls-card-body" id="filterCardBody">
            <form id="filterForm" method="post" action="<?= base_url('laporan-eksemplar/export') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="report_type" id="report_type" value="detail">
                <input type="hidden" name="show_kop" id="input_show_kop" value="1">
                <div id="exportColumnsHiddenContainer"></div>

                <div class="ls-filter-grid">
                    <!-- Conditional Group By (Only in Ringkasan Mode) -->
                    <div class="ls-field" id="groupByWrapper" style="display:none;">
                        <label for="group_by"><i class="fas fa-object-group mr-1"></i> Kelompokkan Berdasarkan</label>
                        <select class="form-control" id="group_by" name="group_by">
                            <option value="kelas_ddc">Per Kelas Besar DDC (000-900)</option>
                            <option value="status">Per Status Ketersediaan</option>
                            <option value="lokasi_ruang">Per Lokasi Ruang</option>
                            <option value="lokasi_perpustakaan">Per Lokasi Perpustakaan</option>
                            <option value="sumber">Per Jenis Sumber Perolehan</option>
                            <option value="kategori">Per Kategori Koleksi</option>
                            <option value="bentuk_fisik">Per Bentuk Fisik Media</option>
                            <option value="akses">Per Aturan Akses</option>
                            <option value="petugas">Per Petugas Input</option>
                            <option value="petugas_pengubah">Per Petugas Pengubah (Diubah Oleh)</option>
                            <option value="kinerja_user">Kinerja User (Dibuat & Diubah)</option>
                            <option value="tanggal">Per Tanggal Dibuat</option>
                        </select>
                    </div>

                    <!-- Unified Date Range + Quick Presets -->
                    <div class="ls-field ls-span-2">
                        <label><i class="fas fa-calendar-alt mr-1"></i> Rentang Tanggal (Dari s.d. Sampai)</label>
                        <div class="ls-date-range">
                            <select class="form-control ls-auto-filter" id="date_field" name="date_field" style="max-width:155px;" title="Dasar Tanggal">
                                <option value="create">Tgl Dibuat</option>
                                <option value="update">Tgl Diubah</option>
                            </select>
                            <input type="date" class="form-control ls-auto-filter" id="start_date" name="start_date" title="Dari Tanggal">
                            <span class="ls-date-sep">s.d.</span>
                            <input type="date" class="form-control ls-auto-filter" id="end_date" name="end_date" title="Sampai Tanggal">
                        </div>
                        <div class="ls-date-presets">
                            <span class="ls-preset-pill" data-range="today">Hari Ini</span>
                            <span class="ls-preset-pill" data-range="7days">7 Hari Terakhir</span>
                            <span class="ls-preset-pill" data-range="this_month">Bulan Ini</span>
                            <span class="ls-preset-pill" data-range="last_month">Bulan Lalu</span>
                            <span class="ls-preset-pill" data-range="this_year">Tahun Ini</span>
                        </div>
                    </div>

                    <!-- Tanggal Pengadaan -->
                    <div class="ls-field ls-span-2">
                        <label><i class="fas fa-calendar-plus mr-1"></i> Tanggal Pengadaan (Dari s.d. Sampai)</label>
                        <div class="ls-date-range">
                            <input type="date" class="form-control ls-auto-filter" id="tp_start_date" name="tp_start_date" title="Dari Tanggal Pengadaan">
                            <span class="ls-date-sep">s.d.</span>
                            <input type="date" class="form-control ls-auto-filter" id="tp_end_date" name="tp_end_date" title="Sampai Tanggal Pengadaan">
                        </div>
                    </div>

                    <!-- No. Barcode / No. Induk -->
                    <div class="ls-field">
                        <label for="barcode"><i class="fas fa-barcode mr-1"></i> No. Barcode / Induk</label>
                        <input type="text" class="form-control ls-auto-filter-text" id="barcode" name="barcode" placeholder="Ketik Barcode / No. Induk...">
                    </div>

                    <!-- Judul / ISBN / No. Panggil -->
                    <div class="ls-field">
                        <label for="title"><i class="fas fa-book mr-1"></i> Judul / ISBN / Panggil</label>
                        <input type="text" class="form-control ls-auto-filter-text" id="title" name="title" placeholder="Cari judul, ISBN, no. panggil...">
                    </div>

                    <!-- Pengarang / Subjek -->
                    <div class="ls-field">
                        <label for="author"><i class="fas fa-user-edit mr-1"></i> Pengarang / Subjek</label>
                        <input type="text" class="form-control ls-auto-filter-text" id="author" name="author" placeholder="Cari pengarang atau subjek...">
                    </div>

                    <!-- Penerbit -->
                    <div class="ls-field">
                        <label for="publisher"><i class="fas fa-building mr-1"></i> Penerbit</label>
                        <input type="text" class="form-control ls-auto-filter-text" id="publisher" name="publisher" placeholder="Nama penerbit...">
                    </div>

                    <!-- Filter Kelas DDC 000 - 900 -->
                    <div class="ls-field">
                        <label for="kelas_ddc"><i class="fas fa-bookmark mr-1"></i> Kelas DDC</label>
                        <select class="form-control ls-auto-filter" id="kelas_ddc" name="kelas_ddc">
                            <option value="">-- Semua Kelas DDC --</option>
                            <option value="0">000 - Karya Umum</option>
                            <option value="1">100 - Filsafat & Psikologi</option>
                            <option value="2">200 - Agama</option>
                            <option value="3">300 - Ilmu Sosial</option>
                            <option value="4">400 - Bahasa</option>
                            <option value="5">500 - Ilmu Murni / Sains</option>
                            <option value="6">600 - Teknologi / Ilmu Terapan</option>
                            <option value="7">700 - Seni & Olahraga</option>
                            <option value="8">800 - Sastra</option>
                            <option value="9">900 - Sejarah & Geografi</option>
                            <option value="none">Tanpa Kelas DDC</option>
                        </select>
                    </div>

                    <!-- Status Ketersediaan -->
                    <div class="ls-field">
                        <label for="status_id"><i class="fas fa-check-circle mr-1"></i> Status Ketersediaan</label>
                        <select class="form-control ls-auto-filter" id="status_id" name="status_id">
                            <option value="">-- Semua Status --</option>
                            <?php foreach ($statusList as $st) : ?>
                                <option value="<?= esc($st['ID']) ?>"><?= esc($st['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jenis Sumber Perolehan -->
                    <div class="ls-field">
                        <label for="source_id"><i class="fas fa-archive mr-1"></i> Sumber Perolehan</label>
                        <select class="form-control ls-auto-filter" id="source_id" name="source_id">
                            <option value="">-- Semua Sumber --</option>
                            <?php foreach ($sourceList as $src) : ?>
                                <option value="<?= esc($src['ID']) ?>"><?= esc($src['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Kategori Koleksi -->
                    <div class="ls-field">
                        <label for="category_id"><i class="fas fa-layer-group mr-1"></i> Kategori Koleksi</label>
                        <select class="form-control ls-auto-filter" id="category_id" name="category_id">
                            <option value="">-- Semua Kategori --</option>
                            <?php foreach ($categoryList as $cat) : ?>
                                <option value="<?= esc($cat['ID']) ?>"><?= esc($cat['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Lokasi Perpustakaan -->
                    <div class="ls-field">
                        <label for="location"><i class="fas fa-university mr-1"></i> Lokasi Perpustakaan</label>
                        <select class="form-control ls-auto-filter" id="location" name="location">
                            <option value="">-- Semua Lokasi --</option>
                            <?php foreach ($libraryList as $lib) : ?>
                                <option value="<?= esc($lib['ID']) ?>"><?= esc($lib['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Lokasi Ruang -->
                    <div class="ls-field">
                        <label for="location_ruang"><i class="fas fa-door-open mr-1"></i> Lokasi Ruang</label>
                        <select class="form-control ls-auto-filter" id="location_ruang" name="location_ruang">
                            <option value="">-- Semua Ruang --</option>
                            <?php foreach ($ruangList as $rg) : ?>
                                <option value="<?= esc($rg['ID']) ?>" data-lib="<?= esc($rg['LocationLibrary_id'] ?? '') ?>"><?= esc($rg['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Petugas Input -->
                    <div class="ls-field">
                        <label for="createby"><i class="fas fa-user-tie mr-1"></i> Petugas Input</label>
                        <select class="form-control ls-auto-filter" id="createby" name="createby">
                            <option value="">-- Semua Petugas --</option>
                            <?php foreach ($userOptions as $user) : ?>
                                <option value="<?= esc($user->id) ?>"><?= esc($user->username) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Diubah Oleh -->
                    <div class="ls-field">
                        <label for="updateby"><i class="fas fa-user-edit mr-1"></i> Diubah Oleh</label>
                        <select class="form-control ls-auto-filter" id="updateby" name="updateby">
                            <option value="">-- Semua Pengubah --</option>
                            <?php foreach ($userOptions as $user) : ?>
                                <option value="<?= esc($user->id) ?>"><?= esc($user->username) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Status OPAC -->
                    <div class="ls-field">
                        <label for="is_opac"><i class="fas fa-globe mr-1"></i> Status OPAC</label>
                        <select class="form-control ls-auto-filter" id="is_opac" name="is_opac">
                            <option value="">-- Semua Status --</option>
                            <option value="1">Tampil di OPAC (Ya)</option>
                            <option value="0">Tidak Tampil (Tidak)</option>
                        </select>
                    </div>
                </div>

                <!-- 3. DYNAMIC COLUMN PICKER DRAWER -->
                <div class="ls-col-drawer" id="columnPickerDrawer" style="display:none;">
                    <div class="ls-col-drawer-head">
                        <strong style="font-size:13px; color:#1f2937;">
                            <i class="fas fa-table mr-1" style="color:var(--ls-primary);"></i>
                            <span id="colDrawerTitleText">Pilih Kolom Tabel & Export (Mode Detail)</span>
                        </strong>
                        <div>
                            <button type="button" class="btn btn-xs btn-outline-primary mr-1" id="btnSelectAllCols" style="font-size:11.5px; padding:2px 9px;">
                                <i class="fas fa-check-square mr-1"></i>Pilih Semua
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" id="btnResetCols" style="font-size:11.5px; padding:2px 9px;">
                                <i class="fas fa-undo mr-1"></i>Reset Default
                            </button>
                        </div>
                    </div>

                    <?php
                    $defaultDetailCols = ['NomorBarcode', 'NoInduk', 'Title', 'Author', 'Publisher', 'PublishYear', 'CallNumber', 'DeweyNo', 'LokasiRuang', 'Ketersediaan', 'UpdateBy'];
                    ?>
                    <div class="ls-col-grid" id="detailColumnsGroup">
                        <?php foreach ($columns as $colKey => $colLabel) :
                            $isDef = in_array($colKey, $defaultDetailCols, true);
                        ?>
                            <label class="ls-col-item">
                                <input type="checkbox" class="column-checkbox-detail" value="<?= esc($colKey) ?>" data-default="<?= $isDef ? '1' : '0' ?>" <?= $isDef ? 'checked' : '' ?>>
                                <?= esc($colLabel) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="ls-col-grid" id="summaryColumnsGroup" style="display:none;">
                        <label class="ls-col-item text-muted"><input type="checkbox" class="column-checkbox-summary" value="kelompok" data-default="1" checked disabled> Kelompok / Kategori</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_eksemplar" data-default="1" checked> Total Eksemplar</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_judul" data-default="1" checked> Total Judul Unik</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_tersedia" data-default="1" checked> Status Tersedia</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="jumlah_opac" data-default="1" checked> Tampil OPAC</label>
                        <label class="ls-col-item"><input type="checkbox" class="column-checkbox-summary" value="total_harga" data-default="1" checked> Total Nilai Harga (Rp)</label>
                    </div>
                </div>

                <!-- FILTER FOOTER ACTIONS -->
                <div class="ls-filter-footer">
                    <div>
                        <button type="button" class="ls-btn-col-toggle" id="btnToggleColumns">
                            <i class="fas fa-columns"></i>
                            <span>Pilih Kolom</span>
                            <span class="badge-col-count" id="badgeColCount">10/32</span>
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
                    <span id="previewTitleText">Preview Data Eksemplar (Detail)</span>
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
                    <p id="kopPreviewSubtitle"><?= !empty($lokasiPerpustakaan) ? esc($lokasiPerpustakaan) . ' — ' : '' ?>Laporan Data Eksemplar</p>
                </div>
            </div>

            <div class="preview-table-wrap" id="previewTableContainer">
                <table class="table table-hover report-table" id="previewTable">
                    <thead id="previewTableHead"></thead>
                    <tbody id="previewTableBody"></tbody>
                    <tfoot id="previewTableFoot"></tfoot>
                </table>
            </div>
            <div id="previewPagination"></div>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function() {
    var detailColumnLabels = <?= json_encode($columns) ?>;

    var groupTitleLabels = {
        'kelas_ddc':           'Per Kelas Besar DDC (000-900)',
        'status':              'Per Status Ketersediaan',
        'lokasi_ruang':        'Per Lokasi Ruang',
        'lokasi_perpustakaan': 'Per Lokasi Perpustakaan',
        'sumber':              'Per Jenis Sumber Perolehan',
        'kategori':            'Per Kategori Koleksi',
        'bentuk_fisik':        'Per Bentuk Fisik Media',
        'akses':               'Per Aturan Akses',
        'petugas':             'Per Petugas Input',
        'petugas_pengubah':    'Per Petugas Pengubah (Diubah Oleh)',
        'kinerja_user':        'Kinerja User (Dibuat & Diubah)',
        'tanggal':             'Per Tanggal Dibuat'
    };

    var filterFieldLabels = {
        'start_date':     'Dari Tgl',
        'end_date':       'Sampai Tgl',
        'tp_start_date':  'Dari Tgl Pengadaan',
        'tp_end_date':    'Sampai Tgl Pengadaan',
        'barcode':        'Barcode/Induk',
        'title':          'Judul/ISBN',
        'author':         'Pengarang/Subjek',
        'publisher':      'Penerbit',
        'kelas_ddc':      'Kelas DDC',
        'status_id':      'Status',
        'source_id':      'Sumber',
        'category_id':    'Kategori',
        'location':       'Lokasi Perpustakaan',
        'location_ruang': 'Lokasi Ruang',
        'createby':       'Petugas Input',
        'updateby':       'Diubah Oleh',
        'is_opac':        'Status OPAC'
    };

    var currentPreset = 'detail';
    var debounceTimer = null;

    function triggerAutoPreview(delayMs) {
        if (debounceTimer) clearTimeout(debounceTimer);
        var wait = typeof delayMs === 'number' ? delayMs : 60;
        debounceTimer = setTimeout(function() {
            renderActiveFilterChips();
            loadMainPreview();
        }, wait);
    }

    // 1. Top Preset Tabs
    $('#topReportTabs .ls-tab-btn').on('click', function() {
        var preset = $(this).data('preset');
        currentPreset = preset;
        $('#topReportTabs .ls-tab-btn').removeClass('active');
        $(this).addClass('active');

        if (preset === 'ringkasan') {
            $('#report_type').val('ringkasan');
        } else {
            $('#report_type').val('detail');
        }
        syncReportModeUI(false);
        triggerAutoPreview(20);
    });

    // 2. Collapsible Filter Panel
    $('#btnToggleFilterBody').on('click', function() {
        var $body = $('#filterCardBody');
        if ($body.is(':visible')) {
            $body.slideUp(180);
            $('#iconToggleFilter').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            $('#textToggleFilter').text('Tampilkan Filter');
        } else {
            $body.slideDown(180);
            $('#iconToggleFilter').removeClass('fa-chevron-down').addClass('fa-chevron-up');
            $('#textToggleFilter').text('Ciutkan Filter');
        }
    });

    // 3. Kop Checkbox Toggle
    function syncKopUI() {
        var isChecked = $('#show_kop').is(':checked');
        $('#input_show_kop').val(isChecked ? '1' : '0');
        $('#labelShowKop').toggleClass('active', isChecked);
        $('#previewKopHeader').toggleClass('is-hidden', !isChecked);
    }

    $('#show_kop').on('change', function() {
        syncKopUI();
    });

    // 4. Sync UI for Detail vs Ringkasan
    function syncReportModeUI(triggerLoad) {
        var mode = $('#report_type').val();
        var lokasiPrefix = <?= json_encode(!empty($lokasiPerpustakaan) ? $lokasiPerpustakaan . ' — ' : '') ?>;
        if (mode === 'ringkasan') {
            $('#groupByWrapper').show();
            $('#detailColumnsGroup').hide();
            $('#summaryColumnsGroup').show();
            $('#colDrawerTitleText').text('Pilih Metrik Tabel & Export (Mode Ringkasan)');
            $('#activeModeSubtext').text('— Mode Ringkasan Data');
            $('#previewTitleText').text('Preview Ringkasan Eksemplar (' + (groupTitleLabels[$('#group_by').val()] || 'Kelompok') + ')');
            $('#kopPreviewSubtitle').text(lokasiPrefix + 'Laporan Ringkasan Eksemplar (' + (groupTitleLabels[$('#group_by').val()] || 'Kelompok') + ')');
        } else {
            $('#groupByWrapper').hide();
            $('#summaryColumnsGroup').hide();
            $('#detailColumnsGroup').show();
            $('#colDrawerTitleText').text('Pilih Kolom Tabel & Export (Mode Detail)');
            $('#activeModeSubtext').text('— Mode Detail Eksemplar');
            $('#previewTitleText').text('Preview Data Eksemplar (Detail)');
            $('#kopPreviewSubtitle').text(lokasiPrefix + 'Laporan Data Eksemplar');
        }
        updateColumnCounterBadge();
        if (triggerLoad) {
            triggerAutoPreview(20);
        }
    }

    $('#group_by').on('change', function() {
        syncReportModeUI(true);
    });

    // Location -> Ruang filter
    $('#location').on('change', function() {
        var libId = $(this).val();
        $('#location_ruang').val('');
        if (!libId) {
            $('#location_ruang option').show();
        } else {
            $('#location_ruang option').each(function() {
                var optLib = $(this).attr('data-lib');
                if (!$(this).val() || optLib == libId) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    });

    // 5. Auto-update listeners
    $('.ls-auto-filter').on('change', function() {
        if ($(this).attr('id') === 'start_date' || $(this).attr('id') === 'end_date') {
            $('.ls-preset-pill').removeClass('active');
        }
        triggerAutoPreview(30);
    });

    $('.ls-auto-filter-text').on('input', function() {
        triggerAutoPreview(350);
    });

    // 6. Date Range Presets
    function formatDateISO(d) {
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var day = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + m + '-' + day;
    }

    $('.ls-preset-pill').on('click', function() {
        var range = $(this).data('range');
        $('.ls-preset-pill').removeClass('active');
        $(this).addClass('active');

        var today = new Date();
        if (range === 'today') {
            var iso = formatDateISO(today);
            $('#start_date').val(iso);
            $('#end_date').val(iso);
        } else if (range === '7days') {
            var past7 = new Date();
            past7.setDate(today.getDate() - 6);
            $('#start_date').val(formatDateISO(past7));
            $('#end_date').val(formatDateISO(today));
        } else if (range === 'this_month') {
            var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            $('#start_date').val(formatDateISO(firstDay));
            $('#end_date').val(formatDateISO(today));
        } else if (range === 'last_month') {
            var firstLast = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            var endLast   = new Date(today.getFullYear(), today.getMonth(), 0);
            $('#start_date').val(formatDateISO(firstLast));
            $('#end_date').val(formatDateISO(endLast));
        } else if (range === 'this_year') {
            var firstYear = new Date(today.getFullYear(), 0, 1);
            $('#start_date').val(formatDateISO(firstYear));
            $('#end_date').val(formatDateISO(today));
        }
        triggerAutoPreview(20);
    });

    // 7. Dynamic Column Picker Drawer
    $('#btnToggleColumns').on('click', function() {
        $('#columnPickerDrawer').slideToggle(160);
    });

    function getActiveCheckboxSelector() {
        return $('#report_type').val() === 'ringkasan' ? '.column-checkbox-summary' : '.column-checkbox-detail';
    }

    function getSelectedColumns() {
        var cols = [];
        $(getActiveCheckboxSelector() + ':checked').each(function() {
            cols.push($(this).val());
        });
        return cols;
    }

    function updateColumnCounterBadge() {
        var sel = getActiveCheckboxSelector();
        var total = $(sel).length;
        var checked = $(sel + ':checked').length;
        $('#badgeColCount').text(checked + '/' + total);
    }

    $(document).on('change', '.column-checkbox-detail, .column-checkbox-summary', function() {
        updateColumnCounterBadge();
        triggerAutoPreview(40);
    });

    $('#btnSelectAllCols').on('click', function() {
        $(getActiveCheckboxSelector() + ':not(:disabled)').prop('checked', true);
        updateColumnCounterBadge();
        triggerAutoPreview(40);
    });

    $('#btnResetCols').on('click', function() {
        $(getActiveCheckboxSelector() + ':not(:disabled)').each(function() {
            $(this).prop('checked', String($(this).data('default')) === '1');
        });
        updateColumnCounterBadge();
        triggerAutoPreview(40);
    });

    // 8. Active Filter Chips
    function renderActiveFilterChips() {
        var chipsHtml = '';
        var count = 0;

        Object.keys(filterFieldLabels).forEach(function(fieldId) {
            var $el = $('#' + fieldId);
            var val = ($el.val() || '').trim();
            if (val !== '') {
                count++;
                var displayVal = val;
                if ($el.is('select')) {
                    displayVal = $el.find('option:selected').text();
                }
                chipsHtml += '<span class="ls-chip">' +
                    '<span>' + filterFieldLabels[fieldId] + ': ' + $('<div>').text(displayVal).html() + '</span>' +
                    '<button type="button" class="btn-remove-chip" data-field="' + fieldId + '" title="Hapus filter">&times;</button>' +
                '</span>';
            }
        });

        if (count > 0) {
            $('#activeFilterChipsList').html(chipsHtml);
            $('#activeFilterChipsBar').show();
        } else {
            $('#activeFilterChipsBar').hide();
            $('#activeFilterChipsList').empty();
        }
    }

    $(document).on('click', '.btn-remove-chip', function() {
        var fieldId = $(this).data('field');
        $('#' + fieldId).val('');
        if (fieldId === 'start_date' || fieldId === 'end_date') {
            $('.ls-preset-pill').removeClass('active');
        }
        if (fieldId === 'location') {
            $('#location_ruang option').show();
        }
        triggerAutoPreview(20);
    });

    $('#btnClearFilters').on('click', function() {
        $('#start_date, #end_date, #tp_start_date, #tp_end_date, #barcode, #title, #author, #publisher, #kelas_ddc, #status_id, #source_id, #category_id, #location, #location_ruang, #createby, #updateby, #is_opac').val('');
        $('#date_field').val('create');
        $('#location_ruang option').show();
        $('.ls-preset-pill').removeClass('active');
        triggerAutoPreview(20);
    });

    // 9. Main Preview Loader (Detail & Ringkasan)
    function loadMainPreview(keepPage) {
        var selectedCols = getSelectedColumns();
        if (selectedCols.length === 0) {
            if (typeof toastr !== 'undefined') {
                toastr.warning('Pilih minimal satu kolom untuk ditampilkan');
            }
            return;
        }

        if (!keepPage && typeof eksemplarPaginator !== 'undefined') {
            eksemplarPaginator.resetPage();
        }

        renderActiveFilterChips();

        $('#previewMetaText').html('<i class="fas fa-spinner fa-spin mr-1"></i> Memuat data pratinjau...');
        $('#previewTableBody').html('<tr><td colspan="' + (selectedCols.length + 2) + '" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin mr-2"></i>Sedang mengambil data eksemplar...</td></tr>');
        $('#previewTableFoot').empty();

        var postData = {
            report_type:    $('#report_type').val(),
            group_by:       $('#group_by').val(),
            columns:        selectedCols,
            page:           typeof eksemplarPaginator !== 'undefined' ? eksemplarPaginator.getPage() : 1,
            per_page:       typeof eksemplarPaginator !== 'undefined' ? eksemplarPaginator.getPageSize() : 25,
            date_field:     $('#date_field').val(),
            start_date:     $('#start_date').val(),
            end_date:       $('#end_date').val(),
            tp_start_date:  $('#tp_start_date').val(),
            tp_end_date:    $('#tp_end_date').val(),
            barcode:        $('#barcode').val(),
            title:          $('#title').val(),
            author:         $('#author').val(),
            publisher:      $('#publisher').val(),
            kelas_ddc:      $('#kelas_ddc').val(),
            status_id:      $('#status_id').val(),
            source_id:      $('#source_id').val(),
            category_id:    $('#category_id').val(),
            location:       $('#location').val(),
            location_ruang: $('#location_ruang').val(),
            createby:       $('#createby').val(),
            updateby:       $('#updateby').val(),
            is_opac:        $('#is_opac').val(),
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        };

        $.ajax({
            url: '<?= base_url('laporan-eksemplar/preview') ?>',
            type: 'POST',
            data: postData,
            dataType: 'json',
            success: function(res) {
                if (res.status !== 'success') {
                    $('#previewTableHead').empty();
                    $('#previewTableBody').html('<tr><td class="text-center text-danger py-4">' + (res.message || 'Gagal memuat data') + '</td></tr>');
                    return;
                }

                if (res.report_type === 'ringkasan') {
                    renderSummaryPreviewTable(res);
                } else {
                    renderDetailPreviewTable(res);
                }
            },
            error: function() {
                $('#previewTableBody').html('<tr><td colspan="10" class="text-center text-danger py-4"><i class="fas fa-exclamation-circle mr-1"></i>Terjadi kesalahan saat memuat preview data.</td></tr>');
                $('#previewMetaText').text('Gagal memuat data');
            }
        });
    }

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

    const eksemplarPaginator = createPreviewPaginator('#previewPagination', function() {
        loadMainPreview(true);
    });

    function renderDetailPreviewTable(res) {
        var cols = res.columns || [];
        var rows = res.data || [];
        var totalShown = res.total || 0;
        var totalAll = res.total_all || totalShown;
        var startNo = (res.start_no || 0) + 1;
        var endNo = (res.start_no || 0) + rows.length;

        $('#previewTitleText').text('Preview Data Eksemplar (Detail)');
        if (totalAll > totalShown && rows.length > 0) {
            $('#previewMetaText').html('<i class="fas fa-list-ol"></i> Menampilkan <strong>' + startNo.toLocaleString('id-ID') + ' - ' + endNo.toLocaleString('id-ID') + '</strong> dari <strong>' + totalAll.toLocaleString('id-ID') + '</strong> eksemplar');
        } else {
            $('#previewMetaText').html('<i class="fas fa-check-circle text-success"></i> Total <strong>' + totalAll.toLocaleString('id-ID') + '</strong> eksemplar');
        }

        var headHtml = '<tr><th style="width:48px;">No</th>';
        cols.forEach(function(c) {
            headHtml += '<th>' + (detailColumnLabels[c] || c) + '</th>';
        });
        headHtml += '</tr>';
        $('#previewTableHead').html(headHtml);

        if (rows.length === 0) {
            $('#previewTableBody').html('<tr><td colspan="' + (cols.length + 1) + '" class="text-center py-4 text-muted"><i class="fas fa-inbox mr-1"></i> Tidak ada data eksemplar yang sesuai dengan filter.</td></tr>');
            $('#previewTableFoot').empty();
            eksemplarPaginator.clear();
            return;
        }

        var footHtml = '<tr><td colspan="' + (cols.length + 1) + '">Total ' + totalAll.toLocaleString('id-ID') + ' baris eksemplar</td></tr>';
        $('#previewTableFoot').html(footHtml);

        eksemplarPaginator.setRenderer(function(pageRows, startIdx) {
            var bodyHtml = '';
            pageRows.forEach(function(row, idx) {
                bodyHtml += '<tr><td>' + (startIdx + idx + 1) + '</td>';
                cols.forEach(function(col) {
                    var val = row[col] !== null && row[col] !== undefined && row[col] !== '' ? row[col] : '-';
                    if (col === 'DeweyNo' && val !== '-') {
                        val = '<span class="badge-ddc">' + $('<div>').text(val).html() + '</span>';
                    } else if (['IsOPAC', 'IsDRM'].indexOf(col) !== -1) {
                        var cls = val === 'Ya' ? 'badge-ya' : 'badge-tidak';
                        val = '<span class="' + cls + '">' + $('<div>').text(val).html() + '</span>';
                    } else {
                        val = $('<div>').text(val).html();
                    }
                    bodyHtml += '<td>' + val + '</td>';
                });
                bodyHtml += '</tr>';
            });
            $('#previewTableBody').html(bodyHtml);
        });
        eksemplarPaginator.setData(rows, false, res);
    }

    function renderSummaryPreviewTable(res) {
        var groupBy = res.group_by || 'kelas_ddc';
        var cols = res.columns || ['kelompok', 'jumlah_eksemplar', 'jumlah_judul', 'jumlah_tersedia', 'jumlah_opac', 'total_harga'];
        var rows = res.data || [];
        var totalRow = res.total_row || {};

        var summaryHeaders = {
            'kelompok':         groupTitleLabels[groupBy] || 'Kelompok',
            'jumlah_eksemplar': 'Total Eksemplar',
            'jumlah_judul':     'Total Judul Unik',
            'jumlah_tersedia':  'Status Tersedia',
            'jumlah_opac':      'Tampil OPAC',
            'total_harga':      'Total Nilai Harga (Rp)',
            'jumlah_dibuat':    'Eksemplar Dibuat',
            'jumlah_diubah':    'Eksemplar Diubah',
            'total_kinerja':    'Total Kinerja'
        };

        $('#previewTitleText').text('Preview Ringkasan Eksemplar (' + (groupTitleLabels[groupBy] || 'Kelompok') + ')');
        $('#previewMetaText').html('<i class="fas fa-layer-group"></i> <strong>' + rows.length + '</strong> kelompok ditemukan');

        var canDrillDown = (['kelas_ddc', 'tanggal'].indexOf(groupBy) !== -1);

        var headHtml = '<tr><th style="width:48px;">No</th>';
        cols.forEach(function(c) {
            headHtml += '<th>' + (summaryHeaders[c] || c) + '</th>';
        });
        if (canDrillDown) {
            headHtml += '<th style="width:95px; text-align:center;">Aksi</th>';
        }
        headHtml += '</tr>';
        $('#previewTableHead').html(headHtml);

        if (rows.length === 0) {
            $('#previewTableBody').html('<tr><td colspan="' + (cols.length + (canDrillDown ? 2 : 1)) + '" class="text-center py-4 text-muted"><i class="fas fa-inbox mr-1"></i> Tidak ada data ringkasan untuk filter ini.</td></tr>');
            $('#previewTableFoot').empty();
            eksemplarPaginator.clear();
            return;
        }

        var footHtml = '<tr><td></td>';
        cols.forEach(function(c) {
            if (c === 'kelompok') {
                footHtml += '<td>TOTAL KESELURUHAN</td>';
            } else {
                footHtml += '<td>' + Number(totalRow[c] || 0).toLocaleString('id-ID') + '</td>';
            }
        });
        if (canDrillDown) {
            footHtml += '<td></td>';
        }
        footHtml += '</tr>';
        $('#previewTableFoot').html(footHtml);

        eksemplarPaginator.setRenderer(function(pageRows, startIdx) {
            var bodyHtml = '';
            pageRows.forEach(function(row, idx) {
                bodyHtml += '<tr><td>' + (startIdx + idx + 1) + '</td>';
                cols.forEach(function(c) {
                    var val = row[c];
                    if (c === 'kelompok') {
                        bodyHtml += '<td class="font-weight-bold">' + $('<div>').text(val || '-').html() + '</td>';
                    } else {
                        bodyHtml += '<td>' + Number(val || 0).toLocaleString('id-ID') + '</td>';
                    }
                });
                if (canDrillDown) {
                    var rawGroupVal = $('<div>').text(row.kelompok || '').html();
                    bodyHtml += '<td class="text-center">' +
                        '<button type="button" class="ls-drilldown-btn" data-group="' + groupBy + '" data-val="' + rawGroupVal + '" title="Lihat rincian eksemplar untuk kelompok ini">' +
                        '<i class="fas fa-search-plus"></i> Detail</button>' +
                    '</td>';
                }
                bodyHtml += '</tr>';
            });
            $('#previewTableBody').html(bodyHtml);
        });
        eksemplarPaginator.setData(rows, true);
    }

    // Drill-down handler from Summary row -> Detail mode
    $(document).on('click', '.ls-drilldown-btn', function() {
        var grp = $(this).data('group');
        var val = String($(this).data('val') || '');
        if (!val || val.indexOf('Tanpa ') === 0) return;

        if (grp === 'kelas_ddc') {
            var code = val.substring(0, 1);
            if (/^\d$/.test(code)) {
                $('#kelas_ddc').val(code);
            }
        } else if (grp === 'tanggal') {
            $('#start_date').val(val);
            $('#end_date').val(val);
        }

        currentPreset = 'detail';
        $('#topReportTabs .ls-tab-btn').removeClass('active');
        $('#topReportTabs .ls-tab-btn[data-preset="detail"]').addClass('active');
        $('#report_type').val('detail');
        syncReportModeUI(false);
        triggerAutoPreview(10);
    });

    $('#btnRefreshPreview').on('click', function() {
        triggerAutoPreview(10);
    });

    // 10. Unified Export Excel & PDF
    function populateExportHiddenColumns() {
        var container = $('#exportColumnsHiddenContainer');
        container.empty();
        var selectedCols = getSelectedColumns();
        selectedCols.forEach(function(c) {
            container.append('<input type="hidden" name="columns[]" value="' + $('<div>').text(c).html() + '">');
        });
        return selectedCols.length > 0;
    }

    $('#btnExport').on('click', function() {
        if (!populateExportHiddenColumns()) {
            if (typeof toastr !== 'undefined') toastr.warning('Pilih minimal satu kolom untuk diekspor');
            return;
        }
        syncKopUI();
        $('#filterForm').attr('action', '<?= base_url('laporan-eksemplar/export') ?>').submit();
    });

    $('#btnExportPdf').on('click', function() {
        if (!populateExportHiddenColumns()) {
            if (typeof toastr !== 'undefined') toastr.warning('Pilih minimal satu kolom untuk diekspor');
            return;
        }
        syncKopUI();
        $('#filterForm').attr('action', '<?= base_url('laporan-eksemplar/export_pdf') ?>').submit();
    });

    // Initial load
    syncKopUI();
    syncReportModeUI(false);
    triggerAutoPreview(10);
});
</script>
<?= $this->endSection('script'); ?>