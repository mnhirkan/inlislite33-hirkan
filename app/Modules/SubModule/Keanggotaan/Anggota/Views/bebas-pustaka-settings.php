<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style'); ?>
<style>
    .bp-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); margin-bottom: 24px; border: 1px solid #edf2f7; }
    .bp-section-title { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 18px; padding-bottom: 8px; border-bottom: 2px solid #f1f5f9; display: flex; align-items: center; gap: 8px; }
    .bp-section-title i { color: #2563eb; }
    .bp-help { font-size: 12px; color: #64748b; margin-top: 4px; }
    .token-badge { display: inline-block; padding: 2px 6px; background: #e0f2fe; color: #0369a1; border-radius: 4px; font-size: 11px; font-family: monospace; cursor: pointer; margin-right: 4px; }
    .token-badge:hover { background: #bae6fd; }
    .kop-preview-box { border: 2px dashed #cbd5e1; border-radius: 8px; padding: 12px; text-align: center; background: #f8fafc; }
    .kop-preview-img { max-height: 120px; max-width: 100%; object-fit: contain; }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="container-fluid px-0">

    <?= view('Anggota\Views\section\bebas-pustaka-nav', ['activeNav' => 'settings']) ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle mr-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-triangle mr-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('anggota/bebas-pustaka/settings/save') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row">
            <!-- KOLOM KIRI: Penomoran & Pejabat -->
            <div class="col-lg-6">
                <!-- Penomoran Surat -->
                <div class="bp-card">
                    <div class="bp-section-title">
                        <i class="fa fa-hashtag"></i> Format Nomor Surat
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Format Pola Penomoran</label>
                        <input type="text" name="BebasPustaka_NomorFormat" id="format_nomor" class="form-control" value="<?= esc($settings['BebasPustaka_NomorFormat'] ?? 'BP-{YYYYMMDD}-{SEQ}') ?>" required>
                        <div class="bp-help mt-2">
                            Token yang tersedia: 
                            <span class="token-badge" onclick="insertToken('{YYYY}')">{YYYY}</span>
                            <span class="token-badge" onclick="insertToken('{MM}')">{MM}</span>
                            <span class="token-badge" onclick="insertToken('{DD}')">{DD}</span>
                            <span class="token-badge" onclick="insertToken('{YYYYMMDD}')">{YYYYMMDD}</span>
                            <span class="token-badge" onclick="insertToken('{SEQ}')">{SEQ}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Digit Nomor Urut {SEQ}</label>
                                <input type="number" name="BebasPustaka_NomorSeqDigit" id="seq_digit" class="form-control" min="1" max="6" value="<?= esc($settings['BebasPustaka_NomorSeqDigit'] ?? '3') ?>">
                                <div class="bp-help">Contoh: 3 digit = 001, 4 digit = 0001</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Pratinjau Hasil</label>
                                <div id="preview_nomor" class="p-2 rounded bg-light font-weight-bold text-primary font-monospace" style="border: 1px solid #e2e8f0; min-height: 38px; display:flex; align-items:center;">
                                    BP-<?= date('Ymd') ?>-001
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pejabat Penandatangan -->
                <div class="bp-card">
                    <div class="bp-section-title">
                        <i class="fa fa-user-circle-o"></i> Pejabat Penandatangan
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Pejabat</label>
                        <input type="text" name="BebasPustaka_PejabatNama" class="form-control" value="<?= esc($settings['BebasPustaka_PejabatNama'] ?? '') ?>" placeholder="Nama lengkap dan gelar penandatangan" required>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">NIP / NIK Pejabat</label>
                                <input type="text" name="BebasPustaka_PejabatNIP" class="form-control" value="<?= esc($settings['BebasPustaka_PejabatNIP'] ?? '-') ?>" placeholder="Masukkan NIP atau strip (-)">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Jabatan</label>
                                <input type="text" name="BebasPustaka_PejabatJabatan" class="form-control" value="<?= esc($settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan') ?>" placeholder="Kepala Perpustakaan">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Kota Penerbitan</label>
                        <input type="text" name="BebasPustaka_Kota" class="form-control" value="<?= esc($settings['BebasPustaka_Kota'] ?? 'Mataram') ?>" placeholder="Nama kota domisili perpustakaan">
                        <div class="bp-help">Nama kota yang akan dicantumkan sebelum tanggal tanda tangan surat.</div>
                    </div>
                </div>

                <!-- Aturan & Toleransi -->
                <div class="bp-card">
                    <div class="bp-section-title">
                        <i class="fa fa-shield"></i> Aturan Validasi & Verifikasi
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Toleransi Denda (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="number" name="BebasPustaka_ToleransiDenda" class="form-control" value="<?= esc($settings['BebasPustaka_ToleransiDenda'] ?? '0') ?>" min="0" step="500">
                                </div>
                                <div class="bp-help">Bila 0, anggota tidak boleh memiliki sisa denda apapun.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Masa Berlaku (Hari)</label>
                                <div class="input-group">
                                    <input type="number" name="BebasPustaka_MasaBerlakuHari" class="form-control" value="<?= esc($settings['BebasPustaka_MasaBerlakuHari'] ?? '30') ?>" min="1" max="365">
                                    <div class="input-group-append"><span class="input-group-text">Hari</span></div>
                                </div>
                                <div class="bp-help">Dihitung otomatis sejak tanggal terbit surat.</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">QR Code Verifikasi Publik</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="enable_qr" name="BebasPustaka_EnableQR" value="1" <?= ($settings['BebasPustaka_EnableQR'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal" for="enable_qr">Cetak QR Code verifikasi pada sertifikat (bisa discan publik untuk cek keaslian)</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Redaksi Surat & Kop -->
            <div class="col-lg-6">
                <!-- Redaksi Surat -->
                <div class="bp-card">
                    <div class="bp-section-title">
                        <i class="fa fa-edit"></i> Redaksi Teks Surat
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Pembuka</label>
                        <textarea name="BebasPustaka_RedaksiPembuka" class="form-control" rows="2"><?= esc($settings['BebasPustaka_RedaksiPembuka'] ?? 'Saya yang bertanda tangan di bawah ini menerangkan bahwa :') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Pernyataan Bebas Pustaka</label>
                        <textarea name="BebasPustaka_RedaksiPernyataan" class="form-control" rows="3"><?= esc($settings['BebasPustaka_RedaksiPernyataan'] ?? 'Telah terbebas dari tanggungan / tunggakan peminjaman koleksi dan denda keterlambatan di {NAMA_PERPUSTAKAAN}.') ?></textarea>
                        <div class="bp-help">Token otomatis: <span class="token-badge">{NAMA_PERPUSTAKAAN}</span> diganti dengan nama perpustakaan di master setting.</div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Penutup</label>
                        <textarea name="BebasPustaka_RedaksiPenutup" class="form-control" rows="2"><?= esc($settings['BebasPustaka_RedaksiPenutup'] ?? 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Syarat & Ketentuan Tambahan (Opsional)</label>
                        <textarea name="BebasPustaka_SyaratKetentuan" class="form-control" rows="2" placeholder="Catatan tambahan di bagian bawah sertifikat jika diperlukan"><?= esc($settings['BebasPustaka_SyaratKetentuan'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Kop Surat -->
                <div class="bp-card">
                    <div class="bp-section-title">
                        <i class="fa fa-picture-o"></i> Kop Surat Kustom (Gambar)
                    </div>
                    <p class="text-muted small">Jika gambar kop surat diunggah, kop surat ini akan digunakan sebagai header sertifikat PDF. Jika kosong, sistem menggunakan teks kop resmi default perpustakaan.</p>

                    <?php if (!empty($settings['BebasPustaka_KopSurat'])): ?>
                        <div class="kop-preview-box mb-3">
                            <img src="<?= base_url('uploads/bebas-pustaka/' . $settings['BebasPustaka_KopSurat']) ?>" class="kop-preview-img" alt="Kop Surat">
                            <div class="mt-2">
                                <span class="badge badge-success"><i class="fa fa-check mr-1"></i> Kop Kustom Aktif</span>
                                <button type="button" class="btn btn-outline-danger btn-xs ml-2" id="btn_delete_kop">
                                    <i class="fa fa-trash mr-1"></i> Hapus Kop Kustom
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="kop-preview-box mb-3 text-muted">
                            <i class="fa fa-file-image-o fa-2x mb-2 d-block text-secondary"></i>
                            <small>Belum ada gambar kop kustom. Menggunakan kop standar sistem.</small>
                        </div>
                    <?php endif; ?>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Unggah Gambar Kop Baru (PNG/JPG, maks 2MB)</label>
                        <div class="custom-file">
                            <input type="file" name="kop_image" class="custom-file-input" id="kop_image" accept="image/png,image/jpeg,image/jpg">
                            <label class="custom-file-label" for="kop_image">Pilih file kop surat...</label>
                        </div>
                        <div class="bp-help">Rekomendasi ukuran: lebar 800-1200px, rasio tinggi proporsional (~120-180px).</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bp-card text-right">
            <a href="<?= base_url('anggota/bebas-pustaka') ?>" class="btn btn-secondary mr-2">
                <i class="fa fa-times mr-1"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 font-weight-bold shadow-sm">
                <i class="fa fa-save mr-1"></i> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
    // Custom file input label update
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Pilih file kop surat...');
    });

    // Real-time preview format nomor
    function updatePreviewNomor() {
        var format = $('#format_nomor').val() || 'BP-{YYYYMMDD}-{SEQ}';
        var digit = parseInt($('#seq_digit').val()) || 3;
        var seq = '1'.padStart(digit, '0');

        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var yyyymmdd = '' + yyyy + mm + dd;

        var result = format
            .replace(/{YYYY}/g, yyyy)
            .replace(/{MM}/g, mm)
            .replace(/{DD}/g, dd)
            .replace(/{YYYYMMDD}/g, yyyymmdd)
            .replace(/{SEQ}/g, seq);

        $('#preview_nomor').text(result);
    }

    $('#format_nomor, #seq_digit').on('input change', updatePreviewNomor);
    updatePreviewNomor();

    function insertToken(token) {
        var input = $('#format_nomor');
        var val = input.val();
        input.val(val + token).focus();
        updatePreviewNomor();
    }

    // Hapus kop surat via AJAX
    $('#btn_delete_kop').on('click', function() {
        if (!confirm('Hapus kop surat kustom dan kembali ke kop teks standar?')) return;
        $.ajax({
            url: '<?= base_url('anggota/bebas-pustaka/settings/delete-kop') ?>',
            type: 'POST',
            data: { <?= csrf_token() ?>: '<?= csrf_hash() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message || 'Gagal menghapus kop surat.');
                }
            },
            error: function() {
                alert('Terjadi kesalahan jaringan.');
            }
        });
    });
</script>
<?= $this->endSection('script'); ?>
