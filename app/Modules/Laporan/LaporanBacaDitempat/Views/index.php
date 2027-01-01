<?php
$request = service('request');
$columns                   = $columns ?? [];
$jenisAnggotaOptions       = $jenisAnggotaOptions ?? [];
$lokasiPerpustakaanOptions = $lokasiPerpustakaanOptions ?? [];
$lokasiRuangOptions        = $lokasiRuangOptions ?? [];
$namaPerpustakaan          = $namaPerpustakaan ?? 'Perpustakaan';
$lokasiPerpustakaan        = $lokasiPerpustakaan ?? '';
$logoBase64                = $logoBase64 ?? '';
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
    font-size: 12.5px !important;
    font-weight: 600 !important;
    color: #374151 !important;
    background: var(--ls-surface-muted) !important;
    border: 1px solid var(--ls-border) !important;
    cursor: pointer;
    transition: all 0.15s;
}
.ls-btn-col-toggle:hover {
    background: var(--ls-primary-soft) !important;
    color: var(--ls-primary-hover) !important;
    border-color: var(--ls-primary-border) !important;
}
.ls-col-badge {
    display: inline-block;
    padding: 1px 7px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: var(--ls-primary);
    color: #ffffff;
}

/* ===== PREVIEW KOP & TABLE ===== */
.ls-kop-preview {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    margin-bottom: 14px;
    background: var(--ls-surface-muted);
    border: 1px solid var(--ls-border);
    border-bottom: 3px solid var(--ls-primary);
    border-radius: 10px;
}
.ls-kop-preview img {
    max-height: 52px;
    max-width: 100px;
    object-fit: contain;
}
.ls-kop-preview h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: #111827;
}
.ls-kop-preview p {
    margin: 2px 0 0;
    font-size: 12px;
    color: var(--ls-muted);
}

.ls-preview-meta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
    border: 1px solid var(--ls-primary-border);
}

.ls-export-btns {
    display: flex;
    align-items: center;
    flex-wrap: nowrap;
    gap: 8px;
    flex-shrink: 0;
    margin-left: auto;
}
body[data-theme="finexy"] label.ls-kop-toggle,
.ls-kop-toggle {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    color: #374151 !important;
    margin: 0 4px 0 0 !important;
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 8px;
    background: var(--ls-surface-muted);
    border: 1px solid var(--ls-border);
    white-space: nowrap;
}
.ls-kop-toggle input[type="checkbox"] {
    width: 15px;
    height: 15px;
    margin: 0;
    accent-color: var(--ls-primary);
    cursor: pointer;
}
.ls-export-btns .btn {
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.ls-table-wrap {
    max-height: 540px;
    overflow: auto;
    border: 1px solid var(--ls-border);
    border-radius: 10px;
}
.ls-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 12.5px;
    margin: 0;
}
.ls-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: var(--ls-surface-muted) !important;
    color: #374151 !important;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    padding: 10px 12px;
    border-bottom: 2px solid var(--ls-border) !important;
    white-space: nowrap;
}
.ls-table tbody td {
    padding: 9px 12px;
    border-bottom: 1px solid var(--ls-border-soft);
    color: var(--ls-text);
    vertical-align: middle;
}
.ls-table tbody tr:hover td {
    background: var(--ls-primary-soft);
}
.ls-table tfoot td {
    position: sticky;
    bottom: 0;
    z-index: 2;
    background: var(--ls-primary-soft) !important;
    color: var(--ls-primary-hover) !important;
    font-weight: 800;
    padding: 10px 12px;
    border-top: 2px solid var(--ls-primary) !important;
}

.ls-badge-count {
    display: inline-block;
    min-width: 28px;
    padding: 2px 9px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 12px;
    text-align: center;
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
    border: 1px solid var(--ls-primary-border);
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
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    Laporan Baca di Tempat
                    <div class="page-title-subheading">Laporan detail koleksi dibaca di tempat, ringkasan per kelas DDC/lokasi/jenis anggota, dan buku paling sering dibaca</div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOP PRESET TABS -->
    <div class="ls-top-tabs" id="topReportTabs">
        <button type="button" class="ls-tab-btn active" data-tab="detail">
            <i class="fas fa-list-ul"></i> Detail
        </button>
        <button type="button" class="ls-tab-btn" data-tab="ringkasan">
            <i class="fas fa-chart-pie"></i> Ringkasan
        </button>
        <button type="button" class="ls-tab-btn" data-tab="sering_dibaca">
            <i class="fas fa-fire"></i> Buku Sering Dibaca
        </button>
    </div>

    <!-- FILTER CARD -->
    <div class="ls-card">
        <div class="ls-chips-bar" id="activeChipsBar" style="display:none;"></div>

        <div class="ls-card-body">
            <form id="exportForm" action="<?= base_url('laporan-baca-ditempat/export') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="report_type" id="reportTypeInput" value="detail">
                <input type="hidden" name="kop" id="kopHiddenInput" value="1">

                <!-- 4-COLUMN COMPACT FILTER GRID -->
                <div class="ls-filter-grid">
                    <!-- Col 1-2: Rentang Tanggal Baca + Preset Pills -->
                    <div class="ls-field ls-span-2">
                        <label><i class="fas fa-calendar-alt mr-1"></i> Rentang Tanggal Baca di Tempat</label>
                        <div class="ls-date-range">
                            <input type="date" class="form-control" name="start_date" id="startDate" placeholder="Dari tanggal">
                            <span class="ls-date-sep">s/d</span>
                            <input type="date" class="form-control" name="end_date" id="endDate" placeholder="Sampai tanggal">
                        </div>
                        <div class="ls-date-presets">
                            <span class="ls-preset-pill" data-preset="today">Hari Ini</span>
                            <span class="ls-preset-pill" data-preset="7d">7 Hari Terakhir</span>
                            <span class="ls-preset-pill" data-preset="month">Bulan Ini</span>
                            <span class="ls-preset-pill" data-preset="last_month">Bulan Lalu</span>
                            <span class="ls-preset-pill" data-preset="year">Tahun Ini</span>
                        </div>
                    </div>

                    <!-- Col 3: Pengelompokan Ringkasan (tampil saat tab Ringkasan) -->
                    <div class="ls-field" id="fieldGroupBy" style="display:none;">
                        <label><i class="fas fa-layer-group mr-1"></i> Kelompokkan Berdasarkan</label>
                        <select class="form-control" name="group_by" id="groupBySelect">
                            <option value="kelas_ddc">Per Kelas Besar DDC (000–900)</option>
                            <option value="lokasi_ruang">Per Lokasi Ruang</option>
                            <option value="lokasi_perpustakaan">Per Lokasi Perpustakaan</option>
                            <option value="jenis_anggota">Per Jenis Anggota / Pengunjung</option>
                            <option value="worksheet">Per Jenis Bahan (Worksheet)</option>
                            <option value="penerbit">Per Penerbit</option>
                            <option value="tanggal">Per Tanggal Baca</option>
                        </select>
                    </div>

                    <!-- Col 3: Pencarian Judul / Barcode / No Induk -->
                    <div class="ls-field">
                        <label><i class="fas fa-book mr-1"></i> Cari Judul / Barcode / No. Induk</label>
                        <input type="text" class="form-control" name="book_keyword" id="filterBookKeyword" placeholder="Judul, pengarang, barcode...">
                    </div>

                    <!-- Col 4: Pencarian Pembaca -->
                    <div class="ls-field" id="fieldMemberKeyword">
                        <label><i class="fas fa-user mr-1"></i> Cari Pembaca / No. Anggota</label>
                        <input type="text" class="form-control" name="member_keyword" id="filterMemberKeyword" placeholder="Nama pembaca atau nomor...">
                    </div>

                    <!-- Row 2 Col 1: Lokasi Perpustakaan -->
                    <div class="ls-field">
                        <label><i class="fas fa-building mr-1"></i> Lokasi Perpustakaan</label>
                        <select class="form-control" name="location_library_id" id="filterLocationLibrary">
                            <option value="">Semua Lokasi Perpustakaan</option>
                            <?php foreach ($lokasiPerpustakaanOptions as $loc): ?>
                                <?php if (!empty($loc->Name)): ?>
                                    <option value="<?= esc($loc->id) ?>"><?= esc($loc->Name) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Row 2 Col 2: Lokasi Ruang -->
                    <div class="ls-field">
                        <label><i class="fas fa-door-open mr-1"></i> Lokasi Ruang</label>
                        <select class="form-control" name="location_id" id="filterLocationRoom">
                            <option value="">Semua Lokasi Ruang</option>
                            <?php foreach ($lokasiRuangOptions as $rm): ?>
                                <?php if (!empty($rm->Name)): ?>
                                    <option value="<?= esc($rm->id) ?>" data-library="<?= esc($rm->library_id ?? '') ?>"><?= esc($rm->Name) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Row 2 Col 3: Kelas Besar DDC -->
                    <div class="ls-field">
                        <label><i class="fas fa-bookmark mr-1"></i> Kelas Besar DDC</label>
                        <select class="form-control" name="ddc_class" id="filterDdcClass">
                            <option value="">Semua Kelas DDC</option>
                            <option value="000">000 - Karya Umum & Komputer</option>
                            <option value="100">100 - Filsafat & Psikologi</option>
                            <option value="200">200 - Agama</option>
                            <option value="300">300 - Ilmu Sosial</option>
                            <option value="400">400 - Bahasa</option>
                            <option value="500">500 - Sains & Matematika</option>
                            <option value="600">600 - Teknologi & Terapan</option>
                            <option value="700">700 - Kesenian & Olahraga</option>
                            <option value="800">800 - Kesusastraan</option>
                            <option value="900">900 - Sejarah & Geografi</option>
                        </select>
                    </div>

                    <!-- Row 2 Col 4: Jenis Anggota -->
                    <div class="ls-field">
                        <label><i class="fas fa-id-badge mr-1"></i> Jenis Anggota / Pengunjung</label>
                        <select class="form-control" name="jenis_anggota" id="filterJenisAnggota">
                            <option value="">Semua Jenis Pembaca</option>
                            <option value="NON_ANGGOTA">Pengunjung Non-Anggota</option>
                            <?php foreach ($jenisAnggotaOptions as $ja): ?>
                                <?php if (!empty($ja->Name)): ?>
                                    <option value="<?= esc($ja->id) ?>"><?= esc($ja->Name) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- COLLAPSIBLE DYNAMIC COLUMN PICKER DRAWER -->
                <div class="ls-col-drawer" id="columnPickerDrawer" style="display:none;">
                    <div class="ls-col-drawer-head">
                        <span class="font-weight-bold text-dark" style="font-size:12.5px;" id="drawerTitleText">
                            <i class="fas fa-columns mr-1 text-primary"></i> Pilih Kolom yang Ditampilkan & Diekspor
                        </span>
                        <div>
                            <button type="button" class="btn btn-xs btn-outline-primary mr-1" id="btnSelectAllCols">Pilih Semua</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" id="btnResetDefaultCols">Reset Default</button>
                        </div>
                    </div>
                    <div class="ls-col-grid" id="dynamicColumnsGrid"></div>
                </div>

                <!-- FILTER FOOTER BAR -->
                <div class="ls-filter-footer">
                    <div>
                        <button type="button" class="ls-btn-col-toggle" id="btnToggleColumns">
                            <i class="fas fa-sliders-h"></i> Pilih Kolom <span class="ls-col-badge" id="selectedColCountBadge">0/0</span>
                        </button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearFilters">
                            <i class="fas fa-undo mr-1"></i> Bersihkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- PREVIEW CARD -->
    <div class="ls-card" id="previewSection">
        <div class="ls-card-header">
            <div class="ls-preview-head-left">
                <h5 class="ls-card-title">
                    <i class="fas fa-eye"></i> <span id="previewTitleText">Preview Laporan Baca di Tempat</span>
                </h5>
                <span class="ls-preview-meta" id="previewMetaText">Memuat data...</span>
            </div>
            <div class="ls-export-btns">
                <label class="ls-kop-toggle" id="labelShowKop" title="Tampilkan Kop Perpustakaan pada Preview dan Export">
                    <input type="checkbox" id="checkShowKop" checked>
                    <span>Kop</span>
                </label>
                <button type="button" class="btn btn-sm btn-success font-weight-bold" id="btnExport">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button type="button" class="btn btn-sm btn-danger font-weight-bold" id="btnExportPdf">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnRefreshPreview" title="Muat Ulang Preview">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        <div class="ls-card-body">
            <!-- KOP PREVIEW -->
            <div class="ls-kop-preview" id="kopPreviewBanner">
                <?php if (!empty($logoBase64)): ?>
                    <img src="<?= $logoBase64 ?>" alt="Logo Perpustakaan">
                <?php endif; ?>
                <div>
                    <h4><?= esc($namaPerpustakaan) ?></h4>
                    <p><?= esc($lokasiPerpustakaan ?: 'Laporan Baca di Tempat Perpustakaan') ?> &mdash; Preview Langsung</p>
                </div>
            </div>

            <div id="previewContainer">
                <div class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary mr-2"></div> Memuat preview baca di tempat...
                </div>
            </div>
            <div id="previewPagination"></div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function() {
    const DETAIL_COLUMNS = <?= json_encode($columns) ?>;
    const DEFAULT_DETAIL_COLS = [
        'periode', 'no_pengunjung', 'noanggota', 'nama', 'barcode',
        'noinduk', 'judul_buku', 'pengarang', 'no_panggil', 'ddc', 'lokasi', 'lok_ruang'
    ];

    const TOP_BOOK_COLUMNS = {
        JudulBuku: 'Judul Buku',
        Pengarang: 'Pengarang',
        Penerbit: 'Penerbit',
        TahunTerbit: 'Tahun Terbit',
        NoPanggil: 'No. Panggil',
        NoDDC: 'Kode DDC',
        jumlah_dibaca: 'Frekuensi Dibaca',
        terakhir_dibaca: 'Terakhir Dibaca'
    };
    const DEFAULT_TOP_BOOK_COLS = Object.keys(TOP_BOOK_COLUMNS);

    const SUMMARY_GROUP_LABELS = {
        kelas_ddc: 'Kelas Besar DDC (000–900)',
        lokasi_ruang: 'Lokasi Ruang',
        lokasi_perpustakaan: 'Lokasi Perpustakaan',
        jenis_anggota: 'Jenis Anggota / Pengunjung',
        worksheet: 'Jenis Bahan (Worksheet)',
        penerbit: 'Penerbit',
        tanggal: 'Tanggal Baca'
    };

    function getSummaryColumns(groupBy) {
        return {
            kelompok: SUMMARY_GROUP_LABELS[groupBy] || 'Kelompok',
            jumlah_baca: 'Frekuensi Baca',
            jumlah_judul: 'Jumlah Judul Unik',
            jumlah_eksemplar: 'Jumlah Eksemplar Unik',
            pembaca_anggota: 'Oleh Anggota',
            pembaca_non_anggota: 'Oleh Non-Anggota'
        };
    }

    let selectedDetailCols  = [...DEFAULT_DETAIL_COLS];
    let selectedTopBookCols = [...DEFAULT_TOP_BOOK_COLS];
    let selectedSummaryCols = ['kelompok', 'jumlah_baca', 'jumlah_judul', 'jumlah_eksemplar', 'pembaca_anggota', 'pembaca_non_anggota'];

    let activeTab = 'detail';
    let previewDebounceTimer = null;

    function getActiveColumnSchema() {
        if (activeTab === 'sering_dibaca') {
            return {
                map: TOP_BOOK_COLUMNS,
                selected: selectedTopBookCols,
                defaults: DEFAULT_TOP_BOOK_COLS,
                title: 'Pilih Kolom Peringkat Buku Sering Dibaca'
            };
        }
        if (activeTab === 'ringkasan') {
            const groupBy = $('#groupBySelect').val() || 'kelas_ddc';
            const map = getSummaryColumns(groupBy);
            return {
                map: map,
                selected: selectedSummaryCols,
                defaults: Object.keys(map),
                title: 'Pilih Kolom Ringkasan Baca di Tempat'
            };
        }
        return {
            map: DETAIL_COLUMNS,
            selected: selectedDetailCols,
            defaults: DEFAULT_DETAIL_COLS,
            title: 'Pilih Kolom Detail Baca di Tempat'
        };
    }

    function renderColumnPicker() {
        const schema = getActiveColumnSchema();
        $('#drawerTitleText').html('<i class="fas fa-columns mr-1 text-primary"></i> ' + schema.title);

        let html = '';
        Object.entries(schema.map).forEach(([key, label]) => {
            const isChecked = schema.selected.includes(key);
            const isLocked = (activeTab === 'ringkasan' && key === 'kelompok');
            html += '<label class="ls-col-item">' +
                '<input type="checkbox" class="column-checkbox" name="columns[]" value="' + key + '"' +
                (isChecked ? ' checked' : '') +
                (isLocked ? ' disabled' : '') + '>' +
                (isLocked ? '<input type="hidden" name="columns[]" value="' + key + '">' : '') +
                '<span>' + escapeHtml(label) + '</span>' +
                '</label>';
        });
        $('#dynamicColumnsGrid').html(html);
        updateColBadge();
    }

    function syncSelectedFromDom() {
        const vals = [];
        $('#dynamicColumnsGrid .column-checkbox:checked').each(function() {
            vals.push($(this).val());
        });
        if (activeTab === 'sering_dibaca') {
            selectedTopBookCols = vals;
        } else if (activeTab === 'ringkasan') {
            if (!vals.includes('kelompok')) vals.unshift('kelompok');
            selectedSummaryCols = vals;
        } else {
            selectedDetailCols = vals;
        }
        updateColBadge();
    }

    function updateColBadge() {
        const schema = getActiveColumnSchema();
        const total = Object.keys(schema.map).length;
        const checked = $('#dynamicColumnsGrid .column-checkbox:checked').length;
        $('#selectedColCountBadge').text(checked + '/' + total);
    }

    function formatYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function applyDatePreset(preset) {
        const now = new Date();
        let start = '';
        let end = formatYmd(now);

        if (preset === 'today') {
            start = end;
        } else if (preset === '7d') {
            const d = new Date(now);
            d.setDate(d.getDate() - 6);
            start = formatYmd(d);
        } else if (preset === 'month') {
            start = formatYmd(new Date(now.getFullYear(), now.getMonth(), 1));
        } else if (preset === 'last_month') {
            start = formatYmd(new Date(now.getFullYear(), now.getMonth() - 1, 1));
            end   = formatYmd(new Date(now.getFullYear(), now.getMonth(), 0));
        } else if (preset === 'year') {
            start = formatYmd(new Date(now.getFullYear(), 0, 1));
        }

        $('#startDate').val(start);
        $('#endDate').val(end);
        $('.ls-preset-pill').removeClass('active');
        $(`.ls-preset-pill[data-preset="${preset}"]`).addClass('active');
        schedulePreview();
    }

    $('.ls-preset-pill').on('click', function() {
        applyDatePreset($(this).data('preset'));
    });

    $('#startDate, #endDate').on('change', function() {
        $('.ls-preset-pill').removeClass('active');
        schedulePreview();
    });

    // Dynamic room filter when library location changes
    $('#filterLocationLibrary').on('change', function() {
        const libId = $(this).val();
        const $room = $('#filterLocationRoom');
        const currentRoom = $room.val();
        $room.find('option').each(function() {
            const optVal = $(this).val();
            if (!optVal) return;
            const optLib = String($(this).data('library') || '');
            if (!libId || optLib === String(libId)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        if (currentRoom && $room.find(`option[value="${currentRoom}"]:visible`).length === 0) {
            $room.val('');
        }
        schedulePreview();
    });

    // Top Preset Tabs
    $('#topReportTabs .ls-tab-btn').on('click', function() {
        $('#topReportTabs .ls-tab-btn').removeClass('active');
        $(this).addClass('active');
        activeTab = $(this).data('tab');

        if (activeTab === 'sering_dibaca') {
            $('#reportTypeInput').val('sering_dibaca');
            $('#fieldGroupBy').hide();
            $('#fieldMemberKeyword').show();
            $('#previewTitleText').text('Preview Peringkat Buku Sering Dibaca di Tempat');
        } else if (activeTab === 'ringkasan') {
            $('#reportTypeInput').val('ringkasan');
            $('#fieldGroupBy').show();
            $('#fieldMemberKeyword').hide();
            $('#previewTitleText').text('Preview Ringkasan Baca di Tempat');
        } else {
            $('#reportTypeInput').val('detail');
            $('#fieldGroupBy').hide();
            $('#fieldMemberKeyword').show();
            $('#previewTitleText').text('Preview Detail Baca di Tempat');
        }

        renderColumnPicker();
        schedulePreview(50);
    });

    // Kop Toggle
    $('#checkShowKop').on('change', function() {
        const show = $(this).is(':checked');
        $('#kopHiddenInput').val(show ? '1' : '0');
        $('#kopPreviewBanner').toggle(show);
    });

    // Column Picker Drawer
    $('#btnToggleColumns').on('click', function() {
        $('#columnPickerDrawer').slideToggle(160);
    });

    $(document).on('change', '.column-checkbox', function() {
        syncSelectedFromDom();
        schedulePreview();
    });

    $('#btnSelectAllCols').on('click', function() {
        $('#dynamicColumnsGrid .column-checkbox:not(:disabled)').prop('checked', true);
        syncSelectedFromDom();
        schedulePreview();
    });

    $('#btnResetDefaultCols').on('click', function() {
        const schema = getActiveColumnSchema();
        $('#dynamicColumnsGrid .column-checkbox').each(function() {
            $(this).prop('checked', schema.defaults.includes($(this).val()));
        });
        syncSelectedFromDom();
        schedulePreview();
    });

    $('#groupBySelect').on('change', function() {
        if (activeTab === 'ringkasan') {
            renderColumnPicker();
        }
        schedulePreview();
    });

    // Auto-preview on filter changes
    $('#filterLocationRoom, #filterDdcClass, #filterJenisAnggota').on('change', function() {
        schedulePreview();
    });

    $('#filterBookKeyword, #filterMemberKeyword').on('input', function() {
        schedulePreview(350);
    });

    $('#btnRefreshPreview').on('click', function() {
        loadPreview();
    });

    $('#btnClearFilters').on('click', function() {
        $('#startDate, #endDate').val('');
        $('.ls-preset-pill').removeClass('active');
        $('#filterBookKeyword, #filterMemberKeyword').val('');
        $('#filterLocationLibrary, #filterLocationRoom, #filterDdcClass, #filterJenisAnggota').val('');
        $('#filterLocationRoom option').show();
        schedulePreview(50);
    });

    function renderActiveChips() {
        const chips = [];
        const sDate = $('#startDate').val();
        const eDate = $('#endDate').val();
        if (sDate || eDate) {
            chips.push({ label: `Tanggal: ${sDate || '...'} s/d ${eDate || '...'}`, clear: () => { $('#startDate,#endDate').val(''); $('.ls-preset-pill').removeClass('active'); } });
        }
        const bKw = $('#filterBookKeyword').val().trim();
        if (bKw) chips.push({ label: `Buku: "${bKw}"`, clear: () => $('#filterBookKeyword').val('') });

        const mKw = $('#filterMemberKeyword').val().trim();
        if (mKw && $('#fieldMemberKeyword').is(':visible')) {
            chips.push({ label: `Pembaca: "${mKw}"`, clear: () => $('#filterMemberKeyword').val('') });
        }

        const dropdowns = [
            { id: '#filterLocationLibrary', name: 'Perpustakaan' },
            { id: '#filterLocationRoom', name: 'Ruang' },
            { id: '#filterDdcClass', name: 'DDC' },
            { id: '#filterJenisAnggota', name: 'Jenis Pembaca' }
        ];
        dropdowns.forEach(d => {
            const val = $(d.id).val();
            if (val) {
                const txt = $(`${d.id} option:selected`).text().trim();
                chips.push({ label: `${d.name}: ${txt}`, clear: () => $(d.id).val('') });
            }
        });

        const bar = $('#activeChipsBar');
        bar.empty();
        if (chips.length === 0) {
            bar.hide();
            return;
        }
        bar.append('<span class="text-muted font-weight-bold mr-1" style="font-size:11.5px;"><i class="fas fa-filter mr-1"></i>Filter Aktif:</span>');
        chips.forEach((c) => {
            const chipEl = $(`<span class="ls-chip">${escapeHtml(c.label)} <button type="button" title="Hapus filter">&times;</button></span>`);
            chipEl.find('button').on('click', function() {
                c.clear();
                schedulePreview(50);
            });
            bar.append(chipEl);
        });
        bar.show();
    }

    function schedulePreview(delay = 220) {
        renderActiveChips();
        clearTimeout(previewDebounceTimer);
        previewDebounceTimer = setTimeout(loadPreview, delay);
    }

    function getSelectedColumns() {
        const cols = [];
        $('#dynamicColumnsGrid .column-checkbox:checked').each(function() {
            cols.push($(this).val());
        });
        return cols;
    }

    function loadPreview(keepPage) {
        const selectedColumns = getSelectedColumns();
        if (selectedColumns.length === 0) {
            $('#previewContainer').html('<div class="alert alert-warning mb-0"><i class="fas fa-exclamation-triangle mr-2"></i>Pilih minimal satu kolom pada tombol <b>Pilih Kolom</b>.</div>');
            $('#previewMetaText').text('0 data');
            return;
        }

        if (!keepPage && typeof bacaDitempatPaginator !== 'undefined') {
            bacaDitempatPaginator.resetPage();
        }

        $('#previewContainer').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary mr-2"></div> Memuat preview baca di tempat...</div>');

        const postData = {
            columns: JSON.stringify(selectedColumns),
            report_type: $('#reportTypeInput').val(),
            group_by: $('#groupBySelect').val(),
            page: typeof bacaDitempatPaginator !== 'undefined' ? bacaDitempatPaginator.getPage() : 1,
            per_page: typeof bacaDitempatPaginator !== 'undefined' ? bacaDitempatPaginator.getPageSize() : 25,
            start_date: $('#startDate').val(),
            end_date: $('#endDate').val(),
            book_keyword: $('#filterBookKeyword').val(),
            member_keyword: $('#filterMemberKeyword').val(),
            location_library_id: $('#filterLocationLibrary').val(),
            location_id: $('#filterLocationRoom').val(),
            ddc_class: $('#filterDdcClass').val(),
            jenis_anggota: $('#filterJenisAnggota').val()
        };

        $.ajax({
            url: '<?= base_url('laporan-baca-ditempat/preview') ?>',
            type: 'POST',
            dataType: 'json',
            data: postData,
            success: function(res) {
                if (!res || res.status !== 'success') {
                    $('#previewContainer').html('<div class="alert alert-danger mb-0">' + escapeHtml(res?.message || 'Gagal memuat preview') + '</div>');
                    $('#previewMetaText').text('Error');
                    return;
                }

                if (res.report_type === 'sering_dibaca') {
                    renderTopBookTable(res);
                } else if (res.report_type === 'ringkasan') {
                    renderSummaryTable(res);
                } else {
                    renderDetailTable(res, selectedColumns);
                }
            },
            error: function(xhr) {
                let msg = 'Terjadi kesalahan saat memuat preview baca di tempat.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#previewContainer').html('<div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle mr-1"></i> ' + escapeHtml(msg) + '</div>');
                $('#previewMetaText').text('Gagal memuat');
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

    const bacaDitempatPaginator = createPreviewPaginator('#previewPagination', function() {
        loadPreview(true);
    });

    function renderDetailTable(res, cols) {
        const rows = res.data || [];
        const totalAll = res.total_all ?? rows.length;
        const startNo = (res.start_no || 0) + 1;
        const endNo = (res.start_no || 0) + rows.length;
        $('#previewMetaText').html(`<i class="fas fa-database mr-1"></i> Menampilkan <b>${rows.length > 0 ? (startNo.toLocaleString('id-ID') + ' - ' + endNo.toLocaleString('id-ID')) : 0}</b> dari <b>${Number(totalAll).toLocaleString('id-ID')}</b> data baca di tempat`);

        if (rows.length === 0) {
            $('#previewContainer').html('<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Tidak ada data baca di tempat dengan filter yang dipilih.</div>');
            bacaDitempatPaginator.clear();
            return;
        }

        const centerCols = ['periode', 'no_pengunjung', 'noanggota', 'barcode', 'noinduk', 'ddc', 'tahun_terbit'];
        let html = '<div class="ls-table-wrap"><table class="ls-table"><thead><tr><th style="width:46px;">No</th>';
        cols.forEach(c => {
            const center = centerCols.includes(c) ? ' class="text-center"' : '';
            html += `<th${center}>` + escapeHtml(DETAIL_COLUMNS[c] || c) + '</th>';
        });
        html += '</tr></thead><tbody id="bacaDitempatPreviewTbody"></tbody>';
        html += '<tfoot><tr><td></td><td colspan="' + cols.length + '">Halaman Ini: ' + rows.length + ' Data &bull; Total Keseluruhan: ' + Number(totalAll).toLocaleString('id-ID') + ' Data Baca di Tempat</td></tr></tfoot></table></div>';
        $('#previewContainer').html(html);

        bacaDitempatPaginator.setRenderer(function(pageRows, startIdx) {
            let bodyHtml = '';
            pageRows.forEach((row, idx) => {
                bodyHtml += '<tr><td class="text-center text-muted font-weight-bold">' + (startIdx + idx + 1) + '</td>';
                cols.forEach(c => {
                    const val = row[c] ?? '-';
                    const center = centerCols.includes(c) ? ' class="text-center"' : '';
                    if (c === 'judul_buku') {
                        bodyHtml += `<td class="font-weight-bold">${escapeHtml(String(val))}</td>`;
                    } else {
                        bodyHtml += `<td${center}>${escapeHtml(String(val))}</td>`;
                    }
                });
                bodyHtml += '</tr>';
            });
            $('#bacaDitempatPreviewTbody').html(bodyHtml);
        });
        bacaDitempatPaginator.setData(rows, false, res);
    }

    function renderSummaryTable(res) {
        const rows = res.data || [];
        const totalRow = res.total_row || {};
        const groupBy = res.group_by || 'kelas_ddc';
        const cols = res.columns || ['kelompok', 'jumlah_baca', 'jumlah_judul', 'jumlah_eksemplar', 'pembaca_anggota', 'pembaca_non_anggota'];
        const colLabels = getSummaryColumns(groupBy);

        $('#previewMetaText').html(`<i class="fas fa-layer-group mr-1"></i> <b>${rows.length}</b> Kelompok &bull; Total <b>${totalRow.jumlah_baca || 0}</b> Kali Dibaca`);

        if (rows.length === 0) {
            $('#previewContainer').html('<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Tidak ada data ringkasan baca di tempat untuk filter ini.</div>');
            bacaDitempatPaginator.clear();
            return;
        }

        let html = '<div class="ls-table-wrap"><table class="ls-table"><thead><tr><th style="width:46px;">No</th>';
        cols.forEach(c => {
            const align = c === 'kelompok' ? '' : ' class="text-center"';
            html += `<th${align}>${escapeHtml(colLabels[c] || c)}</th>`;
        });
        html += '</tr></thead><tbody id="bacaDitempatPreviewTbody"></tbody>';

        html += '<tfoot><tr><td></td>';
        cols.forEach(c => {
            if (c === 'kelompok') {
                html += `<td>${escapeHtml(totalRow.kelompok || 'TOTAL KESELURUHAN')}</td>`;
            } else {
                html += `<td class="text-center">${totalRow[c] ?? 0}</td>`;
            }
        });
        html += '</tr></tfoot></table></div>';
        $('#previewContainer').html(html);

        bacaDitempatPaginator.setRenderer(function(pageRows, startIdx) {
            let bodyHtml = '';
            pageRows.forEach((r, idx) => {
                bodyHtml += `<tr><td class="text-center text-muted font-weight-bold">${startIdx + idx + 1}</td>`;
                cols.forEach(c => {
                    if (c === 'kelompok') {
                        bodyHtml += `<td class="font-weight-bold">${escapeHtml(r.kelompok)}</td>`;
                    } else if (c === 'jumlah_baca') {
                        bodyHtml += `<td class="text-center"><span class="ls-badge-count">${r[c] ?? 0}</span></td>`;
                    } else {
                        bodyHtml += `<td class="text-center font-weight-bold">${r[c] ?? 0}</td>`;
                    }
                });
                bodyHtml += `</tr>`;
            });
            $('#bacaDitempatPreviewTbody').html(bodyHtml);
        });
        bacaDitempatPaginator.setData(rows, true);
    }

    function renderTopBookTable(res) {
        const rows = res.data || [];
        const cols = res.columns || DEFAULT_TOP_BOOK_COLS;
        const totals = res.totals || { jumlah_dibaca: 0 };
        const totalAll = res.total_all ?? rows.length;
        const startNo = (res.start_no || 0) + 1;
        const endNo = (res.start_no || 0) + rows.length;

        $('#previewMetaText').html(`<i class="fas fa-fire mr-1"></i> Menampilkan peringkat <b>${rows.length > 0 ? (startNo.toLocaleString('id-ID') + ' - ' + endNo.toLocaleString('id-ID')) : 0}</b> dari <b>${Number(totalAll).toLocaleString('id-ID')}</b> Judul Buku Sering Dibaca`);

        if (rows.length === 0) {
            $('#previewContainer').html('<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Tidak ada data buku dibaca di tempat dengan filter yang dipilih.</div>');
            bacaDitempatPaginator.clear();
            return;
        }

        let html = '<div class="ls-table-wrap"><table class="ls-table"><thead><tr><th style="width:46px;">No</th>';
        cols.forEach(c => {
            const align = ['jumlah_dibaca', 'terakhir_dibaca', 'TahunTerbit', 'NoDDC'].includes(c) ? ' class="text-center"' : '';
            html += `<th${align}>${escapeHtml(TOP_BOOK_COLUMNS[c] || c)}</th>`;
        });
        html += '</tr></thead><tbody id="bacaDitempatPreviewTbody"></tbody>';

        html += '<tfoot><tr><td></td>';
        let labelPlaced = false;
        cols.forEach(c => {
            if (c === 'jumlah_dibaca') {
                html += `<td class="text-center">${Number(totals.jumlah_dibaca || 0).toLocaleString('id-ID')}</td>`;
            } else if (!labelPlaced) {
                html += `<td>TOTAL (${Number(totalAll).toLocaleString('id-ID')} Judul)</td>`;
                labelPlaced = true;
            } else {
                html += `<td></td>`;
            }
        });
        html += '</tr></tfoot></table></div>';
        $('#previewContainer').html(html);

        bacaDitempatPaginator.setRenderer(function(pageRows, startIdx) {
            let bodyHtml = '';
            pageRows.forEach((r, idx) => {
                bodyHtml += `<tr><td class="text-center text-muted font-weight-bold">${startIdx + idx + 1}</td>`;
                cols.forEach(c => {
                    if (c === 'jumlah_dibaca') {
                        bodyHtml += `<td class="text-center"><span class="ls-badge-count">${r.jumlah_dibaca}</span></td>`;
                    } else if (['terakhir_dibaca', 'TahunTerbit', 'NoDDC'].includes(c)) {
                        bodyHtml += `<td class="text-center">${escapeHtml(String(r[c] ?? '-'))}</td>`;
                    } else if (c === 'JudulBuku') {
                        bodyHtml += `<td class="font-weight-bold">${escapeHtml(String(r[c] ?? '-'))}</td>`;
                    } else {
                        bodyHtml += `<td>${escapeHtml(String(r[c] ?? '-'))}</td>`;
                    }
                });
                bodyHtml += `</tr>`;
            });
            $('#bacaDitempatPreviewTbody').html(bodyHtml);
        });
        bacaDitempatPaginator.setData(rows, false, res);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Export Excel & PDF
    $('#btnExport').on('click', function() {
        if (getSelectedColumns().length === 0) {
            alert('Pilih minimal satu kolom terlebih dahulu.');
            return;
        }
        $('#exportForm').attr('action', '<?= base_url('laporan-baca-ditempat/export') ?>').submit();
    });

    $('#btnExportPdf').on('click', function() {
        if (getSelectedColumns().length === 0) {
            alert('Pilih minimal satu kolom terlebih dahulu.');
            return;
        }
        $('#exportForm').attr('action', '<?= base_url('laporan-baca-ditempat/export_pdf') ?>').submit();
    });

    // Initial render & load
    renderColumnPicker();
    loadPreview();
});
</script>
<?= $this->endSection(); ?>
