<?php
$request = service('request');
$namaPerpustakaan   = $namaPerpustakaan ?? 'Perpustakaan';
$lokasiPerpustakaan = $lokasiPerpustakaan ?? '';
$logoBase64         = $logoBase64 ?? '';
$hasApiKey          = $hasApiKey ?? false;
$modelName          = $modelName ?? 'gemini-2.0-flash';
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

/* ===== PAGE HEADER ===== */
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

/* ===== CARDS ===== */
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

/* ===== AI PROMPT BOX & PILLS ===== */
.ls-ai-box {
    position: relative;
    border: 1.5px solid var(--ls-border);
    border-radius: 12px;
    padding: 12px 16px;
    background: #ffffff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.ls-ai-box:focus-within {
    border-color: var(--ls-primary);
    box-shadow: 0 0 0 3px var(--ls-primary-ring);
}
.ls-ai-textarea {
    width: 100%;
    min-height: 58px;
    max-height: 140px;
    border: none;
    outline: none;
    resize: none;
    font-size: 14.5px;
    color: var(--ls-text);
    background: transparent;
    line-height: 1.5;
}
.ls-ai-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid var(--ls-border-soft);
}
.ls-ai-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--ls-muted);
}
.ls-ai-badge i {
    color: #f59e0b;
}

.ls-sample-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 12px;
}
.ls-sample-pill {
    font-size: 12px;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--ls-surface-muted);
    color: #4b5563;
    border: 1px solid var(--ls-border);
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}
.ls-sample-pill:hover {
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
    border-color: var(--ls-primary-border);
    transform: translateY(-1px);
}

/* ===== SQL EDITOR BLOCK ===== */
.ls-sql-block {
    background: #1e293b;
    border-radius: 10px;
    padding: 12px 14px;
    margin-top: 12px;
    color: #f8fafc;
    font-family: 'Courier New', Courier, monospace;
    font-size: 13px;
    position: relative;
    overflow-x: auto;
}
.ls-sql-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-family: inherit;
    font-size: 11.5px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ls-sql-input {
    width: 100%;
    min-height: 120px;
    background: transparent;
    color: #38bdf8;
    border: none;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    resize: vertical;
}

/* ===== DATABASE EXPLORER SPLIT VIEW ===== */
.ls-explorer-wrap {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 16px;
    min-height: 450px;
}
@media (max-width: 900px) {
    .ls-explorer-wrap {
        grid-template-columns: 1fr;
    }
}
.ls-table-sidebar {
    border: 1px solid var(--ls-border);
    border-radius: 10px;
    background: var(--ls-surface-muted);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.ls-table-search {
    padding: 10px 12px;
    border-bottom: 1px solid var(--ls-border);
    background: #ffffff;
}
.ls-table-list {
    flex: 1;
    overflow-y: auto;
    max-height: 480px;
}
.ls-table-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    border-bottom: 1px solid var(--ls-border-soft);
    cursor: pointer;
    font-size: 12.5px;
    font-weight: 500;
    color: #374151;
    transition: all 0.12s;
}
.ls-table-item:hover {
    background: var(--ls-primary-soft);
    color: var(--ls-primary-hover);
}
.ls-table-item.active {
    background: var(--ls-primary);
    color: #ffffff;
    font-weight: 700;
}
.ls-table-item .ls-badge-rows {
    font-size: 10.5px;
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(0,0,0,0.06);
}
.ls-table-item.active .ls-badge-rows {
    background: rgba(255,255,255,0.25);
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
    padding: 8px 12px;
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
                    <i class="pe-7s-magic-wand icon-gradient bg-strong-bliss"></i>
                </div>
                <div>
                    Laporan Cerdas AI
                    <div class="page-title-subheading">Eksplorasi data dan pembuatan laporan kustom berbasis kecerdasan buatan (Gemini AI: <?= esc($modelName) ?>)</div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!$hasApiKey): ?>
        <div class="alert alert-warning mb-3">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <b>Konfigurasi Diperlukan:</b> <code>GEMINI_API_KEY</code> belum terpasang di file <code>.env</code>. Fitur Tanya AI memerlukan API Key aktif. Anda tetap dapat menggunakan tab <b>Query SQL Manual</b> dan <b>Database Explorer</b>.
        </div>
    <?php endif; ?>

    <!-- TOP PRESET TABS -->
    <div class="ls-top-tabs" id="topReportTabs">
        <button type="button" class="ls-tab-btn active" data-tab="ai">
            <i class="fas fa-magic"></i> Tanya AI
        </button>
        <button type="button" class="ls-tab-btn" data-tab="sql">
            <i class="fas fa-terminal"></i> Query SQL Manual
        </button>
        <button type="button" class="ls-tab-btn" data-tab="explorer">
            <i class="fas fa-database"></i> Database Explorer
        </button>
    </div>

    <!-- QUERY / FILTER CARD -->
    <div class="ls-card" id="querySection">
        <div class="ls-card-body">
            <!-- TAB 1: TANYA AI -->
            <div id="tabContentAI">
                <div class="ls-ai-box">
                    <textarea class="ls-ai-textarea" id="naturalQueryInput" placeholder="Tanyakan apa saja seputar data perpustakaan dalam bahasa sehari-hari... (Contoh: 10 buku yang paling sering dipinjam tahun ini)"></textarea>
                    <div class="ls-ai-actions">
                        <span class="ls-ai-badge">
                            <i class="fas fa-bolt"></i> Didukung Gemini AI Model: <b><?= esc($modelName) ?></b>
                        </span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary mr-1" id="btnClearPrompt">
                                <i class="fas fa-times mr-1"></i> Bersihkan
                            </button>
                            <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="btnAskAI">
                                <i class="fas fa-paper-plane mr-1"></i> Tanyakan ke AI
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SAMPLE PROMPT PILLS -->
                <div class="mt-2">
                    <small class="text-muted font-weight-bold d-block mb-1">
                        <i class="far fa-lightbulb mr-1 text-warning"></i> Inspirasi Pertanyaan Cepat Pustakawan:
                    </small>
                    <div class="ls-sample-pills">
                        <span class="ls-sample-pill" data-query="10 judul buku yang paling sering dipinjam tahun ini beserta nama pengarangnya">📚 10 Buku Paling Sering Dipinjam</span>
                        <span class="ls-sample-pill" data-query="Daftar transaksi peminjaman yang saat ini sedang terlambat beserta nama anggota dan nomor barcode">⏳ Peminjaman Sedang Terlambat</span>
                        <span class="ls-sample-pill" data-query="Top 10 anggota yang paling sering meminjam buku">🏆 Anggota Paling Aktif Meminjam</span>
                        <span class="ls-sample-pill" data-query="Daftar koleksi buku yang terbit tahun 2020 ke atas diurutkan dari tahun terbaru">📅 Buku Terbitan Baru (>= 2020)</span>
                        <span class="ls-sample-pill" data-query="Jumlah kunjungan perpustakaan per bulan dalam 12 bulan terakhir">📈 Statistik Pengunjung Bulanan</span>
                        <span class="ls-sample-pill" data-query="Daftar koleksi eksemplar buku yang belum pernah dipinjam sama sekali">📦 Buku Belum Pernah Dipinjam</span>
                        <span class="ls-sample-pill" data-query="Rekapitulasi jumlah koleksi buku berdasarkan nomor kelas Dewey DDC">🏷️ Koleksi per Kelas DDC</span>
                        <span class="ls-sample-pill" data-query="Daftar 10 judul buku yang paling sering dibaca di tempat">📖 Buku Sering Dibaca di Tempat</span>
                    </div>
                </div>

                <!-- GENERATED SQL BLOCK -->
                <div class="ls-sql-block" id="generatedSqlBlock" style="display:none;">
                    <div class="ls-sql-header">
                        <span><i class="fas fa-code mr-1"></i> Kueri SQL Dihasilkan AI:</span>
                        <div>
                            <button type="button" class="btn btn-xs btn-outline-light mr-1" id="btnEditInSqlTab">
                                <i class="fas fa-edit mr-1"></i> Edit di Tab SQL
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-info" id="btnCopySql">
                                <i class="far fa-copy mr-1"></i> Salin SQL
                            </button>
                        </div>
                    </div>
                    <code id="generatedSqlCode" style="color:#38bdf8; word-break:break-all;"></code>
                </div>
            </div>

            <!-- TAB 2: QUERY SQL MANUAL -->
            <div id="tabContentSQL" style="display:none;">
                <label class="font-weight-bold text-dark mb-2" style="font-size:12.5px;">
                    <i class="fas fa-terminal mr-1 text-primary"></i> Tulis Query SQL Manual (Hanya kueri SELECT):
                </label>
                <div class="ls-sql-block" style="margin-top:0;">
                    <textarea class="ls-sql-input" id="manualSqlInput" placeholder="SELECT cat.Title AS 'Judul Buku', cat.Author AS 'Pengarang', COUNT(cli.ID) AS 'Total Pinjam'&#10;FROM collections col&#10;JOIN catalogs cat ON col.Catalog_id = cat.ID&#10;LEFT JOIN collectionloanitems cli ON cli.Collection_id = col.ID&#10;GROUP BY cat.ID&#10;ORDER BY `Total Pinjam` DESC LIMIT 50;"></textarea>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Tips: Gunakan alias kolom seperti <code>AS 'Judul Buku'</code> agar kepala tabel rapi.</small>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-secondary mr-1" id="btnClearManualSql">
                            <i class="fas fa-undo mr-1"></i> Bersihkan
                        </button>
                        <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="btnExecuteManualSql">
                            <i class="fas fa-play mr-1"></i> Jalankan Kueri SQL
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 3: DATABASE EXPLORER -->
            <div id="tabContentExplorer" style="display:none;">
                <div class="ls-explorer-wrap">
                    <!-- LEFT: TABLE LIST -->
                    <div class="ls-table-sidebar">
                        <div class="ls-table-search">
                            <input type="text" class="form-control form-control-sm" id="searchTableInput" placeholder="Cari nama tabel...">
                        </div>
                        <div class="ls-table-list" id="tableListContainer">
                            <div class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm text-primary mr-1"></div> Memuat tabel...
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: STRUCTURE / PREVIEW -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold text-dark mb-0" id="selectedTableTitle">Pilih tabel di panel kiri</h6>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary active" id="btnShowTableData">Isi Data</button>
                                <button type="button" class="btn btn-outline-primary" id="btnShowTableStructure">Struktur Kolom</button>
                            </div>
                        </div>

                        <div id="explorerTableContent">
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-database fa-3x mb-2 d-block text-secondary"></i>
                                Klik salah satu tabel di sebelah kiri untuk melihat data atau strukturnya.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PREVIEW CARD -->
    <div class="ls-card" id="previewSection">
        <div class="ls-card-header">
            <div class="ls-preview-head-left">
                <h5 class="ls-card-title">
                    <i class="fas fa-table"></i> <span id="previewTitleText">Hasil Data Laporan</span>
                </h5>
                <span class="ls-preview-meta" id="previewMetaText">Belum ada data</span>
            </div>
            <div class="ls-export-btns">
                <label class="ls-kop-toggle" id="labelShowKop" title="Tampilkan Kop Perpustakaan pada Hasil dan Export">
                    <input type="checkbox" id="checkShowKop" checked>
                    <span>Kop</span>
                </label>
                <button type="button" class="btn btn-sm btn-success font-weight-bold" id="btnExportExcel" disabled>
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button type="button" class="btn btn-sm btn-danger font-weight-bold" id="btnExportPdf" disabled>
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnRefreshPreview" title="Muat Ulang Kueri Terakhir">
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
                    <p><?= esc($lokasiPerpustakaan ?: 'Laporan Cerdas Sistem Otomasi Perpustakaan') ?> &mdash; Live Preview</p>
                </div>
            </div>

            <div id="previewContainer">
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-magic fa-3x mb-3 d-block text-primary" style="opacity:0.6;"></i>
                    <h6 class="font-weight-bold text-dark">Ketik pertanyaan atau klik salah satu inspirasi di atas</h6>
                    <p class="small text-muted mb-0">AI akan otomatis mengubah pertanyaan Anda menjadi kueri data dan menampilkan hasilnya di sini.</p>
                </div>
            </div>
            <div id="previewPagination"></div>
        </div>
    </div>

    <!-- HIDDEN FORM FOR EXPORTS -->
    <form id="hiddenExportForm" method="POST" style="display:none;" target="_blank">
        <?= csrf_field() ?>
        <input type="hidden" name="sql" id="exportSqlInput">
        <input type="hidden" name="report_title" id="exportTitleInput">
        <input type="hidden" name="kop" id="exportKopInput" value="1">
    </form>
</div>
<?= $this->endSection(); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function() {
    let currentActiveTab = 'ai';
    let currentExecutedSql = '';
    let currentReportTitle = 'Laporan Cerdas AI';
    let cachedTables = [];
    let selectedExplorerTable = '';

    // Switch Tabs
    $('#topReportTabs .ls-tab-btn').on('click', function() {
        $('#topReportTabs .ls-tab-btn').removeClass('active');
        $(this).addClass('active');
        currentActiveTab = $(this).data('tab');

        $('#tabContentAI, #tabContentSQL, #tabContentExplorer').hide();
        if (currentActiveTab === 'ai') {
            $('#tabContentAI').show();
        } else if (currentActiveTab === 'sql') {
            $('#tabContentSQL').show();
        } else if (currentActiveTab === 'explorer') {
            $('#tabContentExplorer').show();
            if (cachedTables.length === 0) {
                loadExplorerTables();
            }
        }
    });

    // Sample prompt pills click
    $('.ls-sample-pill').on('click', function() {
        const query = $(this).data('query');
        $('#naturalQueryInput').val(query);
        $('#btnAskAI').trigger('click');
    });

    $('#btnClearPrompt').on('click', function() {
        $('#naturalQueryInput').val('');
        $('#generatedSqlBlock').hide();
    });

    // Enter in textarea (Ctrl+Enter or Cmd+Enter to submit)
    $('#naturalQueryInput').on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.keyCode === 13) {
            e.preventDefault();
            $('#btnAskAI').trigger('click');
        }
    });

    // Kop toggle
    $('#checkShowKop').on('change', function() {
        const show = $(this).is(':checked');
        $('#kopPreviewBanner').toggle(show);
        $('#exportKopInput').val(show ? '1' : '0');
    });

    // ASK AI BUTTON
    $('#btnAskAI').on('click', function() {
        const query = $('#naturalQueryInput').val().trim();
        if (!query) {
            alert('Silakan ketik pertanyaan terlebih dahulu.');
            $('#naturalQueryInput').focus();
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menganalisis dengan AI...');
        $('#previewContainer').html('<div class="text-center py-5 text-muted"><div class="spinner-border text-primary mb-3"></div><h6 class="font-weight-bold">Kecerdasan Buatan sedang merancang kueri database...</h6><p class="small text-muted">Menyesuaikan dengan skema tabel INLISLite v3.3</p></div>');
        $('#previewMetaText').text('Memproses AI...');

        currentReportTitle = query;
        $('#previewTitleText').text(query.length > 60 ? query.substring(0, 60) + '...' : query);

        $.ajax({
            url: '<?= base_url('api/laporan-ai/natural-to-sql') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ query: query }),
            success: function(res) {
                if (res.status === 'success' && res.sql) {
                    $('#generatedSqlCode').text(res.sql);
                    $('#generatedSqlBlock').slideDown(150);
                    $('#manualSqlInput').val(res.sql);
                    
                    // Execute generated SQL automatically
                    executeSql(res.sql, query);
                } else {
                    $('#previewContainer').html('<div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle mr-1"></i> AI Gagal membuat SQL: ' + escapeHtml(res.message || 'Respon kosong') + '</div>');
                    $('#previewMetaText').text('Gagal');
                }
            },
            error: function(xhr) {
                let msg = 'Koneksi ke Gemini AI gagal.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#previewContainer').html('<div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle mr-1"></i> ' + escapeHtml(msg) + '</div>');
                $('#previewMetaText').text('Error');
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Tanyakan ke AI');
            }
        });
    });

    // Copy SQL Button
    $('#btnCopySql').on('click', function() {
        const sql = $('#generatedSqlCode').text();
        if (!sql) return;
        navigator.clipboard.writeText(sql).then(function() {
            alert('Kueri SQL berhasil disalin ke clipboard.');
        });
    });

    // Edit in SQL tab
    $('#btnEditInSqlTab').on('click', function() {
        const sql = $('#generatedSqlCode').text();
        $('#manualSqlInput').val(sql);
        $('.ls-tab-btn[data-tab="sql"]').trigger('click');
    });

    // MANUAL SQL EXECUTION
    $('#btnExecuteManualSql').on('click', function() {
        const sql = $('#manualSqlInput').val().trim();
        if (!sql) {
            alert('Masukkan kueri SQL terlebih dahulu.');
            return;
        }
        currentReportTitle = 'Laporan Kueri SQL Manual';
        $('#previewTitleText').text('Hasil Kueri SQL Manual');
        executeSql(sql, 'Kueri Manual');
    });

    $('#btnClearManualSql').on('click', function() {
        $('#manualSqlInput').val('');
    });

    function executeSql(sql, titleContext = '') {
        currentExecutedSql = sql;
        $('#previewMetaText').text('Menjalankan kueri...');
        $('#previewContainer').html('<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary mr-1"></div> Mengambil data dari database...</div>');

        $.ajax({
            url: '<?= base_url('api/laporan-ai/execute-query') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ sql: sql }),
            success: function(res) {
                if (res.status === 'success') {
                    renderResultTable(res.data, res.columns);
                    $('#btnExportExcel, #btnExportPdf').prop('disabled', false);
                } else {
                    $('#previewContainer').html('<div class="alert alert-danger mb-0"><b>Gagal mengeksekusi kueri:</b> ' + escapeHtml(res.message || 'Error tidak diketahui') + '</div>');
                    $('#previewMetaText').text('Error SQL');
                    $('#btnExportExcel, #btnExportPdf').prop('disabled', true);
                }
            },
            error: function(xhr) {
                let msg = 'Terjadi kesalahan saat mengeksekusi kueri SQL.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#previewContainer').html('<div class="alert alert-danger mb-0"><b>Error:</b> ' + escapeHtml(msg) + '</div>');
                $('#previewMetaText').text('Error Eksekusi');
                $('#btnExportExcel, #btnExportPdf').prop('disabled', true);
            }
        });
    }

    // ===== PREVIEW PAGINATOR HELPER =====
    function createPreviewPaginator(targetSelector) {
        let currentPage = 1;
        let pageSize = 10;
        let allData = [];
        let onPageRender = null;

        function renderNav(totalRows) {
            if (!allData || allData.length === 0) {
                $(targetSelector).empty();
                return;
            }
            const totalPages = pageSize === 'all' ? 1 : Math.ceil(totalRows / pageSize);
            if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIdx = pageSize === 'all' ? 1 : (currentPage - 1) * pageSize + 1;
            const endIdx = pageSize === 'all' ? totalRows : Math.min(currentPage * pageSize, totalRows);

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

            const html = `
                <div class="ls-pagination-bar">
                    <div class="ls-pg-left">
                        <span class="ls-pg-info">Menampilkan <strong>${startIdx}</strong> - <strong>${endIdx}</strong> dari <strong>${totalRows.toLocaleString('id-ID')}</strong> data</span>
                        <div class="ls-pg-size">
                            <span>Tampilkan:</span>
                            <select class="ls-pg-size-select">
                                <option value="10"${pageSize == 10 ? ' selected' : ''}>10</option>
                                <option value="25"${pageSize == 25 ? ' selected' : ''}>25</option>
                                <option value="50"${pageSize == 50 ? ' selected' : ''}>50</option>
                                <option value="100"${pageSize == 100 ? ' selected' : ''}>100</option>
                                <option value="all"${pageSize === 'all' ? ' selected' : ''}>Semua</option>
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

        $(targetSelector).off('change', '.ls-pg-size-select').on('change', '.ls-pg-size-select', function() {
            const val = $(this).val();
            pageSize = val === 'all' ? 'all' : parseInt(val, 10);
            currentPage = 1;
            apply();
        });

        $(targetSelector).off('click', '.ls-pg-num').on('click', '.ls-pg-num', function() {
            const p = parseInt($(this).data('page'), 10);
            if (p && p !== currentPage) {
                currentPage = p;
                apply();
            }
        });

        $(targetSelector).off('click', '.ls-btn-first').on('click', '.ls-btn-first', function() {
            if (currentPage > 1) {
                currentPage = 1;
                apply();
            }
        });

        $(targetSelector).off('click', '.ls-btn-prev').on('click', '.ls-btn-prev', function() {
            if (currentPage > 1) {
                currentPage--;
                apply();
            }
        });

        $(targetSelector).off('click', '.ls-btn-next').on('click', '.ls-btn-next', function() {
            const totalPages = pageSize === 'all' ? 1 : Math.ceil(allData.length / pageSize);
            if (currentPage < totalPages) {
                currentPage++;
                apply();
            }
        });

        $(targetSelector).off('click', '.ls-btn-last').on('click', '.ls-btn-last', function() {
            const totalPages = pageSize === 'all' ? 1 : Math.ceil(allData.length / pageSize);
            if (currentPage < totalPages) {
                currentPage = totalPages;
                apply();
            }
        });

        function apply() {
            renderNav(allData.length);
            const start = pageSize === 'all' ? 0 : (currentPage - 1) * pageSize;
            const sliced = pageSize === 'all' ? allData : allData.slice(start, start + pageSize);
            if (typeof onPageRender === 'function') {
                onPageRender(sliced, start, allData.length);
            }
        }

        return {
            setData: function(data, resetPage = true) {
                allData = data || [];
                if (resetPage) currentPage = 1;
                apply();
            },
            setRenderer: function(fn) {
                onPageRender = fn;
            },
            clear: function() {
                allData = [];
                $(targetSelector).empty();
            }
        };
    }

    const aiPaginator = createPreviewPaginator('#previewPagination');

    function renderResultTable(data, columns) {
        if (!data || data.length === 0) {
            $('#previewContainer').html('<div class="text-center py-5 text-muted"><i class="fas fa-inbox fa-3x mb-2 d-block"></i>Kueri berhasil dijalankan, namun tidak ada baris data yang ditemukan.</div>');
            $('#previewMetaText').text('0 baris data');
            aiPaginator.clear();
            return;
        }

        const cols = columns && columns.length > 0 ? columns : Object.keys(data[0]);
        $('#previewMetaText').html(`<i class="fas fa-database mr-1"></i> <b>${data.length}</b> baris data`);

        let html = '<div class="ls-table-wrap"><table class="ls-table"><thead><tr><th style="width:48px;" class="text-center">No</th>';
        cols.forEach(c => {
            html += `<th>${escapeHtml(c)}</th>`;
        });
        html += '</tr></thead><tbody id="aiPreviewTbody"></tbody>';
        html += `<tfoot><tr><td></td><td colspan="${cols.length}">TOTAL DATA DITAMPILKAN: ${data.length} Baris</td></tr></tfoot></table></div>`;
        $('#previewContainer').html(html);

        aiPaginator.setRenderer(function(pageRows, startIdx) {
            let bodyHtml = '';
            pageRows.forEach((r, idx) => {
                bodyHtml += `<tr><td class="text-center text-muted font-weight-bold">${startIdx + idx + 1}</td>`;
                cols.forEach(c => {
                    const val = r[c] !== null && r[c] !== undefined ? r[c] : '-';
                    bodyHtml += `<td>${escapeHtml(String(val))}</td>`;
                });
                bodyHtml += '</tr>';
            });
            $('#aiPreviewTbody').html(bodyHtml);
        });
        aiPaginator.setData(data, true);
    }

    // Refresh Preview Button
    $('#btnRefreshPreview').on('click', function() {
        if (currentExecutedSql) {
            executeSql(currentExecutedSql, currentReportTitle);
        } else {
            alert('Belum ada kueri yang dijalankan.');
        }
    });

    // EXPORT EXCEL
    $('#btnExportExcel').on('click', function() {
        if (!currentExecutedSql) {
            alert('Tidak ada data kueri yang dapat diekspor.');
            return;
        }
        $('#exportSqlInput').val(currentExecutedSql);
        $('#exportTitleInput').val(currentReportTitle);
        $('#hiddenExportForm').attr('action', '<?= base_url('laporan-ai/export-excel') ?>').submit();
    });

    // EXPORT PDF
    $('#btnExportPdf').on('click', function() {
        if (!currentExecutedSql) {
            alert('Tidak ada data kueri yang dapat diekspor.');
            return;
        }
        $('#exportSqlInput').val(currentExecutedSql);
        $('#exportTitleInput').val(currentReportTitle);
        $('#hiddenExportForm').attr('action', '<?= base_url('laporan-ai/export-pdf') ?>').submit();
    });

    // ==========================================
    // DATABASE EXPLORER FUNCTIONS
    // ==========================================
    function loadExplorerTables() {
        $('#tableListContainer').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary mr-1"></div> Memuat tabel...</div>');
        $.ajax({
            url: '<?= base_url('api/laporan-ai/tables') ?>',
            method: 'GET',
            success: function(res) {
                if (res.status === 'success' && res.data) {
                    cachedTables = res.data;
                    renderExplorerTablesList(cachedTables);
                } else {
                    $('#tableListContainer').html('<div class="p-3 text-danger small">Gagal memuat daftar tabel.</div>');
                }
            },
            error: function() {
                $('#tableListContainer').html('<div class="p-3 text-danger small">Gagal terhubung ke database.</div>');
            }
        });
    }

    function renderExplorerTablesList(tables) {
        const container = $('#tableListContainer');
        container.empty();
        if (!tables || tables.length === 0) {
            container.html('<div class="p-3 text-muted small">Tidak ada tabel ditemukan.</div>');
            return;
        }

        tables.forEach(t => {
            const item = $(`
                <div class="ls-table-item" data-table="${escapeHtml(t.name)}">
                    <span><i class="fas fa-table mr-1 text-muted"></i> ${escapeHtml(t.name)}</span>
                    <span class="ls-badge-rows">${t.row_count}</span>
                </div>
            `);
            item.on('click', function() {
                $('.ls-table-item').removeClass('active');
                $(this).addClass('active');
                selectedExplorerTable = t.name;
                $('#selectedTableTitle').html(`<i class="fas fa-table mr-1 text-primary"></i> Tabel: <code>${t.name}</code> (${t.row_count} baris)`);
                loadExplorerTableData(t.name, 1);
            });
            container.append(item);
        });
    }

    $('#searchTableInput').on('input', function() {
        const q = $(this).val().toLowerCase().trim();
        if (!q) {
            renderExplorerTablesList(cachedTables);
            return;
        }
        const filtered = cachedTables.filter(t => t.name.toLowerCase().includes(q));
        renderExplorerTablesList(filtered);
    });

    $('#btnShowTableData').on('click', function() {
        $(this).addClass('active');
        $('#btnShowTableStructure').removeClass('active');
        if (selectedExplorerTable) {
            loadExplorerTableData(selectedExplorerTable, 1);
        }
    });

    $('#btnShowTableStructure').on('click', function() {
        $(this).addClass('active');
        $('#btnShowTableData').removeClass('active');
        if (selectedExplorerTable) {
            loadExplorerTableStructure(selectedExplorerTable);
        }
    });

    function loadExplorerTableData(tableName, page = 1) {
        $('#explorerTableContent').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary mr-1"></div> Memuat data tabel...</div>');
        $.ajax({
            url: `<?= base_url('api/laporan-ai/table-data/') ?>${tableName}?page=${page}&limit=50`,
            method: 'GET',
            success: function(res) {
                if (res.status === 'success' && res.data && res.data.length > 0) {
                    const cols = Object.keys(res.data[0]);
                    let html = '<div class="ls-table-wrap" style="max-height:380px;"><table class="ls-table"><thead><tr>';
                    cols.forEach(c => { html += `<th>${escapeHtml(c)}</th>`; });
                    html += '</tr></thead><tbody>';
                    res.data.forEach(r => {
                        html += '<tr>';
                        cols.forEach(c => {
                            const val = r[c] !== null ? r[c] : '-';
                            html += `<td>${escapeHtml(String(val))}</td>`;
                        });
                        html += '</tr>';
                    });
                    html += '</tbody></table></div>';
                    html += `<div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
                        <span>Halaman ${res.pagination.current_page} dari ${res.pagination.total_pages} (Total ${res.pagination.total_rows} baris)</span>
                        <div>
                            <button class="btn btn-xs btn-outline-secondary mr-1" ${page <= 1 ? 'disabled' : ''} onclick="changeExplorerPage(${page - 1})">Prev</button>
                            <button class="btn btn-xs btn-outline-secondary" ${page >= res.pagination.total_pages ? 'disabled' : ''} onclick="changeExplorerPage(${page + 1})">Next</button>
                        </div>
                    </div>`;
                    $('#explorerTableContent').html(html);

                    // Also set current SQL for export
                    currentExecutedSql = `SELECT * FROM \`${tableName}\` LIMIT 500`;
                    currentReportTitle = `Data Tabel ${tableName}`;
                    $('#btnExportExcel, #btnExportPdf').prop('disabled', false);
                } else {
                    $('#explorerTableContent').html('<div class="text-center py-4 text-muted">Tabel ini kosong (0 data).</div>');
                }
            },
            error: function() {
                $('#explorerTableContent').html('<div class="text-danger small py-3">Gagal memuat isi data tabel.</div>');
            }
        });
    }

    window.changeExplorerPage = function(page) {
        if (selectedExplorerTable) {
            loadExplorerTableData(selectedExplorerTable, page);
        }
    };

    function loadExplorerTableStructure(tableName) {
        $('#explorerTableContent').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary mr-1"></div> Memuat struktur kolom...</div>');
        $.ajax({
            url: `<?= base_url('api/laporan-ai/table-structure/') ?>${tableName}`,
            method: 'GET',
            success: function(res) {
                if (res.status === 'success' && res.data) {
                    let html = '<div class="ls-table-wrap" style="max-height:380px;"><table class="ls-table"><thead><tr>';
                    html += '<th>Nama Kolom (Field)</th><th>Tipe Data (Type)</th><th>Null</th><th>Key</th><th>Default</th>';
                    html += '</tr></thead><tbody>';
                    res.data.forEach(col => {
                        const isPri = col.Key === 'PRI';
                        html += `<tr>
                            <td class="font-weight-bold">${escapeHtml(col.Field)}</td>
                            <td><code>${escapeHtml(col.Type)}</code></td>
                            <td>${col.Null}</td>
                            <td>${isPri ? '<span class="badge badge-warning">PRIMARY</span>' : (col.Key || '-')}</td>
                            <td>${col.Default !== null ? escapeHtml(col.Default) : '<em>null</em>'}</td>
                        </tr>`;
                    });
                    html += '</tbody></table></div>';
                    $('#explorerTableContent').html(html);
                }
            },
            error: function() {
                $('#explorerTableContent').html('<div class="text-danger small py-3">Gagal memuat struktur kolom.</div>');
            }
        });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
</script>
<?= $this->endSection(); ?>