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
        --success:  #1fba74;
        --danger:   #e8394d;
        --warn-bg:  #fffbe6;
        --warn-col: #856404;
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
    .pm-btn-success {
        background: #0b9e5f;
        color: white; box-shadow: 0 4px 14px rgba(31,186,116,.35);
    }
    .pm-btn-success:hover { transform: translateY(-2px); color: white; }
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

    /* ── Messages ── */
    .pm-alert {
        border-radius: var(--radius-md); padding: 13px 16px;
        display: flex; align-items: flex-start; gap: 10px;
        font-size: 14px; font-weight: 500; margin-bottom: 14px; border: none;
    }
    .pm-alert i { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
    .pm-alert-danger  { background: #fef1f2; color: var(--danger); }
    .pm-alert-success { background: var(--blue-50); color: var(--blue-800); border: 1px solid var(--blue-200); }

    /* ── Book info box ── */
    .book-info-box {
        background: var(--gray-100); border-radius: var(--radius-lg);
        padding: 20px; border-left: 4px solid var(--blue-500);
        margin-bottom: 16px;
    }
    .book-info-box h6 {
        font-size: 14px; font-weight: 700; color: var(--blue-900);
        margin-bottom: 12px; display: flex; align-items: center; gap: 7px;
    }
    .book-detail {
        display: flex; justify-content: space-between; align-items: center;
        padding: 7px 0; border-bottom: 1px solid var(--gray-300);
        font-size: 13px;
    }
    .book-detail:last-child { border-bottom: none; }
    .book-detail .bd-label { color: var(--gray-500); font-weight: 500; }
    .book-detail .bd-val   { color: var(--gray-800); font-weight: 600; text-align: right; }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px; border-radius: 50px;
        font-size: 12px; font-weight: 700;
    }
    .status-available { background: #edfaf4; color: #0a6e43; }
    .status-loaned    { background: var(--warn-bg); color: var(--warn-col); }
    .status-overdue   { background: #fef1f2; color: var(--danger); }

    /* ── Loading ── */
    .pm-loading {
        text-align: center; padding: 24px;
    }
    .pm-loading i { font-size: 28px; color: var(--blue-500); animation: spin 1s linear infinite; }
    .pm-loading p  { color: var(--gray-500); font-size: 14px; margin-top: 10px; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

    /* ── Divider ── */
    .pm-divider { border: none; border-top: 2px dashed var(--gray-300); margin: 22px 0; }

    /* ── History items ── */
    .history-header {
        display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;
    }
    .history-header h6 { font-size: 15px; font-weight: 700; color: var(--blue-900); margin: 0; }

    .history-item {
        background: var(--gray-100); border-radius: var(--radius-md);
        padding: 14px 16px; margin-bottom: 9px;
        border-left: 4px solid var(--blue-500);
        display: flex; align-items: flex-start; justify-content: space-between; gap: 14px;
    }
    .history-item .hi-title  { font-size: 14px; font-weight: 700; color: var(--blue-900); margin-bottom: 3px; }
    .history-item .hi-author { font-size: 12px; color: var(--gray-500); margin-bottom: 3px; }
    .history-item .hi-barcode{ font-size: 12px; color: var(--gray-500); }
    .history-item .hi-date   { font-size: 12px; color: var(--gray-500); white-space: nowrap; text-align: right; }

    .history-empty {
        text-align: center; padding: 28px;
        color: var(--gray-500); font-size: 14px;
    }

	/* ── Tambahan untuk Divider Antar Buku ── */
    .pm-divider-top {
        border-top: 1px dashed var(--gray-300);
        margin-top: 15px;
        padding-top: 15px;
    }
    .history-empty i { font-size: 28px; margin-bottom: 10px; display: block; }

    /* ── fade-in ── */
    .fade-in { animation: fadeIn .3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

    @media (min-width: 1024px) {
        .pm-btn-scan { display: none; }
    }
    .app-page-title { margin-bottom: 10px; }
    .pm-inner-card { margin-top: -8px; }

    /* ── Date picker (susulan) ── */
    .pm-date-wrap {
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 14px;
    }
    .pm-date-wrap label {
        font-size: 13px; font-weight: 700; color: var(--blue-900);
        white-space: nowrap; margin: 0;
    }
    .pm-input-date {
        padding: 9px 14px; border: 2px solid var(--gray-300);
        border-radius: var(--radius-md); font-size: 14px;
        font-weight: 600; color: var(--blue-900);
        background: var(--gray-100); font-family: inherit;
        transition: all .25s; outline: none;
    }
    .pm-input-date:focus {
        border-color: var(--blue-500); background: white;
        box-shadow: 0 0 0 4px rgba(45,101,212,.12);
    }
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
                    <i class="pe-7s-refresh-2 icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Tambah Pengembalian
                    <div class="page-title-subheading">Sistem Pengembalian Buku </div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('sirkulasi-pengembalian/create') ?>"><i class="fa fa-home"></i> Home</a>
                        </li>
                        <li class="active breadcrumb-item" aria-current="page">Pengembalian Mandiri</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <!-- Main Card: Scanner -->
            <div class="pm-inner-card">
                <div class="pm-inner-header">
                    <div class="h-icon"><i class="fa fa-undo"></i></div>
                    <h5>Scan Barcode Buku</h5>
                </div>
                <div class="pm-inner-body">

                    <div class="scan-center">
                        <div class="scan-circle"><i class="fa fa-barcode"></i></div>
                        <h6>Scan atau Masukkan Barcode Buku</h6>
                        <p>Arahkan scanner ke barcode buku yang ingin dikembalikan</p>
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

                    <div class="pm-date-wrap">
                        <label for="returnDateInput"><i class="fa fa-calendar"></i> Tanggal Kembali</label>
                        <input type="date" class="pm-input-date" id="returnDateInput"
                               value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="text-center" style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap">
                        <button type="button" id="checkBookBtn" class="pm-btn pm-btn-ghost">
                            <i class="fa fa-search"></i> Cek Buku
                        </button>
                        <button type="button" id="returnBookBtn" class="pm-btn pm-btn-success">
                            <i class="fa fa-undo"></i> Kembalikan Buku
                        </button>
                    </div>

                    <!-- Loading -->
                    <div id="loadingSection" class="pm-loading d-none">
                        <i class="fa fa-spinner"></i>
                        <p>Memproses...</p>
                    </div>

                    <!-- Message -->
                    <div id="messageSection"></div>

                    <!-- Book Info -->
                    <div id="bookInfoSection" class="d-none">
                        <div class="book-info-box fade-in">
                            <h6><i class="fa fa-book"></i> Informasi Buku</h6>
                            <div id="bookDetails"></div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- History Card -->
            <div class="pm-inner-card">
                <div class="pm-inner-header">
                    <div class="h-icon"><i class="fa fa-history"></i></div>
                    <h5>Riwayat Pengembalian Terbaru</h5>
                </div>
                <div class="pm-inner-body">

                    <div class="history-header">
                        <h6>5 Pengembalian Terakhir</h6>
                        <button type="button" id="refreshHistoryBtn" class="pm-btn-outline-sm">
                            <i class="fa fa-sync"></i> Refresh
                        </button>
                    </div>

                    <div id="historyList">
                        <div class="history-empty">
                            <i class="fa fa-clock-o"></i>
                            Klik Refresh untuk melihat riwayat pengembalian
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
<!-- Modal Pelanggaran -->
<div class="modal fade" id="modalPelanggaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--radius-xl); border: none; overflow: hidden;">

            <!-- Header -->
            <div class="modal-header" style="background: #7c1d1d; border: none; padding: 16px 24px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:36px;height:36px;background:rgba(255,255,255,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <i class="fa fa-exclamation-triangle" style="color:white;font-size:16px;"></i>
                    </div>
                    <h5 class="modal-title" style="color:white;font-weight:700;margin:0;">Proses Pengembalian</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" style="padding: 24px;">

                <!-- Info buku -->
                <div id="overdueInfoBox" class="pm-alert pm-alert-danger mb-3" style="display:none;">
                    <i class="fa fa-clock-o"></i>
                    <span id="overdueInfoText"></span>
                </div>

                <!-- Daftar buku -->
                <div id="overdueBookList" style="margin-bottom: 18px;"></div>

                <hr class="pm-divider" style="margin: 16px 0;">

                <!-- Form Pelanggaran -->
                <div id="violationFormSection">
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:700;color:var(--blue-900);margin-bottom:6px;display:block;">
                            <i class="fa fa-list-ul"></i> Jenis Pelanggaran
                        </label>
                        <select id="jenisPelanggaranSelect" class="form-select" style="border-radius:var(--radius-md);font-size:14px;border:2px solid var(--gray-300);">
                            <option value="">-- Pilih Jenis Pelanggaran --</option>
                        </select>
                    </div>

                    <!-- Section: Telat (denda + skorsing) -->
                    <div id="telatSection" style="display:none;">
                        <div class="mb-3">
                            <label style="font-size:13px;font-weight:700;color:var(--blue-900);margin-bottom:6px;display:block;">
                                <i class="fa fa-money"></i> Jumlah Denda per Hari
                            </label>
                            <input type="number" id="jumlahDendaInput" class="pm-input" min="0" step="500" placeholder="Contoh: 1000"
                                   style="width:100%;font-size:15px;letter-spacing:0;font-weight:600;padding:12px 16px;">
                            <small id="dendaPreview" style="color:var(--blue-800);font-size:12px;margin-top:6px;display:block;"></small>
                        </div>
                        <div class="mb-3">
                            <label style="font-size:13px;font-weight:700;color:var(--blue-900);margin-bottom:6px;display:block;">
                                <i class="fa fa-ban"></i> Jumlah Hari Skorsing
                            </label>
                            <input type="number" id="jumlahSkorsingInput" class="pm-input" min="0" step="1"
                                   style="width:100%;font-size:15px;letter-spacing:0;font-weight:600;padding:12px 16px;">
                            <small style="color:var(--gray-500);font-size:12px;margin-top:4px;display:block;">Default = jumlah hari terlambat. Bisa diedit petugas.</small>
                        </div>
                    </div>

                    <!-- Section: Rusak/Hilang/Telat+Rusak (info ditunda) -->
                    <div id="replaceSection" style="display:none;">
                        <div class="pm-alert" style="background:#fffbe6;color:#856404;border:1px solid #ffc107;border-radius:var(--radius-md);padding:14px 16px;display:flex;align-items:flex-start;gap:10px;">
                            <i class="fa fa-info-circle" style="font-size:16px;flex-shrink:0;margin-top:1px;"></i>
                            <div>
                                <div style="font-weight:700;margin-bottom:4px;">Pengembalian Ditunda</div>
                                <div style="font-size:13px;">Anggota harus membawa buku pengganti dengan judul yang sama sebelum pengembalian dapat diproses.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border:none;padding:12px 24px 20px;gap:10px;">
                <button type="button" id="normalReturnBtn" class="pm-btn pm-btn-success" style="flex:1;">
                    <i class="fa fa-check"></i> Proses Normal
                </button>
                <button type="button" id="confirmViolationBtn" class="pm-btn pm-btn-primary" style="flex:1;background:#7c1d1d;box-shadow:0 4px 14px rgba(232,57,77,.35);">
                    <i class="fa fa-gavel"></i> Proses Pelanggaran
                </button>
            </div>

    </div>
</div>
<script>
class SelfReturnApp {
    constructor() {
        this.currentMemberId   = null;
        this.currentMemberName = null;
        this.booksToReturn     = [];
        this.jenisPelanggaran  = [];
        this.jenisDenda        = [];
        window.selfReturnApp   = this;
        this.init();
    }

    init() {
        this.bindEvents();
        this.focusInput();
        this.setupAutoScan();
        this.loadMasterData(); // Muat dropdown sekali saja
    }

    bindEvents() {
        document.getElementById('checkBookBtn').addEventListener('click', () => this.checkBook());
        document.getElementById('returnBookBtn').addEventListener('click', () => this.returnBook());
        document.getElementById('refreshHistoryBtn').addEventListener('click', () => this.loadHistory());
        document.getElementById('barcodeInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.checkBook();
        });

        // Tombol di dalam modal
        document.getElementById('normalReturnBtn').addEventListener('click', () => {
            bootstrap.Modal.getInstance(document.getElementById('modalPelanggaran')).hide();
            this.submitReturn(false, null);
        });
        document.getElementById('confirmViolationBtn').addEventListener('click', () => {
            this.handleConfirmViolation();
        });

        // Auto-configure form berdasarkan jenis pelanggaran
        document.getElementById('jenisPelanggaranSelect').addEventListener('change', (e) => {
            this.onJenisPelanggaranChange(e.target.value);
        });
    }

    setupAutoScan() {
        let scanTimeout;
        const input = document.getElementById('barcodeInput');
        input.addEventListener('input', () => {
            clearTimeout(scanTimeout);
            scanTimeout = setTimeout(() => {
                if (input.value.length >= 8) this.checkBook();
            }, 500);
        });
    }

    async loadMasterData() {
        try {
            const resP = await fetch('<?= base_url('sirkulasi-pengembalian/get-jenis-pelanggaran') ?>').then(r => r.json());
            if (resP.status === 'success') {
                this.jenisPelanggaran = resP.data;
                const sel = document.getElementById('jenisPelanggaranSelect');
                resP.data.forEach(p => {
                    sel.innerHTML += `<option value="${p.ID}">${p.JenisPelanggaran}</option>`;
                });
            }
        } catch (e) { console.error('Gagal memuat master data:', e); }
    }

    focusInput()    { document.getElementById('barcodeInput').focus(); }
    showLoading()   { document.getElementById('loadingSection').classList.remove('d-none'); this.hideMessage(); this.hideBookInfo(); }
    hideLoading()   { document.getElementById('loadingSection').classList.add('d-none'); }
    hideBookInfo()  { document.getElementById('bookInfoSection').classList.add('d-none'); }
    hideMessage()   { document.getElementById('messageSection').innerHTML = ''; }

    showMessage(message, type = 'success') {
        const sec = document.getElementById('messageSection');
        const cls  = type === 'success' ? 'pm-alert-success' : 'pm-alert-danger';
        const icon = type === 'success' ? 'fa fa-check-circle' : 'fa fa-exclamation-circle';
        sec.innerHTML = `<div class="pm-alert ${cls} fade-in mt-3"><i class="${icon}"></i><span>${message}</span></div>`;
        if (type === 'success') setTimeout(() => { sec.innerHTML = ''; }, 5000);
    }

    renderBookList() {
        const sec     = document.getElementById('bookInfoSection');
        const details = document.getElementById('bookDetails');
        const titleSec = sec.querySelector('h6');

        if (this.booksToReturn.length === 0) { this.hideBookInfo(); return; }

        titleSec.innerHTML = `
            <div style="display:flex;flex-direction:column;gap:5px;">
                <span style="color:var(--blue-900);font-size:16px;"><i class="fa fa-user-circle"></i> ${this.currentMemberName || '-'}</span>
                <small style="color:var(--gray-500);font-size:13px;font-weight:normal;">
                    <i class="fa fa-book"></i> ${this.booksToReturn.length} buku siap dikembalikan
                </small>
            </div>`;

        let itemsHtml = '';
        this.booksToReturn.forEach((book, index) => {
            const statusBadge = book.is_overdue
                ? `<span class="status-badge status-overdue"><i class="fa fa-exclamation-circle"></i> Terlambat ${book.days_overdue} hari</span>`
                : `<span class="status-badge status-available"><i class="fa fa-clock-o"></i> Sedang Dipinjam</span>`;

            itemsHtml += `
                <div class="${index > 0 ? 'pm-divider-top' : ''} position-relative fade-in" style="padding-right:45px;">
                    <button type="button" class="btn btn-sm btn-outline-danger position-absolute"
                            style="right:0;top:10px;border-radius:8px;width:35px;height:35px;"
                            onclick="selfReturnApp.removeBookItem('${book.id}')">
                        <i class="fa fa-trash"></i>
                    </button>
                    <div class="book-detail">
                        <span class="bd-label">Judul</span>
                        <span class="bd-val" style="text-align:right;max-width:75%;">${book.title || '-'}</span>
                    </div>
                    <div class="book-detail">
                        <span class="bd-label">Barcode</span>
                        <span class="bd-val">${book.barcode}</span>
                    </div>
                    <div class="book-detail">
                        <span class="bd-label">Jatuh Tempo</span>
                        <span class="bd-val">${this.formatDate(book.due_date)}</span>
                    </div>
                    <div class="book-detail">
                        <span class="bd-label">Status</span>
                        <span class="bd-val">${statusBadge}</span>
                    </div>
                </div>`;
        });

        details.innerHTML = itemsHtml;
        sec.classList.remove('d-none');
    }

    removeBookItem(id) {
        this.booksToReturn = this.booksToReturn.filter(b => b.id != id);
        this.renderBookList();
    }

    async checkBook() {
        const barcode = document.getElementById('barcodeInput').value.trim();
        if (!barcode) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Silakan masukkan barcode buku', confirmButtonColor: '#1B3878' });
            this.focusInput(); return;
        }
        this.showLoading();
        try {
            const res  = await fetch('<?= base_url('sirkulasi-pengembalian/check-book') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nomorBarcode=${encodeURIComponent(barcode)}&return_date=${encodeURIComponent(document.getElementById('returnDateInput').value)}`
            });
            const data = await res.json();
            if (data.status === 'success') {
                const book = data.data.items[0];
                if (!book) { this.hideLoading(); this.clearInput(); return; }
                if (!this.currentMemberId) {
                    this.currentMemberId   = data.data.member_id;
                    this.currentMemberName = data.data.member_name;
                }
                const alreadyExists = this.booksToReturn.some(b => b.id == book.id || b.barcode === book.barcode);
                if (alreadyExists) {
                    this.showMessage('Buku sudah ada di daftar', 'success');
                    this.renderBookList();
                    this.clearInput();
                    this.hideLoading();
                    return;
                }
                this.booksToReturn = [...this.booksToReturn, book];
                this.renderBookList();
                this.loadHistory();
                this.clearInput();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, confirmButtonColor: '#e8394d' });
                this.hideBookInfo();
            }
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan saat mengecek buku', confirmButtonColor: '#e8394d' });
            this.hideBookInfo();
        } finally { this.hideLoading(); }
    }

    returnBook() {
        if (this.booksToReturn.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Tidak ada buku yang dipilih. Silakan scan buku terlebih dahulu.', confirmButtonColor: '#1B3878' });
            this.focusInput(); return;
        }

        // Selalu tampilkan modal untuk pilih jenis pelanggaran
        this.showViolationModal();
    }

    showViolationModal() {
        const allBooks = this.booksToReturn;
        const overdueBooks = allBooks.filter(b => b.is_overdue);

        // Render daftar buku
        const listEl = document.getElementById('overdueBookList');
        listEl.innerHTML = allBooks.map(b => {
            const border = b.is_overdue ? 'var(--danger)' : 'var(--blue-500)';
            const statusText = b.is_overdue
                ? `<span style="color:var(--danger);font-weight:700;"><i class="fa fa-exclamation-circle"></i> Terlambat ${b.days_overdue} hari</span>`
                : `<span style="color:var(--blue-800);font-weight:600;">Dipinjam</span>`;
            return `
                <div style="background:var(--gray-100);border-radius:var(--radius-md);padding:10px 14px;margin-bottom:8px;border-left:4px solid ${border};">
                    <div style="font-size:14px;font-weight:700;color:var(--gray-800);">${b.title || '-'}</div>
                    <div style="font-size:12px;color:var(--gray-500);">
                        <i class="fa fa-barcode"></i> ${b.barcode} &nbsp;|&nbsp; ${statusText}
                    </div>
                </div>`;
        }).join('');

        // Tampilkan info overdue jika ada
        const overdueBox = document.getElementById('overdueInfoBox');
        if (overdueBooks.length > 0) {
            document.getElementById('overdueInfoText').textContent =
                `${overdueBooks.length} dari ${allBooks.length} buku melewati tanggal jatuh tempo.`;
            overdueBox.style.display = '';
        } else {
            overdueBox.style.display = 'none';
        }

        // Simpan data
        this._overdueBooks = overdueBooks;
        this._allBooks = allBooks;

        // Reset form
        document.getElementById('jenisPelanggaranSelect').value = '';
        document.getElementById('jumlahDendaInput').value = '';
        document.getElementById('jumlahSkorsingInput').value = '';
        document.getElementById('telatSection').style.display = 'none';
        document.getElementById('replaceSection').style.display = 'none';
        document.getElementById('dendaPreview').textContent = '';

        // Set default skorsing = max hari terlambat
        if (overdueBooks.length > 0) {
            const maxDays = Math.max(...overdueBooks.map(b => b.days_overdue));
            document.getElementById('jumlahSkorsingInput').value = maxDays;
        }

        new bootstrap.Modal(document.getElementById('modalPelanggaran')).show();
    }

    onJenisPelanggaranChange(jenisId) {
        const telatSection = document.getElementById('telatSection');
        const replaceSection = document.getElementById('replaceSection');
        const jenisName = this.jenisPelanggaran.find(j => j.ID == jenisId)?.JenisPelanggaran || '';

        telatSection.style.display = 'none';
        replaceSection.style.display = 'none';

        if (jenisName === 'Telat') {
            telatSection.style.display = '';
        } else if (jenisName === 'Rusak' || jenisName === 'Hilang' || jenisName === 'Telat + Rusak') {
            replaceSection.style.display = '';
            if (jenisName === 'Telat + Rusak') {
                telatSection.style.display = '';
            }
        }
    }

    handleConfirmViolation() {
        const jenisPelanggaranId = document.getElementById('jenisPelanggaranSelect').value;
        const jenisName = this.jenisPelanggaran.find(j => j.ID == jenisPelanggaranId)?.JenisPelanggaran || '';

        if (!jenisPelanggaranId) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Silakan pilih jenis pelanggaran', confirmButtonColor: '#1B3878' }); return;
        }

        // Tentukan jenis_denda_id otomatis berdasarkan jenis pelanggaran
        let jenisDendaId = null;
        let jumlahDenda = 0;
        let jumlahSkorsing = 0;
        let perHari = true;

        if (jenisName === 'Telat') {
            // Telat: denda per hari + skorsing
            const dendaPerHari = parseFloat(document.getElementById('jumlahDendaInput').value) || 0;
            const totalDays = (this._overdueBooks || []).reduce((s, b) => s + b.days_overdue, 0);
            jumlahDenda = dendaPerHari * totalDays;
            jumlahSkorsing = parseInt(document.getElementById('jumlahSkorsingInput').value) || 0;
            jenisDendaId = 1; // Suspend (Skorsing)

            if (jumlahDenda < 0) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Silakan masukkan jumlah denda yang valid', confirmButtonColor: '#1B3878' }); return;
            }
        } else {
            // Rusak / Hilang / Telat+Rusak: ganti koleksi
            jenisDendaId = 7; // Ganti Koleksi yang Sama
            jumlahDenda = 0;

            if (jenisName === 'Telat + Rusak') {
                const dendaPerHari = parseFloat(document.getElementById('jumlahDendaInput').value) || 0;
                const totalDays = (this._overdueBooks || []).reduce((s, b) => s + b.days_overdue, 0);
                jumlahDenda = dendaPerHari * totalDays;
                jumlahSkorsing = parseInt(document.getElementById('jumlahSkorsingInput').value) || 0;
            }
        }

        // Hitung jenis_pelanggaran_id: Telat=1, Rusak=2, Hilang=3, Telat+Rusak=12
        const jenisIdMap = { 'Telat': 1, 'Rusak': 2, 'Hilang': 3, 'Telat + Rusak': 12 };
        const mappedJenisId = jenisIdMap[jenisName] || jenisPelanggaranId;

        bootstrap.Modal.getInstance(document.getElementById('modalPelanggaran')).hide();

        this.submitReturn(true, {
            jenis_pelanggaran_id: mappedJenisId,
            jenis_denda_id:       jenisDendaId,
            jumlah_denda:         jumlahDenda,
            per_hari:             perHari,
            jumlah_suspend:       jumlahSkorsing
        });
    }

    async submitReturn(processViolation, violationData) {
        this.showLoading();

        const itemIds = this.booksToReturn.map(b => b.id);

        const body = [
            `item_ids=${encodeURIComponent(JSON.stringify(itemIds))}`,
            `process_violation=${processViolation ? '1' : '0'}`,
            `violation_data=${encodeURIComponent(JSON.stringify(violationData || {}))}`,
            `return_date=${encodeURIComponent(document.getElementById('returnDateInput').value)}`
        ].join('&');

        try {
            const res  = await fetch('<?= base_url('sirkulasi-pengembalian/process-return') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body
            });
            const data = await res.json();

            this.hideLoading();

            if (data.status === 'success') {
                // Jika return_pending (Rusak/Hilang), tampilkan pesan tapi jangan tawarkan struk
                if (data.return_pending) {
                    Swal.fire({
                        icon: 'warning', title: 'Pengembalian Ditunda',
                        html: data.message,
                        confirmButtonColor: '#1B3878',
                        confirmButtonText: 'OK'
                    });
                    this.booksToReturn = [];
                    this.currentMemberId = null;
                    this.currentMemberName = null;
                    this.hideBookInfo();
                    this.loadHistory();
                    this.focusInput();
                } else {
                    Swal.fire({
                        icon: 'success', title: 'Berhasil!', html: data.message,
                        showCancelButton: true,
                        confirmButtonColor: '#1fba74', confirmButtonText: '<i class="fa fa-file-text"></i> Lihat Struk',
                        cancelButtonColor: '#1B3878',  cancelButtonText: 'Tutup',
                        timer: 6000, timerProgressBar: true
                    }).then(result => {
                        if (result.isConfirmed && data.struk_url) {
                            window.location.href = data.struk_url;
                        }
                    });
                    this.booksToReturn     = [];
                    this.currentMemberId   = null;
                    this.currentMemberName = null;
                    this.hideBookInfo();
                    this.loadHistory();
                    this.focusInput();
                }
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, confirmButtonColor: '#e8394d' });
            }
        } catch (e) {
            this.hideLoading();
            Swal.fire({ icon: 'error', title: 'Error Sistem', text: 'Terjadi kesalahan saat memproses pengembalian', confirmButtonColor: '#e8394d' });
        }
    }

    async loadHistory() {
        try {
            let url = '/sirkulasi-pengembalian/getReturnHistory?limit=5';
            if (this.currentMemberId) url += '&member_id=' + this.currentMemberId;
            const res  = await fetch(url);
            const data = await res.json();
            if (data.status === 'success') this.displayHistory(data.data);
        } catch (e) { console.error('Error loading history:', e); }
    }

    displayHistory(items) {
        const list = document.getElementById('historyList');
        if (!items.length) {
            list.innerHTML = `<div class="history-empty"><i class="fa fa-inbox"></i> Belum ada riwayat pengembalian</div>`; return;
        }
        list.innerHTML = items.map(item => `
            <div class="history-item fade-in">
                <div>
                    <div class="hi-title">${item.Title || 'Judul tidak tersedia'}</div>
                    <div class="hi-author">${item.Author || 'Pengarang tidak tersedia'}</div>
                    <div class="hi-barcode"><i class="fa fa-barcode"></i> ${item.NomorBarcode}</div>
                </div>
                <div class="hi-date">
                    ${this.formatDate(item.ActualReturn)}
                    ${item.LateDays > 0 ? `<br><span class="status-badge status-overdue" style="font-size:10px;margin-top:5px;">Terlambat ${item.LateDays} hari</span>` : ''}
                </div>
            </div>`).join('');
    }

    formatDate(dateString) {
        if (!dateString) return '-';
        return new Date(dateString).toLocaleDateString('id-ID', {
            year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit'
        });
    }

    clearInput() {
        document.getElementById('barcodeInput').value = '';
        this.focusInput();
    }
}

document.addEventListener('DOMContentLoaded', () => { new SelfReturnApp(); });
</script>
<?= $this->endSection('script'); ?>