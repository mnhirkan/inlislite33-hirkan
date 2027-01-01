<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="kiosk-page">
    <div class="kiosk-shell" style="max-width:760px;">

        <div class="kiosk-header">
            <span class="kiosk-heading-icon"><i data-lucide="undo-2"></i></span>
            <div>
                <h1>Pengembalian Mandiri</h1>
                <p>Sistem Pengembalian Buku Mandiri</p>
            </div>
        </div>

        <div class="kiosk-card">
            <div class="kiosk-card-body">

                <div class="kiosk-center" style="margin-bottom:18px;">
                    <h2 style="margin:0;font-size:1.05rem;font-weight:700;color:#172b43;">Scan atau Masukkan Barcode Buku</h2>
                </div>

                <div class="kiosk-field">
                    <label for="barcodeInput">Barcode Buku</label>
                    <div class="kiosk-input-group">
                        <input type="text" id="barcodeInput" class="kiosk-input" placeholder="Masukkan atau scan barcode buku..." autocomplete="off" autofocus>
                        <button type="button" class="kiosk-btn kiosk-btn-ghost" id="checkBookBtn" title="Cek Buku" aria-label="Cek Buku">
                            <i data-lucide="search"></i>
                        </button>
                    </div>
                </div>

                <div class="kiosk-actions kiosk-actions-center">
                    <button type="button" id="checkBookBtn2" class="kiosk-btn kiosk-btn-outline">
                        <i data-lucide="search"></i> Cek Buku
                    </button>
                    <button type="button" id="returnBookBtn" class="kiosk-btn kiosk-btn-primary">
                        <i data-lucide="undo-2"></i> Kembalikan Buku
                    </button>
                </div>

                <div id="loadingSection" class="kiosk-status kiosk-status-info hidden">
                    <i data-lucide="loader-2"></i> Memproses&hellip;
                </div>

                <div id="messageSection"></div>

                <div id="bookInfoSection" class="hidden kiosk-fade">
                    <div class="kiosk-card" style="margin:16px 0 0;">
                        <div class="kiosk-card-heading">
                            <span class="kiosk-heading-icon"><i data-lucide="book-open-text"></i></span>
                            <div>
                                <h2>Informasi Buku</h2>
                            </div>
                        </div>
                        <div class="kiosk-card-body" id="bookDetails"></div>
                    </div>
                </div>

                <div class="kiosk-divider"></div>

                <div class="kiosk-inline-flex" style="margin-bottom:12px;">
                    <h3 style="margin:0;font-size:.95rem;font-weight:700;color:#172b43;">
                        <i data-lucide="history" style="width:16px;height:16px;vertical-align:-3px;color:#1565c0;"></i>
                        Riwayat Pengembalian Terbaru
                    </h3>
                    <button type="button" id="refreshHistoryBtn" class="kiosk-btn kiosk-btn-ghost kiosk-btn-sm">
                        <i data-lucide="refresh-cw"></i> Refresh
                    </button>
                </div>
                <div id="historyList">
                    <div class="kiosk-empty">
                        <i data-lucide="clock"></i>
                        <div>Klik refresh untuk melihat riwayat pengembalian</div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    class SelfReturnApp {
        constructor() {
            this.init();
        }

        init() {
            this.bindEvents();
            this.focusInput();
            this.setupAutoScan();
        }

        bindEvents() {
            document.getElementById('checkBookBtn').addEventListener('click', () => this.checkBook());
            const check2 = document.getElementById('checkBookBtn2');
            if (check2) check2.addEventListener('click', () => this.checkBook());
            document.getElementById('returnBookBtn').addEventListener('click', () => this.returnBook());
            document.getElementById('refreshHistoryBtn').addEventListener('click', () => this.loadHistory());

            document.getElementById('barcodeInput').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') this.checkBook();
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

        focusInput() {
            document.getElementById('barcodeInput').focus();
        }

        showLoading() {
            const el = document.getElementById('loadingSection');
            el.classList.remove('hidden');
            this.hideMessage();
            this.hideBookInfo();
        }

        hideLoading() {
            document.getElementById('loadingSection').classList.add('hidden');
        }

        showMessage(message, type = 'success') {
            const messageSection = document.getElementById('messageSection');
            const ok = type === 'success';
            messageSection.innerHTML = `
                <div class="kiosk-alert kiosk-alert-${ok ? 'success' : 'error'} kiosk-fade">
                    <i data-lucide="${ok ? 'check-circle-2' : 'alert-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            if (window.lucide) lucide.createIcons();

            if (ok) {
                setTimeout(() => { messageSection.innerHTML = ''; }, 5000);
            }
        }

        hideMessage() {
            document.getElementById('messageSection').innerHTML = '';
        }

        showBookInfo(bookData) {
            const bookInfoSection = document.getElementById('bookInfoSection');
            const bookDetails = document.getElementById('bookDetails');

            let statusBadge = '';
            if (bookData.is_on_loan) {
                if (bookData.is_overdue) {
                    statusBadge = `<span class="kiosk-badge kiosk-badge-red">Terlambat ${bookData.days_overdue} hari</span>`;
                } else {
                    statusBadge = '<span class="kiosk-badge kiosk-badge-amber">Sedang Dipinjam</span>';
                }
            } else {
                statusBadge = '<span class="kiosk-badge kiosk-badge-green">Tersedia</span>';
            }

            bookDetails.innerHTML = `
                ${this.detailRow('Judul', bookData.title || 'Tidak tersedia')}
                ${this.detailRow('Pengarang', bookData.author || 'Tidak tersedia')}
                ${this.detailRow('Barcode', bookData.barcode)}
                ${this.detailRow('Status', statusBadge)}
                ${bookData.is_on_loan ? `
                    ${this.detailRow('Tanggal Pinjam', this.formatDate(bookData.loan_date))}
                    ${this.detailRow('Tanggal Kembali', this.formatDate(bookData.due_date))}
                ` : ''}
            `;

            bookInfoSection.classList.remove('hidden');
            bookInfoSection.classList.add('kiosk-fade');
        }

        detailRow(label, valueHtml) {
            return `<div class="kiosk-detail"><span>${label}</span><span>${valueHtml}</span></div>`;
        }

        hideBookInfo() {
            document.getElementById('bookInfoSection').classList.add('hidden');
        }

        async checkBook() {
            const barcode = document.getElementById('barcodeInput').value.trim();

            if (!barcode) {
                this.showMessage('Silakan masukkan barcode buku', 'error');
                this.focusInput();
                return;
            }

            this.showLoading();

            try {
                const response = await fetch('/pengembalian-mandiri/check-book', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `nomorBarcode=${encodeURIComponent(barcode)}`
                });

                const data = await response.json();

                if (data.status === 'success') {
                    this.showBookInfo(data.data);
                    this.hideMessage();
                } else {
                    this.showMessage(data.message, 'error');
                    this.hideBookInfo();
                }
            } catch (error) {
                this.showMessage('Terjadi kesalahan saat mengecek buku', 'error');
                this.hideBookInfo();
            } finally {
                this.hideLoading();
            }
        }

        async returnBook() {
            const barcode = document.getElementById('barcodeInput').value.trim();

            if (!barcode) {
                this.showMessage('Silakan masukkan barcode buku', 'error');
                this.focusInput();
                return;
            }

            this.showLoading();

            try {
                const response = await fetch('/pengembalian-mandiri/process-return', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `nomorBarcode=${encodeURIComponent(barcode)}`
                });

                const data = await response.json();

                if (data.status === 'success') {
                    let message = `Buku "${data.data.title}" berhasil dikembalikan!`;
                    if (data.data.is_late) {
                        message += ` (Terlambat ${data.data.late_days} hari)`;
                    }
                    this.showMessage(message, 'success');
                    this.hideBookInfo();
                    this.clearInput();
                    this.loadHistory();
                } else {
                    this.showMessage(data.message, 'error');
                }
            } catch (error) {
                this.showMessage('Terjadi kesalahan saat memproses pengembalian', 'error');
            } finally {
                this.hideLoading();
            }
        }

        async loadHistory() {
            try {
                const response = await fetch('/pengembalian-mandiri/history?limit=5');
                const data = await response.json();

                if (data.status === 'success') this.displayHistory(data.data);
            } catch (error) {
                console.error('Error loading history:', error);
            }
        }

        displayHistory(historyData) {
            const historyList = document.getElementById('historyList');

            if (historyData.length === 0) {
                historyList.innerHTML = `
                    <div class="kiosk-empty">
                        <i data-lucide="inbox"></i>
                        <div>Belum ada riwayat pengembalian</div>
                    </div>
                `;
                if (window.lucide) lucide.createIcons();
                return;
            }

            historyList.innerHTML = historyData.map(item => `
                <div class="kiosk-history-item kiosk-fade">
                    <div>
                        <h4>${item.Title || 'Judul tidak tersedia'}</h4>
                        <p>${item.Author || 'Pengarang tidak tersedia'}</p>
                        <p>Barcode: ${item.NomorBarcode}</p>
                    </div>
                    <div class="kiosk-right">
                        <span class="kiosk-muted" style="font-size:.73rem;">${this.formatDate(item.ActualReturn)}</span>
                        ${item.LateDays > 0 ? `<div style="margin-top:5px;"><span class="kiosk-badge kiosk-badge-red">Terlambat ${item.LateDays} hari</span></div>` : ''}
                    </div>
                </div>
            `).join('');

            if (window.lucide) lucide.createIcons();
        }

        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        clearInput() {
            document.getElementById('barcodeInput').value = '';
            this.focusInput();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        new SelfReturnApp();
    });
</script>
<?= $this->endSection('script') ?>