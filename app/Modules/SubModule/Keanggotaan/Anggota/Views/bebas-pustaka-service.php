<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style'); ?>
<style>
    .bp-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); margin-bottom: 20px; border: 1px solid #edf2f7; }
    .bp-tabs { display: flex; gap: 8px; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px; }
    .bp-tab { padding: 10px 20px; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; background: #f8fafc; color: #64748b; font-weight: 600; transition: all 0.2s; }
    .bp-tab:hover { background: #f1f5f9; color: #1e293b; }
    .bp-tab.active { background: #2563eb; color: #fff; border-color: #2563eb; box-shadow: 0 4px 10px rgba(37,99,235,0.25); }
    .bp-panel { display: none; }
    .bp-panel.active { display: block; }
    .bp-info { background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 14px; margin: 14px 0; color: #166534; }
    .bp-warn { background: #fef2f2; border: 1px solid #fca5a5; border-radius: 8px; padding: 14px; margin: 14px 0; color: #991b1b; }
    .bp-caution { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin: 14px 0; color: #92400e; }
    .bp-btn { padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .bp-btn-primary { background: #2563eb; color: #fff; }
    .bp-btn-primary:hover { background: #1d4ed8; color: #fff; }
    .bp-btn-success { background: #16a34a; color: #fff; }
    .bp-btn-success:hover { background: #15803d; color: #fff; }
    .bp-btn:disabled { opacity: .5; cursor: not-allowed; }
    .bp-form-group { margin-bottom: 16px; }
    .bp-form-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 13px; color: #334155; }
    .bp-form-group input, .bp-form-group textarea { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
    .bp-form-group input:focus, .bp-form-group textarea:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
    .bp-item { background: #ffffff; border-left: 3px solid #dc2626; padding: 10px 14px; margin-bottom: 8px; border-radius: 4px; font-size: 13px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="container-fluid px-0">

    <?= view('Anggota\Views\section\bebas-pustaka-nav', ['activeNav' => 'service']) ?>

    <div class="bp-card">
        <div class="bp-tabs">
            <div class="bp-tab active" data-tab="anggota">
                <i class="fa fa-id-card-o mr-1"></i> Anggota Perpustakaan
            </div>
            <div class="bp-tab" data-tab="nonanggota">
                <i class="fa fa-user-o mr-1"></i> Non-Anggota / Umum
            </div>
        </div>

        <!-- TAB ANGGOTA -->
        <div class="bp-panel active" id="panel-anggota">
            <div class="bp-form-group">
                <label>Nomor Anggota</label>
                <div style="display:flex; gap:10px;">
                    <input type="text" id="bp_member_no" placeholder="Masukkan nomor anggota lalu tekan Cek / Enter..." style="flex:1;">
                    <button type="button" class="bp-btn bp-btn-primary" id="bp_btn_cek">
                        <i class="fa fa-search mr-1"></i> Cek Status
                    </button>
                </div>
            </div>

            <div id="bp_loading" style="display:none;" class="text-center py-4 text-muted">
                <i class="fa fa-spinner fa-spin fa-2x mb-2"></i>
                <div>Memeriksa riwayat pinjaman & denda anggota...</div>
            </div>

            <div id="bp_member_info" style="display:none;">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered bg-light">
                        <tbody>
                            <tr>
                                <th width="180" class="text-muted">Nama Lengkap</th>
                                <td id="bp_nama" class="font-weight-bold text-dark"></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nomor Anggota</th>
                                <td id="bp_no" class="font-weight-bold text-primary font-monospace"></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Jenis Anggota</th>
                                <td id="bp_jenis"></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Identitas (KTP/NIK)</th>
                                <td id="bp_identitas"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Keperluan -->
                <div class="bp-form-group">
                    <label>Keperluan Penerbitan (Opsional)</label>
                    <input type="text" id="bp_keperluan_member" placeholder="Contoh: Bebas tanggungan kelulusan / wisuda / pindah instansi">
                </div>

                <!-- Hasil Validasi -->
                <div id="bp_validation_result"></div>

                <div class="mt-3">
                    <button type="button" class="bp-btn bp-btn-success" id="bp_btn_cetak" disabled>
                        <i class="fa fa-print mr-1"></i> Terbitkan & Cetak Sertifikat Bebas Pustaka
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB NON-ANGGOTA -->
        <div class="bp-panel" id="panel-nonanggota">
            <form method="POST" action="<?= base_url('anggota/bebas-pustaka/non-member') ?>" target="_blank">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="bp-form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" name="nama" placeholder="Nama lengkap penerima surat" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bp-form-group">
                            <label>No. Identitas (KTP / NIK / Kartu Pegawai) *</label>
                            <input type="text" name="identitas" placeholder="Nomor identitas resmi" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="bp-form-group">
                            <label>Alamat / Tempat Tinggal</label>
                            <input type="text" name="alamat" placeholder="Alamat lengkap">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bp-form-group">
                            <label>Instansi / Lembaga / Sekolah</label>
                            <input type="text" name="instansi" placeholder="Nama instansi (jika ada)">
                        </div>
                    </div>
                </div>

                <div class="bp-form-group">
                    <label>Keperluan Surat</label>
                    <textarea name="keperluan" rows="3" placeholder="Contoh: Keperluan bebas pustaka magang / penelitian / pendaftaran"></textarea>
                </div>

                <button type="submit" class="bp-btn bp-btn-primary">
                    <i class="fa fa-print mr-1"></i> Terbitkan & Cetak Sertifikat Non-Anggota
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
    // Tab switching
    $('.bp-tab').on('click', function() {
        $('.bp-tab').removeClass('active');
        $(this).addClass('active');
        $('.bp-panel').removeClass('active');
        $('#panel-' + $(this).data('tab')).addClass('active');
    });

    var selectedMemberId = null;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function doCheckMember() {
        var no = $('#bp_member_no').val().trim();
        if (!no) {
            alert('Silakan masukkan nomor anggota.');
            return;
        }

        $('#bp_loading').show();
        $('#bp_member_info').hide();
        $('#bp_validation_result').empty();
        $('#bp_btn_cetak').prop('disabled', true);

        $.ajax({
            url: '<?= base_url('anggota/bebas-pustaka/check') ?>/' + encodeURIComponent(no),
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                $('#bp_loading').hide();
                if (!res.success) {
                    alert(res.message || 'Anggota tidak ditemukan.');
                    return;
                }

                var m = res.member;
                selectedMemberId = m.ID;
                $('#bp_nama').text(m.Fullname || m.FullName || '-');
                $('#bp_no').text(m.MemberNo || '-');
                $('#bp_jenis').text(m.JenisAnggota || '-');
                $('#bp_identitas').text(m.IdentityNo || '-');
                $('#bp_member_info').show();

                var canPrint = true;
                var html = '';

                // 1. Cek pinjaman aktif
                if (res.has_outstanding) {
                    canPrint = false;
                    html += '<div class="bp-warn">';
                    html += '<div class="font-weight-bold mb-2"><i class="fa fa-times-circle mr-1"></i> Masih Ada ' + res.count + ' Koleksi Belum Dikembalikan:</div>';
                    res.items.forEach(function(it) {
                        html += '<div class="bp-item">';
                        html += '<strong>' + (it.Title || '-') + '</strong><br>';
                        html += '<span class="text-muted">Barcode: ' + (it.NomorBarcode || '-') + ' | Jatuh Tempo: ' + (it.DueDate || '-') + '</span>';
                        html += '</div>';
                    });
                    html += '</div>';
                }

                // 2. Cek denda
                var totalDenda = parseFloat(res.total_denda || 0);
                var toleransi = parseFloat(res.toleransi_denda || 0);

                if (totalDenda > toleransi) {
                    canPrint = false;
                    html += '<div class="bp-warn">';
                    html += '<div class="font-weight-bold mb-1"><i class="fa fa-exclamation-triangle mr-1"></i> Terdapat Denda Melebihi Toleransi:</div>';
                    html += '<div>Total denda belum dibayar: <strong>' + formatRupiah(totalDenda) + '</strong> (Toleransi sistem: ' + formatRupiah(toleransi) + ').</div>';
                    html += '<small class="d-block mt-1">Harap melunasi denda keterlambatan terlebih dahulu sebelum menerbitkan surat bebas pustaka.</small>';
                    html += '</div>';
                } else if (totalDenda > 0 && totalDenda <= toleransi) {
                    html += '<div class="bp-caution">';
                    html += '<div class="font-weight-bold mb-1"><i class="fa fa-info-circle mr-1"></i> Catatan Denda (Dalam Batas Toleransi):</div>';
                    html += '<div>Terdapat sisa denda sebesar <strong>' + formatRupiah(totalDenda) + '</strong>, namun masih dalam batas toleransi (' + formatRupiah(toleransi) + '). Sertifikat dapat tetap diterbitkan.</div>';
                    html += '</div>';
                }

                // 3. Status Sukses jika lolos
                if (canPrint) {
                    html += '<div class="bp-info">';
                    html += '<div class="font-weight-bold mb-1"><i class="fa fa-check-circle mr-1"></i> Memenuhi Syarat Bebas Pustaka</div>';
                    html += '<div>Anggota tidak memiliki tunggakan peminjaman koleksi dan denda telah memenuhi ketentuan. Surat keterangan siap diterbitkan.</div>';
                    html += '</div>';
                }

                $('#bp_validation_result').html(html);
                $('#bp_btn_cetak').prop('disabled', !canPrint);
            },
            error: function() {
                $('#bp_loading').hide();
                alert('Gagal menghubungi server untuk verifikasi.');
            }
        });
    }

    $('#bp_btn_cek').on('click', doCheckMember);
    $('#bp_member_no').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            doCheckMember();
        }
    });

    $('#bp_btn_cetak').on('click', function() {
        if (selectedMemberId) {
            var keperluan = $('#bp_keperluan_member').val().trim();
            var printUrl = '<?= base_url('anggota/bebaspustaka') ?>/' + selectedMemberId + '?keperluan=' + encodeURIComponent(keperluan);
            window.open(printUrl, '_blank');
        }
    });
</script>
<?= $this->endSection('script'); ?>