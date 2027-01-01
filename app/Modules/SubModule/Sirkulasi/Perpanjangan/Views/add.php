<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style'); ?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --blue-900: #0f2356;
        --blue-800: #1B3878;
        --blue-500: #2d65d4;
        --blue-200: #bdd0f5;
        --blue-100: #dde8fb;
        --blue-50:  #eef3fd;
        --teal-600: #0d8a6a;
        --teal-500: #1fba74;
        --teal-100: #edfaf4;
        --warn-600: #a16207;
        --warn-100: #fefce8;
        --danger:   #e8394d;
        --gray-800: #1e2433;
        --gray-500: #6b7489;
        --gray-300: #d1d7e4;
        --gray-100: #f4f6fb;
        --white:    #ffffff;
        --radius-xl: 20px;
        --radius-lg: 14px;
        --radius-md: 10px;
        --shadow-card: 0 4px 24px rgba(27,56,120,0.10), 0 1px 4px rgba(27,56,120,0.06);
        --shadow-btn:  0 4px 14px rgba(27,56,120,0.30);
    }

    body { font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; }

    /* ── Inner card ── */
    .pm-inner-card {
        background: white; border-radius: var(--radius-xl);
        box-shadow: var(--shadow-card); overflow: hidden; margin-bottom: 18px;
    }
    .pm-inner-header {
        background: #e2e8f0;
        padding: 16px 24px; display: flex; align-items: center; gap: 10px;
    }
    .pm-inner-header.teal {
        background: #064e3b;
    }
    .pm-inner-header .h-icon {
        width: 36px; height: 36px; background: rgba(255,255,255,.15);
        border-radius: 9px; display: flex; align-items: center; justify-content: center;
    }
    .pm-inner-header .h-icon i { color: white; font-size: 16px; }
    .pm-inner-header h5 { color: white; font-size: 16px; font-weight: 700; margin: 0; }
    .pm-inner-body { padding: 26px 24px; }

    /* ── Scan center ── */
    .scan-center { text-align: center; padding: 4px 0 20px; }
    .scan-circle {
        width: 70px; height: 70px; border-radius: 50%;
        background: #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px;
    }
    .scan-circle i { font-size: 28px; color: var(--blue-800); }
    .scan-center h6 { font-size: 16px; font-weight: 700; color: var(--blue-900); margin-bottom: 5px; }
    .scan-center p  { color: var(--gray-500); font-size: 14px; }

    /* ── Input ── */
    .pm-input-wrap { position: relative; display: flex; align-items: center; margin-bottom: 18px; }
    .pm-input-wrap .input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--blue-500); font-size: 16px; pointer-events: none; z-index: 1;
    }
    .pm-input {
        flex: 1; min-width: 0; padding: 14px 18px 14px 46px;
        border: 2px solid var(--gray-300); border-radius: var(--radius-lg);
        border-top-right-radius: 0; border-bottom-right-radius: 0;
        border-right: none;
        font-size: 18px; font-weight: 700; letter-spacing: 2px;
        color: var(--blue-900); background: var(--gray-100);
        font-family: 'Plus Jakarta Sans', monospace;
        transition: all .25s; outline: none;
    }
    .pm-btn-scan {
        background: white; border: 2px solid var(--blue-500); color: var(--blue-500);
        width: 54px; height: 54px; border-radius: 0 var(--radius-lg) var(--radius-lg) 0;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all .2s; font-size: 20px;
        flex-shrink: 0;
    }
    .pm-btn-scan:hover { background: var(--blue-50); border-color: var(--blue-800); color: var(--blue-800); }

    /* ── Scanner Modal ── */
    .scan-modal {
        position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,0.8); backdrop-filter: blur(8px);
        display: none; align-items: center; justify-content: center;
        padding: 20px;
    }
    .scan-modal.active { display: flex; }
    .scan-container {
        background: white; width: 100%; max-width: 500px;
        border-radius: var(--radius-xl); overflow: hidden;
        position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }
    .scan-header {
        background: var(--blue-900); color: white; padding: 16px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .scan-header h6 { margin: 0; font-size: 16px; font-weight: 700; }
    .scan-close { cursor: pointer; font-size: 20px; }
    #reader { width: 100%; position: relative; }
    .pm-input::placeholder { letter-spacing: 0; font-weight: 400; color: var(--gray-500); font-size: 14px; }
    .pm-input:focus {
        border-color: var(--blue-500); background: white;
        box-shadow: 0 0 0 4px rgba(45,101,212,.12);
    }

    /* ── Buttons ── */
    .pm-btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 12px 24px; border-radius: 50px;
        font-size: 14px; font-weight: 700; font-family: inherit;
        cursor: pointer; border: none; transition: all .2s; text-decoration: none;
    }
    .pm-btn-primary {
        background: #e2e8f0;
        color: white; box-shadow: var(--shadow-btn);
    }
    .pm-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(27,56,120,.35); color: white; }
    .pm-btn-teal {
        background: #064e3b;
        color: white; box-shadow: 0 4px 14px rgba(13,138,106,.35);
    }
    .pm-btn-teal:hover { transform: translateY(-2px); color: white; }
    .pm-btn-ghost {
        background: var(--blue-50); color: var(--blue-800);
        border: 2px solid var(--blue-200);
    }
    .pm-btn-ghost:hover { background: var(--blue-100); color: var(--blue-800); }
    .pm-btn-outline-sm {
        background: transparent; color: var(--blue-800);
        border: 1.5px solid var(--blue-200);
        padding: 7px 14px; font-size: 13px; border-radius: 8px;
        display: inline-flex; align-items: center; gap: 5px; font-weight: 600;
    }
    .pm-btn-outline-sm:hover { background: var(--blue-50); color: var(--blue-800); }

    /* ── Alerts ── */
    .pm-alert {
        border-radius: var(--radius-md); padding: 13px 16px;
        display: flex; align-items: flex-start; gap: 10px;
        font-size: 14px; font-weight: 500; margin-bottom: 14px; border: none;
    }
    .pm-alert i { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
    .pm-alert-danger  { background: #fef1f2; color: var(--danger); }
    .pm-alert-success { background: var(--teal-100); color: var(--teal-600); border: 1px solid #a7f3d0; }
    .pm-alert-warn    { background: var(--warn-100); color: var(--warn-600); border: 1px solid #fde68a; }

    /* ── Book info box ── */
    .book-info-box {
        background: var(--gray-100); border-radius: var(--radius-lg);
        padding: 20px; border-left: 4px solid var(--teal-500);
        margin-bottom: 16px;
    }
    .book-info-box h6 {
        font-size: 14px; font-weight: 700; color: var(--blue-900);
        margin-bottom: 12px; display: flex; align-items: center; gap: 7px;
    }

    /* ── Book item row ── */
    .book-extend-item {
        background: white; border-radius: var(--radius-lg);
        border: 1.5px solid var(--gray-300); padding: 16px 18px;
        margin-bottom: 10px; transition: border-color .2s;
    }
    .book-extend-item:hover { border-color: var(--blue-200); }
    .book-extend-item.selected { border-color: var(--teal-500); background: var(--teal-100); }

    .bei-top {
        display: flex; align-items: flex-start; gap: 12px; margin-bottom: 10px;
    }
    .bei-checkbox-wrap {
        padding-top: 2px; flex-shrink: 0;
    }
    .bei-checkbox {
        width: 20px; height: 20px; accent-color: var(--teal-500); cursor: pointer;
    }
    .bei-title { font-size: 14px; font-weight: 700; color: var(--blue-900); margin-bottom: 3px; }
    .bei-author { font-size: 12px; color: var(--gray-500); margin-bottom: 4px; }
    .bei-barcode { font-size: 12px; color: var(--gray-500); }

    /* ── Due date info ── */
    .due-row {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        padding-top: 10px; border-top: 1px dashed var(--gray-300);
        font-size: 13px;
    }
    .due-label { color: var(--gray-500); font-weight: 600; min-width: 90px; }
    .due-val   { color: var(--gray-800); font-weight: 700; }
    .due-arrow { color: var(--gray-300); font-size: 16px; }
    .due-new   { color: var(--teal-600); font-weight: 800; }
    .due-new.warn { color: var(--warn-600); }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 50px;
        font-size: 11px; font-weight: 700;
    }
    .status-onloan  { background: var(--blue-50); color: var(--blue-800); }
    .status-overdue { background: #fef1f2; color: var(--danger); }
    .extend-badge {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--warn-100); color: var(--warn-600);
        padding: 2px 9px; border-radius: 50px; font-size: 11px; font-weight: 700;
    }

    /* ── Summary bar ── */
    .summary-bar {
        background: #f0fdf4;
        border: 1.5px solid #a7f3d0; border-radius: var(--radius-lg);
        padding: 16px 20px; display: flex; align-items: center;
        justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-top: 16px;
    }
    .summary-bar h6 { font-size: 14px; font-weight: 700; color: var(--teal-600); margin: 0 0 3px; }
    .summary-bar p  { font-size: 12px; color: var(--gray-500); margin: 0; }

    /* ── Loading ── */
    .pm-loading { text-align: center; padding: 24px; }
    .pm-loading i { font-size: 28px; color: var(--blue-500); animation: spin 1s linear infinite; }
    .pm-loading p  { color: var(--gray-500); font-size: 14px; margin-top: 10px; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

    /* ── Divider ── */
    .pm-divider { border: none; border-top: 2px dashed var(--gray-300); margin: 20px 0; }
    .pm-divider-top { border-top: 1px dashed var(--gray-300); margin-top: 14px; padding-top: 14px; }

    /* ── History ── */
    .history-header {
        display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;
    }
    .history-header h6 { font-size: 15px; font-weight: 700; color: var(--blue-900); margin: 0; }
    .history-item {
        background: var(--gray-100); border-radius: var(--radius-md);
        padding: 14px 16px; margin-bottom: 9px;
        border-left: 4px solid var(--teal-500);
        display: flex; align-items: flex-start; justify-content: space-between; gap: 14px;
    }
    .history-item .hi-title  { font-size: 14px; font-weight: 700; color: var(--blue-900); margin-bottom: 3px; }
    .history-item .hi-author { font-size: 12px; color: var(--gray-500); margin-bottom: 3px; }
    .history-item .hi-barcode{ font-size: 12px; color: var(--gray-500); }
    .history-item .hi-date   { font-size: 12px; color: var(--gray-500); white-space: nowrap; text-align: right; }
    .history-empty { text-align: center; padding: 28px; color: var(--gray-500); font-size: 14px; }
    .history-empty i { font-size: 28px; margin-bottom: 10px; display: block; }

    /* ── Select all bar ── */
    .select-all-bar {
        display: flex; align-items: center; justify-content: space-between;
        background: var(--blue-50); border-radius: var(--radius-md);
        padding: 10px 16px; margin-bottom: 12px;
        border: 1px solid var(--blue-200);
    }
    .select-all-bar label { font-size: 13px; font-weight: 700; color: var(--blue-800); cursor: pointer; display: flex; align-items: center; gap: 8px; }

    /* ── fade-in ── */
    .fade-in { animation: fadeIn .3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

    @media (max-width: 600px) {
        .pm-inner-body { padding: 18px 14px; }
        .summary-bar { flex-direction: column; }
    }
    @media (min-width: 1024px) {
        .pm-btn-scan { display: none; }
    }
    .app-page-title { margin-bottom: 10px; }
    .pm-inner-card { margin-top: -8px; }
</style>
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-sirkulasi.css">
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="app-main__inner sirkulasi-page loan-page">

    <!-- Page Title -->
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-bookmarks icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Perpanjangan 
                    <div class="page-title-subheading">Sistem Perpanjangan Peminjaman Buku</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('sirkulasi-perpanjangan') ?>">
                                <i class="fa fa-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Tambah Perpanjangan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <!-- ── Kartu Scanner ── -->
            <div class="pm-inner-card">
                <div class="pm-inner-header">
                    <div class="h-icon"><i class="fa fa-refresh"></i></div>
                    <h5>Scan Barcode Buku</h5>
                </div>
                <div class="pm-inner-body">

                    <div class="scan-center">
                        <div class="scan-circle"><i class="fa fa-barcode"></i></div>
                        <h6>Scan atau Masukkan Barcode Buku</h6>
                        <p>Arahkan scanner ke barcode salah satu buku yang ingin diperpanjang</p>
                    </div>

                    <div class="pm-input-wrap">
                        <i class="fa fa-barcode input-icon"></i>
                        <input type="text" id="barcodeInput" class="pm-input"
                                placeholder="Masukkan atau scan barcode buku..."
                                autocomplete="off" autofocus>
                        <button type="button" class="pm-btn-scan" onclick="startScan('barcodeInput')">
                            <i class="fa fa-camera"></i>
                        </button>
                    </div>

                    <!-- Hidden input for extend_days from setting -->
                    <input type="hidden" id="extendDaysSetting" value="<?= $extend_days ?? 14 ?>">

                    <div class="text-center" style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
                        <button type="button" id="checkBookBtn" class="pm-btn pm-btn-ghost">
                            <i class="fa fa-search"></i> Cek Buku
                        </button>
                        <button type="button" id="extendBookBtn" class="pm-btn pm-btn-teal">
                            <i class="fa fa-refresh"></i> Perpanjang Buku
                        </button>
                    </div>

                    <!-- Loading -->
                    <div id="loadingSection" class="pm-loading d-none">
                        <i class="fa fa-spinner"></i>
                        <p>Memproses...</p>
                    </div>

                    <!-- Message -->
                    <div id="messageSection"></div>

                    <!-- Book Info Panel -->
                    <div id="bookInfoSection" class="d-none">
                        <hr class="pm-divider">

                        <!-- Member Info -->
                        <div id="memberInfoBox" class="book-info-box fade-in" style="border-left-color: var(--blue-500);">
                            <h6 id="memberInfoTitle">
                                <i class="fa fa-user-circle"></i> Informasi Anggota
                            </h6>
                        </div>

                        <!-- Select All -->
                        <div class="select-all-bar">
                            <label>
                                <input type="checkbox" id="selectAllCheck" style="width:18px;height:18px;accent-color:var(--teal-500);" checked>
                                Pilih semua buku untuk diperpanjang
                            </label>
                            <span id="selectedCountBadge" class="status-badge status-onloan">0 buku dipilih</span>
                        </div>

                        <!-- Book List -->
                        <div id="bookList"></div>

                        <!-- Summary + Action -->
                        <div id="summaryBar" class="summary-bar d-none">
                            <div>
                                <h6 id="summaryText">Siap diperpanjang</h6>
                                <p id="summarySubtext">Perpanjangan selama <span id="summaryDays"><?= $extend_days ?? 14 ?></span> hari</p>
                            </div>
                            <button type="button" id="confirmExtendBtn" class="pm-btn pm-btn-teal">
                                <i class="fa fa-check"></i> Konfirmasi Perpanjangan
                            </button>
                        </div>

                    </div>

                </div>
            </div>

            <!-- ── Riwayat ── -->
            <div class="pm-inner-card">
                <div class="pm-inner-header teal">
                    <div class="h-icon"><i class="fa fa-history"></i></div>
                    <h5>Riwayat Perpanjangan Terbaru</h5>
                </div>
                <div class="pm-inner-body">

                    <div class="history-header">
                        <h6>5 Perpanjangan Terakhir</h6>
                        <button type="button" id="refreshHistoryBtn" class="pm-btn-outline-sm">
                            <i class="fa fa-sync"></i> Refresh
                        </button>
                    </div>

                    <div id="historyList">
                        <div class="history-empty">
                            <i class="fa fa-clock-o"></i>
                            Klik Refresh untuk melihat riwayat perpanjangan
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<div class="scan-modal" id="scanModal">
    <div class="scan-container">
        <div class="scan-header">
            <h6><i class="fa fa-camera"></i> Scan Barcode/QR Code</h6>
            <div class="scan-close" onclick="stopScan()">&times;</div>
        </div>
        <div id="reader"></div>
    </div>
</div>

<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script src="<?= base_url('assets/vendors/scanner/html5-qrcode.min.js') ?>"></script>
<script>
let html5QrScanner = null;
let scanRunning = false;

function startScan(targetId) {
    if (scanRunning) return;
    scanRunning = true;
    const modal = document.getElementById('scanModal');
    const reader = document.getElementById('reader');
    modal.classList.add('active');
    reader.innerHTML = '';

    setTimeout(async () => {
        try {
            if (window.BarcodeDetector) {
                await startBarcodeDetector(targetId);
            } else if (window.Html5Qrcode) {
                await startHtml5Qr(targetId);
            } else {
                alert('Scanner tidak tersedia di browser ini. Gunakan Chrome/Edge terbaru.');
                closeScan();
            }
        } catch (err) {
            console.error("Scan error:", err);
            alert('Kamera gagal aktif: ' + (err.message || err));
            closeScan();
        }
    }, 200);
}

async function startBarcodeDetector(targetId) {
    const reader = document.getElementById('reader');
    reader.innerHTML = `
        <video id="scanVideo" autoplay playsinline
               style="width:100%;height:auto;display:block;border-radius:0 0 var(--radius-xl) var(--radius-xl)"></video>
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
                    width:80%;height:100px;border:3px dashed rgba(45,101,212,.6);border-radius:12px;pointer-events:none;"></div>
    `;

    const video = document.getElementById('scanVideo');
    const stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment', width: { min: 640, ideal: 1280 }, height: { min: 480, ideal: 720 } }
    });
    video.srcObject = stream;
    await video.play();

    const detector = new BarcodeDetector({
        formats: ['qr_code', 'code_128', 'code_39', 'code_93', 'codabar', 'ean_13', 'ean_8', 'itf', 'upc_a', 'upc_e']
    });

    let running = true;
    const scanFrame = async () => {
        if (!running) return;
        try {
            const barcodes = await detector.detect(video);
            if (barcodes.length > 0) {
                running = false;
                stream.getTracks().forEach(t => t.stop());
                document.getElementById(targetId).value = barcodes[0].rawValue;
                document.getElementById(targetId).dispatchEvent(new Event('input'));
                closeScan();
                if (targetId === 'barcodeInput') {
                    document.getElementById('checkBookBtn').click();
                }
                return;
            }
        } catch (e) { /* frame error */ }
        if (running) requestAnimationFrame(scanFrame);
    };

    html5QrScanner = { stop: async () => { running = false; stream.getTracks().forEach(t => t.stop()); } };
    scanFrame();
}

async function startHtml5Qr(targetId) {
    html5QrScanner = new Html5Qrcode("reader");
    await html5QrScanner.start(
        { facingMode: "environment" },
        {
            fps: 15,
            qrbox: { width: 300, height: 200 },
            videoConstraints: {
                width: { min: 640, ideal: 1280, max: 1920 },
                height: { min: 480, ideal: 720, max: 1080 },
                facingMode: "environment"
            }
        },
        (decodedText) => {
            document.getElementById(targetId).value = decodedText;
            document.getElementById(targetId).dispatchEvent(new Event('input'));
            if (targetId === 'barcodeInput') {
                document.getElementById('checkBookBtn').click();
            }
            closeScan();
        },
        () => {}
    );
}

function stopScan() {
    if (html5QrScanner && html5QrScanner.stop) {
        html5QrScanner.stop().catch(() => {}).then(() => { html5QrScanner = null; });
    } else if (html5QrScanner && html5QrScanner.clear) {
        html5QrScanner.stop().then(() => { html5QrScanner.clear(); html5QrScanner = null; }).catch(() => {});
    }
    closeScan();
}

function closeScan() {
    scanRunning = false;
    document.getElementById('scanModal').classList.remove('active');
}

</script>
<script>
class ExtendApp {
    constructor() {
        this.currentMemberId   = null;
        this.currentMemberName = null;
        this.booksData         = [];
        this.extendDays        = parseInt(document.getElementById('extendDaysSetting').value) || 7;
        window.extendApp       = this;
        this.init();
    }

    init() {
        this.bindEvents();
        this.focusInput();
        this.setupAutoScan();
    }

    bindEvents() {
        document.getElementById('checkBookBtn').addEventListener('click', () => this.checkBook());
        document.getElementById('extendBookBtn').addEventListener('click', () => this.extendBook());
        document.getElementById('refreshHistoryBtn').addEventListener('click', () => this.loadHistory());
        document.getElementById('barcodeInput').addEventListener('keypress', e => {
            if (e.key === 'Enter') this.checkBook();
        });
        document.getElementById('selectAllCheck').addEventListener('change', e => {
            this.toggleSelectAll(e.target.checked);
        });
        document.getElementById('confirmExtendBtn').addEventListener('click', () => this.extendBook());
    }

    setupAutoScan() {
        let t;
        document.getElementById('barcodeInput').addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => {
                if (document.getElementById('barcodeInput').value.length >= 8) this.checkBook();
            }, 500);
        });
    }

    focusInput() { document.getElementById('barcodeInput').focus(); }

    showLoading()   { document.getElementById('loadingSection').classList.remove('d-none'); this.hideMessage(); }
    hideLoading()   { document.getElementById('loadingSection').classList.add('d-none'); }
    hideBookInfo()  { document.getElementById('bookInfoSection').classList.add('d-none'); }
    hideMessage()   { document.getElementById('messageSection').innerHTML = ''; }

    showMessage(message, type = 'success') {
        const map = {
            success: { cls: 'pm-alert-success', icon: 'fa-check-circle' },
            error:   { cls: 'pm-alert-danger',  icon: 'fa-exclamation-circle' },
            warn:    { cls: 'pm-alert-warn',     icon: 'fa-exclamation-triangle' },
        };
        const { cls, icon } = map[type] || map.success;
        document.getElementById('messageSection').innerHTML = `
            <div class="pm-alert ${cls} fade-in mt-3">
                <i class="fa ${icon}"></i><span>${message}</span>
            </div>`;
        if (type === 'success') setTimeout(() => { document.getElementById('messageSection').innerHTML = ''; }, 5000);
    }

    getSelectedIds() {
        return this.booksData
            .filter((_, i) => {
                const cb = document.getElementById('cb_' + i);
                return cb && cb.checked;
            })
            .map(b => b.id);
    }

    toggleSelectAll(checked) {
        this.booksData.forEach((book, i) => {
            const cb = document.getElementById('cb_' + i);
            if (cb && !cb.disabled) {
                cb.checked = checked;
                const item = document.getElementById('bei_' + i);
                if (item) item.classList.toggle('selected', checked);
            }
        });
        this.updateSelectionUI();
    }

    updateSelectionUI() {
        const count   = this.getSelectedIds().length;
        const badge   = document.getElementById('selectedCountBadge');
        const bar     = document.getElementById('summaryBar');
        const sumText = document.getElementById('summaryText');

        badge.textContent = count + ' buku dipilih';

        if (count > 0) {
            bar.classList.remove('d-none');
            sumText.textContent = count + ' buku siap diperpanjang';
        } else {
            bar.classList.add('d-none');
        }

        // Sync select-all checkbox
        const allCheck = document.getElementById('selectAllCheck');
        allCheck.checked       = count === this.booksData.length && count > 0;
        allCheck.indeterminate = count > 0 && count < this.booksData.length;
    }

    addDays(dateStr, days) {
        const d = new Date(dateStr);
        d.setDate(d.getDate() + days);
        return d;
    }

    formatDate(d) {
        if (!d) return '-';
        const date = typeof d === 'string' ? new Date(d) : d;
        return date.toLocaleDateString('id-ID', {
            day: '2-digit', month: 'long', year: 'numeric'
        });
    }

    renderBookList() {
        const list = document.getElementById('bookList');
        const now  = new Date();

        list.innerHTML = this.booksData.map((book, i) => {
            const canExtend   = book.can_extend !== false;
            const newDue      = this.addDays(book.due_date, this.extendDays);
            const isNewOverdue= newDue < now; // seharusnya tidak mungkin tapi antisipasi
            const overdueBadge= book.is_overdue
                ? `<span class="status-badge status-overdue"><i class="fa fa-exclamation-circle"></i> Terlambat ${book.days_overdue} hari</span>`
                : `<span class="status-badge status-onloan"><i class="fa fa-clock-o"></i> Sedang Dipinjam</span>`;
            let extendBadge = '';
            if (!canExtend) {
                const maxTxt = (this.maxExtend === 0) ? 'Tidak Diperbolehkan' : `Batas Maksimal (${book.extend_count}/${this.maxExtend}x)`;
                extendBadge = `<span class="status-badge status-overdue"><i class="fa fa-ban"></i> ${maxTxt}</span>`;
            } else {
                extendBadge = book.extend_count > 0
                    ? `<span class="extend-badge"><i class="fa fa-refresh"></i> Perpanjang ke-${book.extend_count + 1}${this.maxExtend ? ' / ' + this.maxExtend : ''}</span>`
                    : `<span class="extend-badge" style="background:var(--blue-50);color:var(--blue-500);">Perpanjangan Pertama${this.maxExtend ? ' (Maks ' + this.maxExtend + 'x)' : ''}</span>`;
            }

            return `
            <div class="book-extend-item ${canExtend ? 'selected' : ''} fade-in" id="bei_${i}" style="${canExtend ? '' : 'opacity:0.72;'}">
                <div class="bei-top">
                    <div class="bei-checkbox-wrap">
                        <input type="checkbox" class="bei-checkbox" id="cb_${i}"
                               ${canExtend ? 'checked' : 'disabled'} onchange="extendApp.onCheckChange(${i})">
                    </div>
                    <div style="flex:1;">
                        <div class="bei-title">${book.title || '-'}</div>
                        <div class="bei-author">${book.author || '-'}</div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-top:4px;">
                            <span class="bei-barcode"><i class="fa fa-barcode"></i> ${book.barcode}</span>
                            ${overdueBadge}
                            ${extendBadge}
                        </div>
                    </div>
                </div>
                <div class="due-row">
                    <span class="due-label"><i class="fa fa-calendar"></i> Jatuh Tempo</span>
                    <span class="due-val">${this.formatDate(book.due_date)}</span>
                    <span class="due-arrow"><i class="fa fa-long-arrow-right"></i></span>
                    <span class="due-new ${isNewOverdue ? 'warn' : ''}">
                        <i class="fa fa-calendar-check-o"></i> ${this.formatDate(newDue)}
                    </span>
                    <span style="font-size:11px;color:var(--teal-600);font-weight:700;">
                        +${this.extendDays} hari
                    </span>
                </div>
            </div>`;
        }).join('');

        this.updateSelectionUI();
    }

    onCheckChange(i) {
        const cb   = document.getElementById('cb_' + i);
        const item = document.getElementById('bei_' + i);
        if (item) item.classList.toggle('selected', cb.checked);
        this.updateSelectionUI();
    }

    async checkBook() {
        const barcode = document.getElementById('barcodeInput').value.trim();
        if (!barcode) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Silakan masukkan barcode buku', confirmButtonColor: '#1B3878' });
            this.focusInput(); return;
        }

        this.showLoading();
        try {
            const res  = await fetch('<?= base_url('sirkulasi-perpanjangan/check-book') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nomorBarcode=${encodeURIComponent(barcode)}`
            });
            const data = await res.json();

            if (data.status === 'success') {
                this.currentMemberId   = data.data.member_id;
                this.currentMemberName = data.data.member_name;
                this.extendDays        = parseInt(data.data.extend_days, 10) || this.extendDays;
                this.maxExtend         = data.data.max_extend !== undefined ? data.data.max_extend : null;
                this.booksData         = data.data.items;

                // Render member info
                document.getElementById('memberInfoTitle').innerHTML = `
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <span style="font-size:16px;color:var(--blue-900);">
                            <i class="fa fa-user-circle"></i> ${this.currentMemberName || '-'}
                        </span>
                        <small style="color:var(--gray-500);font-size:13px;font-weight:normal;">
                            <i class="fa fa-book"></i> ${this.booksData.length} buku aktif dalam transaksi ini
                        </small>
                    </div>`;

                this.renderBookList();
                document.getElementById('bookInfoSection').classList.remove('d-none');
                this.hideMessage();
                this.loadHistory();
                this.clearInput();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, confirmButtonColor: '#e8394d' });
                this.hideBookInfo();
            }
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan saat mengecek buku', confirmButtonColor: '#e8394d' });
        } finally { this.hideLoading(); }
    }

    async extendBook() {
        const selectedIds = this.getSelectedIds();

        if (selectedIds.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih minimal satu buku untuk diperpanjang', confirmButtonColor: '#1B3878' });
            if (!this.booksData.length) this.focusInput();
            return;
        }

        const result = await Swal.fire({
            icon:              'question',
            title:             'Konfirmasi Perpanjangan',
            html:              `<b>${selectedIds.length} buku</b> akan diperpanjang selama <b>${this.extendDays} hari</b>.<br>Lanjutkan?`,
            showCancelButton:  true,
            confirmButtonColor:'#0d8a6a',
            cancelButtonColor: '#6b7489',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Perpanjang',
            cancelButtonText:  'Batal'
        });

        if (!result.isConfirmed) return;

        this.showLoading();
        try {
            const res  = await fetch('<?= base_url('sirkulasi-perpanjangan/process-extend') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `item_ids=${encodeURIComponent(JSON.stringify(selectedIds))}`
            });
            const data = await res.json();

            this.hideLoading();

            if (data.status === 'success') {
                Swal.fire({
                    icon:             'success',
                    title:            'Berhasil!',
                    html:             data.message,
                    showCancelButton:  true,
                    confirmButtonColor:'#1fba74',
                    confirmButtonText: '<i class="fa fa-file-text"></i> Lihat Struk',
                    cancelButtonColor: '#0d8a6a',
                    cancelButtonText:  'Tutup',
                    timer:             6000,
                    timerProgressBar:  true
                }).then(result => {
                    if (result.isConfirmed && data.struk_url) {
                        window.location.href = data.struk_url;
                    }
                });

                this.booksData         = [];
                this.currentMemberId   = null;
                this.currentMemberName = null;
                this.hideBookInfo();
                this.loadHistory();
                this.focusInput();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, confirmButtonColor: '#e8394d' });
            }
        } catch (e) {
            this.hideLoading();
            Swal.fire({ icon: 'error', title: 'Error Sistem', text: 'Terjadi kesalahan saat memproses perpanjangan', confirmButtonColor: '#e8394d' });
        }
    }

    async loadHistory() {
        try {
            let url = '/sirkulasi-perpanjangan/get-extend-history?limit=5';
            if (this.currentMemberId) url += '&member_id=' + this.currentMemberId;
            const res  = await fetch(url);
            const data = await res.json();
            if (data.status === 'success') this.displayHistory(data.data);
        } catch (e) { console.error('Error loading history:', e); }
    }

    displayHistory(items) {
        const list = document.getElementById('historyList');
        if (!items.length) {
            list.innerHTML = `<div class="history-empty"><i class="fa fa-inbox"></i> Belum ada riwayat perpanjangan</div>`;
            return;
        }
        list.innerHTML = items.map(item => `
            <div class="history-item fade-in">
                <div>
                    <div class="hi-title">${item.Title || 'Judul tidak tersedia'}</div>
                    <div class="hi-author">${item.Author || 'Pengarang tidak tersedia'}</div>
                    <div class="hi-barcode"><i class="fa fa-barcode"></i> ${item.NomorBarcode}</div>
                </div>
                <div class="hi-date" style="min-width:110px;">
                    <div style="font-size:11px;color:var(--gray-500);margin-bottom:3px;">Diperpanjang</div>
                    ${this.formatDate(item.DateExtend)}
                    <div style="margin-top:4px;">
                        <span class="status-badge status-onloan" style="font-size:10px;">
                            <i class="fa fa-calendar"></i> s/d ${this.formatDate(item.DueDateExtend)}
                        </span>
                    </div>
                </div>
            </div>`).join('');
    }

    clearInput() {
        document.getElementById('barcodeInput').value = '';
        this.focusInput();
    }
}

document.addEventListener('DOMContentLoaded', () => { new ExtendApp(); });
</script>
<?= $this->endSection('script'); ?>