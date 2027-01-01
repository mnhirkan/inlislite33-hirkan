<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<style>
    /* Modern Baca di Tempat 2.0 Theme */
    :root {
        --bdt-primary: #ea580c;
        --bdt-primary-dark: #c2410c;
        --bdt-primary-light: #fff7ed;
        --bdt-primary-border: #fed7aa;
        --bdt-orange-gradient: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        --bdt-orange-hover: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        --bdt-navy: #0f172a;
        --bdt-navy-subtle: #1e293b;
        --bdt-slate: #64748b;
        --bdt-card-bg: #ffffff;
        --bdt-border: #e2e8f0;
        --bdt-radius: 14px;
        --bdt-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
        --bdt-shadow-lg: 0 10px 25px -3px rgba(15, 23, 42, 0.08), 0 4px 10px -2px rgba(15, 23, 42, 0.04);
    }

    .bdt-container {
        max-width: 1220px;
        margin: 0 auto;
        padding: 108px 20px 60px;
    }

    @media (max-width: 768px) {
        .bdt-container {
            padding: 92px 14px 80px;
        }
    }

    /* Top Header Bar */
    .bdt-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        border-radius: var(--bdt-radius);
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: var(--bdt-shadow-lg);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        position: relative;
        overflow: hidden;
    }

    .bdt-header::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(234, 88, 12, 0.28) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .bdt-header-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .bdt-header-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: rgba(234, 88, 12, 0.2);
        border: 1px solid rgba(234, 88, 12, 0.4);
        color: #fb923c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .bdt-header-meta h1 {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 700;
        letter-spacing: -0.3px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bdt-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 9999px;
        background: rgba(234, 88, 12, 0.22);
        color: #fdba74;
        border: 1px solid rgba(234, 88, 12, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bdt-header-meta p {
        margin: 5px 0 0;
        font-size: 0.88rem;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bdt-header-meta p span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .bdt-header-right {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .bdt-stat-chip {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        padding: 10px 18px;
        text-align: right;
    }

    .bdt-stat-chip .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #f97316;
        line-height: 1;
        font-family: 'JetBrains Mono', Consolas, monospace;
    }

    .bdt-stat-chip .stat-label {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 3px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .bdt-sound-btn {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.06);
        color: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 1.05rem;
    }

    .bdt-sound-btn:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #fb923c;
    }

    .bdt-sound-btn.muted {
        color: #64748b;
    }

    /* 2-Column Split Grid */
    .bdt-grid {
        display: grid;
        grid-template-columns: 1.05fr 1.35fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 991px) {
        .bdt-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Cards */
    .bdt-card {
        background: var(--bdt-card-bg);
        border: 1px solid var(--bdt-border);
        border-radius: var(--bdt-radius);
        box-shadow: var(--bdt-shadow);
        overflow: hidden;
        margin-bottom: 22px;
        transition: box-shadow 0.2s ease;
    }

    .bdt-card:hover {
        box-shadow: var(--bdt-shadow-lg);
    }

    .bdt-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--bdt-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }

    .bdt-card-header h2 {
        margin: 0;
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--bdt-navy);
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .bdt-card-header h2 i {
        color: var(--bdt-primary);
        font-size: 1.1rem;
    }

    .bdt-card-body {
        padding: 22px;
    }

    /* Scanner Active Pulse Pill */
    .bdt-scanner-pulse {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.73rem;
        font-weight: 600;
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ea580c;
        box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.7);
        animation: pulseEffect 1.8s infinite;
    }

    @keyframes pulseEffect {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(234, 88, 12, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0); }
    }

    /* Input Box */
    .bdt-input-wrap {
        position: relative;
        margin-bottom: 12px;
    }

    .bdt-input-group {
        display: flex;
        gap: 10px;
    }

    .bdt-barcode-input {
        flex: 1;
        min-height: 54px;
        padding: 12px 18px;
        font-family: 'JetBrains Mono', Consolas, 'SF Mono', monospace;
        font-size: 1.15rem;
        font-weight: 700;
        letter-spacing: 1.2px;
        color: var(--bdt-navy);
        background: #f8fafc;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        outline: none;
        transition: all 0.2s ease;
    }

    .bdt-barcode-input:focus {
        background: #ffffff;
        border-color: var(--bdt-primary);
        box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.15);
    }

    .bdt-barcode-input::placeholder {
        font-family: 'Inter', sans-serif;
        font-size: 0.92rem;
        font-weight: 400;
        letter-spacing: 0;
        color: #94a3b8;
    }

    .bdt-submit-btn {
        min-height: 54px;
        padding: 0 22px;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.28);
    }

    .bdt-submit-btn:hover {
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(234, 88, 12, 0.38);
    }

    .bdt-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .bdt-input-hint {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.78rem;
        color: var(--bdt-slate);
        margin-top: 6px;
        padding: 0 4px;
    }

    .bdt-status-box {
        margin-top: 14px;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s ease;
    }

    .bdt-status-info {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .bdt-status-success {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .bdt-status-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Live Preview Book Card */
    .bdt-preview-card {
        background: #ffffff;
        border: 1px solid var(--bdt-border);
        border-radius: var(--bdt-radius);
        overflow: hidden;
        box-shadow: var(--bdt-shadow);
    }

    .bdt-preview-empty {
        padding: 36px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .bdt-preview-empty i {
        font-size: 2.6rem;
        color: #cbd5e1;
        margin-bottom: 12px;
        display: block;
    }

    .bdt-preview-active {
        padding: 22px;
        background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
        border-top: 3px solid #ea580c;
        animation: slideInUp 0.3s ease-out;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bdt-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .bdt-badge-success {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #10b981;
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
    }

    .bdt-preview-time {
        font-size: 0.78rem;
        color: #64748b;
        font-family: 'JetBrains Mono', Consolas, monospace;
    }

    .bdt-preview-title {
        font-size: 1.08rem;
        font-weight: 700;
        color: var(--bdt-navy);
        line-height: 1.4;
        margin-bottom: 14px;
    }

    .bdt-preview-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }

    .bdt-preview-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
    }

    .bdt-preview-chip .chip-label {
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 2px;
    }

    .bdt-preview-chip .chip-val {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--bdt-navy);
        font-family: 'JetBrains Mono', Consolas, monospace;
    }

    .bdt-reset-btn {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #475569;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .bdt-reset-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* Right Column: Feed / List */
    .bdt-filter-bar {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .bdt-search-input {
        width: 100%;
        max-width: 220px;
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.82rem;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .bdt-search-input:focus {
        border-color: var(--bdt-primary);
    }

    .bdt-refresh-btn {
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .bdt-refresh-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* Table Styling */
    .bdt-table-wrap {
        overflow-x: auto;
        max-height: 560px;
        overflow-y: auto;
    }

    .bdt-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.86rem;
    }

    .bdt-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid var(--bdt-border);
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .bdt-table td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--bdt-border);
        color: var(--bdt-navy);
        vertical-align: middle;
        background: #ffffff;
    }

    .bdt-table tr:hover td {
        background: #f8fafc;
    }

    .bdt-table tr.new-row td {
        background: #fff7ed !important;
        transition: background 1.5s ease;
    }

    .bdt-idx-badge {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
    }

    .bdt-time-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: 'JetBrains Mono', Consolas, monospace;
        font-size: 0.78rem;
        color: #64748b;
        background: #f8fafc;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    .bdt-barcode-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: 'JetBrains Mono', Consolas, monospace;
        font-size: 0.76rem;
        font-weight: 600;
        color: #0369a1;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        padding: 2px 7px;
        border-radius: 5px;
    }

    .bdt-callnum-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: 'JetBrains Mono', Consolas, monospace;
        font-size: 0.76rem;
        font-weight: 600;
        color: #7c2d12;
        background: #fff7ed;
        border: 1px solid #ffedd5;
        padding: 2px 7px;
        border-radius: 5px;
    }

    .bdt-book-title {
        font-weight: 600;
        color: #0f172a;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .bdt-empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #94a3b8;
    }

    .bdt-empty-state i {
        font-size: 2.8rem;
        color: #cbd5e1;
        margin-bottom: 10px;
        display: block;
    }
</style>

<div class="bdt-container">
    <!-- Header Hero Banner -->
    <div class="bdt-header">
        <div class="bdt-header-left">
            <div class="bdt-header-icon">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>
            <div class="bdt-header-meta">
                <h1>
                    Baca di Tempat
                    <span class="bdt-badge-pill"><i class="fa-solid fa-circle-dot"></i> Kiosk Mandiri</span>
                </h1>
                <p>
                    <span><i class="fa-solid fa-location-dot"></i> <?= esc($locationName ?? 'Ruang Baca Perpustakaan') ?></span>
                    <span>•</span>
                    <span><i class="fa-regular fa-calendar-days"></i> <?= date('d M Y') ?></span>
                    <span>•</span>
                    <span><i class="fa-regular fa-clock"></i> <span id="headerLiveClock"><?= date('H:i') ?> WIB</span></span>
                </p>
            </div>
        </div>

        <div class="bdt-header-right">
            <div class="bdt-stat-chip">
                <div class="stat-number" id="headerTotalCounter"><?= count($todayData ?? []) ?></div>
                <div class="stat-label">Buku Hari Ini</div>
            </div>
            <button type="button" class="bdt-sound-btn" id="soundToggleBtn" title="Suara Beep: Aktif">
                <i class="fa-solid fa-volume-high"></i>
            </button>
        </div>
    </div>

    <!-- 2-Column Split Layout -->
    <div class="bdt-grid">
        <!-- Kolom Kiri: Scanner Box & Preview Terakhir -->
        <div>
            <!-- Box 1: Scanner Input -->
            <div class="bdt-card" id="scannerCard">
                <div class="bdt-card-header">
                    <h2><i class="fa-solid fa-barcode"></i> Scan Koleksi Buku</h2>
                    <div class="bdt-scanner-pulse">
                        <span class="pulse-dot"></span> Scanner Aktif
                    </div>
                </div>
                <div class="bdt-card-body">
                    <div class="bdt-input-wrap">
                        <div class="bdt-input-group">
                            <input type="text" 
                                   class="bdt-barcode-input" 
                                   id="bookBarcode" 
                                   placeholder="Scan atau ketik barcode..." 
                                   autofocus 
                                   autocomplete="off">
                            <button type="button" 
                                    class="bdt-submit-btn" 
                                    id="addBookBtn" 
                                    title="Catat Buku (Tekan Enter)">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        <div class="bdt-input-hint">
                            <span><i class="fa-solid fa-keyboard"></i> Tekan <strong>[Enter]</strong> untuk mencatat</span>
                            <span>Mendukung scanner fisik & copy-paste</span>
                        </div>
                    </div>

                    <div class="bdt-status-box bdt-status-info" id="statusMessage">
                        <i class="fa-solid fa-circle-info"></i> Silakan scan atau ketik barcode buku yang dibaca
                    </div>
                </div>
            </div>

            <!-- Box 2: Kartu Pratinjau Buku Terakhir (Live Preview) -->
            <div class="bdt-card">
                <div class="bdt-card-header">
                    <h2><i class="fa-solid fa-clock-rotate-left"></i> Buku Terakhir Dicatat</h2>
                    <span id="previewTag" class="bdt-badge-pill" style="display:none;">Tercatat</span>
                </div>
                <div id="previewCardBody">
                    <?php if (!empty($todayData) && isset($todayData[0])) : 
                        $latest = $todayData[0];
                    ?>
                        <div class="bdt-preview-active" id="livePreviewContainer">
                            <div class="bdt-preview-header">
                                <span class="bdt-badge-success">
                                    <i class="fa-solid fa-check"></i> Berhasil Dicatat
                                </span>
                                <span class="bdt-preview-time" id="previewTime">
                                    <?= date('H:i', strtotime($latest['CreateDate'])) ?> WIB
                                </span>
                            </div>
                            <div class="bdt-preview-title" id="previewTitle">
                                <?= esc($latest['JudulBuku'] ?? 'Tanpa Judul') ?>
                            </div>
                            <div class="bdt-preview-grid">
                                <div class="bdt-preview-chip">
                                    <div class="chip-label">Nomor Barcode</div>
                                    <div class="chip-val" id="previewBarcode"><?= esc($latest['Barcode'] ?? '-') ?></div>
                                </div>
                                <div class="bdt-preview-chip">
                                    <div class="chip-label">Nomor Panggil</div>
                                    <div class="chip-val" id="previewCallNumber"><?= esc($latest['CallNumber'] ?? '-') ?></div>
                                </div>
                            </div>
                            <button type="button" class="bdt-reset-btn" id="resetInputBtn">
                                <i class="fa-solid fa-rotate-left"></i> Siap Scan Buku Berikutnya (Esc)
                            </button>
                        </div>
                    <?php else : ?>
                        <div class="bdt-preview-empty" id="emptyPreviewNotice">
                            <i class="fa-solid fa-book"></i>
                            <div>Belum ada buku yang discan pada sesi hari ini</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Live Feed / Riwayat Koleksi Hari Ini -->
        <div>
            <div class="bdt-card">
                <div class="bdt-card-header">
                    <h2>
                        <i class="fa-solid fa-list-check"></i> 
                        Koleksi Dimanfaatkan Hari Ini
                    </h2>
                    <div class="bdt-filter-bar">
                        <input type="text" 
                               class="bdt-search-input" 
                               id="tableSearch" 
                               placeholder="Cari buku / barcode..." 
                               autocomplete="off">
                        <button type="button" class="bdt-refresh-btn" id="refreshDataBtn" title="Segarkan Data">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </button>
                    </div>
                </div>

                <div class="bdt-table-wrap">
                    <table class="bdt-table">
                        <thead>
                            <tr>
                                <th style="width: 44px; text-align: center;">#</th>
                                <th style="width: 90px;">Waktu</th>
                                <th>Informasi Koleksi Buku</th>
                                <th style="width: 140px;">No. Panggil</th>
                            </tr>
                        </thead>
                        <tbody id="dataTableBody">
                            <tr>
                                <td colspan="4">
                                    <div class="bdt-empty-state">
                                        <i class="fa-solid fa-inbox"></i>
                                        <div>Memuat data koleksi...</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    let isSubmitting = false;
    let lastKeyTime = 0;
    let fastCharsCount = 0;
    let scannerTimer = null;
    let soundEnabled = true;
    let allBooksData = [];

    // Synthesized POS Beep (Web Audio API)
    function playSuccessBeep() {
        if (!soundEnabled) return;
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime); // Nada A5
            osc.frequency.exponentialRampToValueAtTime(1320, ctx.currentTime + 0.1); // Naik ke E6

            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.14);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start();
            osc.stop(ctx.currentTime + 0.14);
        } catch(e) {}
    }

    function playErrorBeep() {
        if (!soundEnabled) return;
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(220, ctx.currentTime); // Nada rendah peringatan

            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.2);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start();
            osc.stop(ctx.currentTime + 0.2);
        } catch(e) {}
    }

    // Status Message Helper
    function updateStatus(message, type) {
        const el = document.getElementById('statusMessage');
        if (!el) return;
        el.className = 'bdt-status-box bdt-status-' + (type === 'success' ? 'success' : type === 'error' ? 'error' : 'info');
        
        let iconHtml = '<i class="fa-solid fa-circle-info"></i> ';
        if (type === 'success') iconHtml = '<i class="fa-solid fa-circle-check"></i> ';
        if (type === 'error') iconHtml = '<i class="fa-solid fa-circle-exclamation"></i> ';

        el.innerHTML = iconHtml + ' ' + message;
    }

    // CSRF Token Helper
    function getCsrfData() {
        let token = '<?= csrf_token() ?>';
        let hash = '<?= csrf_hash() ?>';
        if (typeof csrf_hash === 'function') {
            hash = csrf_hash();
        } else if (window.csrfHash) {
            hash = window.csrfHash;
        } else {
            const m = document.cookie.match(new RegExp('(^|; )' + token + '=([^;]+)'));
            if (m) hash = decodeURIComponent(m[2]);
        }
        return { token: token, hash: hash };
    }

    // Render Live Preview Card
    function updatePreviewCard(book) {
        if (!book) return;
        const container = document.getElementById('previewCardBody');
        if (!container) return;

        const timeStr = book.time || new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';

        container.innerHTML = `
            <div class="bdt-preview-active" id="livePreviewContainer">
                <div class="bdt-preview-header">
                    <span class="bdt-badge-success">
                        <i class="fa-solid fa-check"></i> Berhasil Dicatat
                    </span>
                    <span class="bdt-preview-time">
                        ${timeStr}
                    </span>
                </div>
                <div class="bdt-preview-title">
                    ${escapeHtml(book.title || 'Tanpa Judul')}
                </div>
                <div class="bdt-preview-grid">
                    <div class="bdt-preview-chip">
                        <div class="chip-label">Nomor Barcode</div>
                        <div class="chip-val">${escapeHtml(book.barcode || '-')}</div>
                    </div>
                    <div class="bdt-preview-chip">
                        <div class="chip-label">Nomor Panggil</div>
                        <div class="chip-val">${escapeHtml(book.callnumber || '-')}</div>
                    </div>
                </div>
                <button type="button" class="bdt-reset-btn" onclick="resetForm()">
                    <i class="fa-solid fa-rotate-left"></i> Siap Scan Buku Berikutnya (Esc)
                </button>
            </div>
        `;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Submit Barcode
    function submitBarcode() {
        if (isSubmitting) return;

        const input = $('#bookBarcode');
        const barcode = input.val().trim();

        if (!barcode) {
            updateStatus('Silakan scan atau ketik barcode buku terlebih dahulu', 'error');
            input.focus();
            return;
        }

        isSubmitting = true;
        const btn = $('#addBookBtn');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
        updateStatus('Memproses pencatatan koleksi...', 'info');

        const csrf = getCsrfData();
        const postData = { barcode: barcode };
        if (csrf.token && csrf.hash) {
            postData[csrf.token] = csrf.hash;
        }

        $.ajax({
            url: '<?= base_url('baca-ditempat/addByBarcode') ?>',
            method: 'POST',
            data: postData,
            headers: csrf.hash ? { 'X-CSRF-TOKEN': csrf.hash } : {},
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    playSuccessBeep();
                    updateStatus(res.message || 'Buku berhasil dicatat sebagai dibaca di tempat!', 'success');
                    
                    if (res.book) {
                        updatePreviewCard(res.book);
                    }
                    
                    input.val('').focus();
                    loadTodayData(true);
                } else {
                    playErrorBeep();
                    updateStatus(res.message || 'Barcode buku tidak ditemukan', 'error');
                    // Pertahankan teks yang diketik agar terlihat jelas typo/kesalahannya
                    input.focus().select();
                }
            },
            error: function(xhr) {
                playErrorBeep();
                let msg = 'Kesalahan saat menyimpan data ke server';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                updateStatus(msg, 'error');
                input.focus().select();
            },
            complete: function() {
                isSubmitting = false;
                btn.prop('disabled', false).html('<i class="fa-solid fa-plus"></i>');
            }
        });
    }

    // Load Data
    function loadTodayData(isNewScan = false) {
        $.ajax({
            url: '<?= base_url('baca-ditempat/getTodayData') ?>',
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    allBooksData = res.data || [];
                    renderDataTable(allBooksData, isNewScan);
                    $('#headerTotalCounter').text(allBooksData.length);

                    // Update pratinjau pertama jika ada dan belum terisi
                    if (allBooksData.length > 0 && isNewScan) {
                        const topBook = allBooksData[0];
                        updatePreviewCard({
                            barcode: topBook.Barcode,
                            title: topBook.JudulBuku,
                            callnumber: topBook.CallNumber,
                            time: new Date(topBook.CreateDate).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
                        });
                    }
                }
            }
        });
    }

    // Render Table
    function renderDataTable(data, highlightFirst = false) {
        const tbody = $('#dataTableBody');
        tbody.empty();

        if (!data || data.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="4">
                        <div class="bdt-empty-state">
                            <i class="fa-solid fa-inbox"></i>
                            <div>Belum ada data baca di tempat hari ini</div>
                        </div>
                    </td>
                </tr>
            `);
            return;
        }

        data.forEach((item, index) => {
            const timeStr = item.CreateDate 
                ? new Date(item.CreateDate).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                : '-';
            const isFirst = highlightFirst && index === 0;

            tbody.append(`
                <tr class="${isFirst ? 'new-row' : ''}">
                    <td style="text-align: center;">
                        <span class="bdt-idx-badge">${index + 1}</span>
                    </td>
                    <td>
                        <span class="bdt-time-chip">
                            <i class="fa-regular fa-clock"></i> ${timeStr}
                        </span>
                    </td>
                    <td>
                        <div class="bdt-book-title" title="${escapeHtml(item.JudulBuku || '-')}">
                            ${escapeHtml(item.JudulBuku || 'Tanpa Judul')}
                        </div>
                        <div style="margin-top: 4px;">
                            <span class="bdt-barcode-pill">
                                <i class="fa-solid fa-barcode"></i> ${escapeHtml(item.Barcode || '-')}
                            </span>
                        </div>
                    </td>
                    <td>
                        <span class="bdt-callnum-pill">
                            <i class="fa-solid fa-bookmark"></i> ${escapeHtml(item.CallNumber || '-')}
                        </span>
                    </td>
                </tr>
            `);
        });
    }

    // Reset Form
    function resetForm() {
        clearTimeout(scannerTimer);
        fastCharsCount = 0;
        $('#bookBarcode').val('').focus();
        updateStatus('Silakan scan atau ketik barcode buku yang dibaca', 'info');
    }

    // Live Clock in Header
    function updateLiveClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
        const el = document.getElementById('headerLiveClock');
        if (el) el.innerText = timeStr;
    }

    $(document).ready(function() {
        loadTodayData();
        setInterval(updateLiveClock, 1000);

        const barcodeInput = $('#bookBarcode');
        barcodeInput.focus();

        // 1. Enter keypress / keydown
        barcodeInput.on('keydown', function(e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                clearTimeout(scannerTimer);
                fastCharsCount = 0;
                submitBarcode();
                return;
            }

            if (e.key === 'Escape' || e.keyCode === 27) {
                resetForm();
                return;
            }

            // Hitung interval ketik untuk deteksi scanner fisik
            const now = Date.now();
            const diff = now - lastKeyTime;
            lastKeyTime = now;
            if (diff < 50) {
                fastCharsCount++;
            } else {
                fastCharsCount = 0;
            }
        });

        // 2. Input event (Hanya auto-submit untuk hardware scanner tanpa Enter)
        barcodeInput.on('input', function() {
            clearTimeout(scannerTimer);
            const val = $(this).val().trim();
            if (fastCharsCount >= 4 && val.length >= 5) {
                scannerTimer = setTimeout(function() {
                    submitBarcode();
                }, 150);
            }
        });

        // 3. Paste event
        barcodeInput.on('paste', function() {
            setTimeout(function() {
                const val = barcodeInput.val().trim();
                if (val.length >= 5) {
                    submitBarcode();
                }
            }, 100);
        });

        // 4. Submit button click
        $('#addBookBtn').on('click', function(e) {
            e.preventDefault();
            clearTimeout(scannerTimer);
            submitBarcode();
        });

        // 5. Sound toggle
        $('#soundToggleBtn').on('click', function() {
            soundEnabled = !soundEnabled;
            if (soundEnabled) {
                $(this).removeClass('muted').attr('title', 'Suara Beep: Aktif').html('<i class="fa-solid fa-volume-high"></i>');
                playSuccessBeep();
            } else {
                $(this).addClass('muted').attr('title', 'Suara Beep: Nonaktif').html('<i class="fa-solid fa-volume-xmark"></i>');
            }
        });

        // 6. Reset buttons
        $('#resetInputBtn').on('click', resetForm);
        $('#refreshDataBtn').on('click', function() {
            const icon = $(this).find('i');
            icon.addClass('fa-spin');
            loadTodayData();
            setTimeout(() => icon.removeClass('fa-spin'), 600);
        });

        // 7. Client-side Search / Filter
        $('#tableSearch').on('input', function() {
            const q = $(this).val().toLowerCase().trim();
            if (!q) {
                renderDataTable(allBooksData);
                return;
            }
            const filtered = allBooksData.filter(item => {
                const title = (item.JudulBuku || '').toLowerCase();
                const barcode = (item.Barcode || '').toLowerCase();
                const callnum = (item.CallNumber || '').toLowerCase();
                return title.includes(q) || barcode.includes(q) || callnum.includes(q);
            });
            renderDataTable(filtered);
        });

        // 8. Auto-refocus scanner card
        $('#scannerCard').on('click', function(e) {
            if (e.target.id !== 'bookBarcode' && !isSubmitting) {
                barcodeInput.focus();
            }
        });

        // 9. Periodic refresh (every 30 seconds)
        setInterval(function() {
            if (!$('#tableSearch').val().trim()) {
                loadTodayData();
            }
        }, 30000);
    });
</script>
<?= $this->endSection('script') ?>