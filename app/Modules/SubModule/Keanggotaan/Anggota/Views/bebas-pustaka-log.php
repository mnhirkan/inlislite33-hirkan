<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style'); ?>
<style>
    .bp-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 12px rgba(0,0,0,.06); margin-bottom: 20px; border: 1px solid #edf2f7; }
    .stat-card { background: #fff; border-radius: 10px; padding: 16px; border: 1px solid #edf2f7; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
    .stat-val { font-size: 24px; font-weight: 700; color: #1e293b; line-height: 1.2; }
    .stat-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-icon { width: 44px; height: 44px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .stat-blue .stat-icon { background: #eff6ff; color: #2563eb; }
    .stat-green .stat-icon { background: #f0fdf4; color: #16a34a; }
    .stat-amber .stat-icon { background: #fffbeb; color: #d97706; }
    .stat-red .stat-icon { background: #fef2f2; color: #dc2626; }
    .table-bp th { background: #f8fafc; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; border-top: none; }
    .table-bp td { vertical-align: middle !important; font-size: 13px; }
    .badge-status { font-size: 11px; padding: 4px 8px; border-radius: 6px; font-weight: 600; }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="container-fluid px-0">

    <?= view('Anggota\Views\section\bebas-pustaka-nav', ['activeNav' => 'log']) ?>

    <!-- STATS SUMMARY -->
    <div class="row mb-4">
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="stat-card stat-blue">
                <div>
                    <div class="stat-val"><?= (int)($stats['total'] ?? 0) ?></div>
                    <div class="stat-label">Total Diterbitkan</div>
                </div>
                <div class="stat-icon"><i class="fa fa-files-o"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="stat-card stat-green">
                <div>
                    <div class="stat-val"><?= (int)($stats['aktif'] ?? 0) ?></div>
                    <div class="stat-label">Surat Aktif</div>
                </div>
                <div class="stat-icon"><i class="fa fa-check-circle-o"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="stat-card stat-amber">
                <div>
                    <div class="stat-val"><?= (int)($stats['today'] ?? 0) ?></div>
                    <div class="stat-label">Terbit Hari Ini</div>
                </div>
                <div class="stat-icon"><i class="fa fa-calendar-check-o"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card stat-red">
                <div>
                    <div class="stat-val"><?= (int)($stats['batal'] ?? 0) ?></div>
                    <div class="stat-label">Dibatalkan</div>
                </div>
                <div class="stat-icon"><i class="fa fa-ban"></i></div>
            </div>
        </div>
    </div>

    <!-- FILTER & SEARCH -->
    <div class="bp-card">
        <form method="GET" action="<?= base_url('anggota/bebas-pustaka/log') ?>">
            <div class="row align-items-end">
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control form-control-sm" value="<?= esc($filters['tgl_mulai'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control form-control-sm" value="<?= esc($filters['tgl_selesai'] ?? '') ?>">
                </div>
                <div class="col-md-2 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="all" <?= ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' ?>>Semua Status</option>
                        <option value="aktif" <?= ($filters['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="batal" <?= ($filters['status'] ?? '') === 'batal' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Kata Kunci</label>
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="No. surat, nama, no. anggota..." value="<?= esc($filters['q'] ?? '') ?>">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm btn-block">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- TABEL LOG -->
    <div class="bp-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="font-weight-bold mb-0 text-dark">Riwayat Log Penerbitan Bebas Pustaka</h6>
            <span class="badge badge-secondary"><?= count($logs) ?> Catatan Ditemukan</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bp mb-0">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>Nomor Surat</th>
                        <th>Penerima</th>
                        <th>Tgl Terbit</th>
                        <th>Berlaku Hingga</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fa fa-info-circle mr-1"></i> Belum ada riwayat penerbitan bebas pustaka.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $i => $l): ?>
                            <?php
                            $isExpired = (!empty($l->tgl_berlaku_hingga) && strtotime($l->tgl_berlaku_hingga) < strtotime(date('Y-m-d')));
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div class="font-weight-bold text-primary"><?= esc($l->nomor_surat) ?></div>
                                    <small class="text-muted font-monospace"><i class="fa fa-qrcode mr-1"></i><?= substr($l->token_verifikasi, 0, 8) ?>...</small>
                                </td>
                                <td>
                                    <div class="font-weight-bold"><?= esc($l->nama) ?></div>
                                    <small class="text-muted">
                                        <?= esc($l->tipe_subjek === 'anggota' ? 'Anggota: ' . ($l->no_anggota ?: '-') : 'Non-Anggota / NIK: ' . ($l->identitas ?: '-')) ?>
                                    </small>
                                </td>
                                <td><?= date('d M Y', strtotime($l->tgl_terbit)) ?></td>
                                <td>
                                    <?php if (!empty($l->tgl_berlaku_hingga)): ?>
                                        <span class="<?= $isExpired ? 'text-danger font-weight-bold' : '' ?>">
                                            <?= date('d M Y', strtotime($l->tgl_berlaku_hingga)) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= esc($l->petugas ?: '-') ?></small></td>
                                <td>
                                    <?php if ($l->status === 'batal'): ?>
                                        <span class="badge badge-danger badge-status"><i class="fa fa-ban mr-1"></i> Dibatalkan</span>
                                    <?php elseif ($isExpired): ?>
                                        <span class="badge badge-warning badge-status"><i class="fa fa-clock-o mr-1"></i> Kedaluwarsa</span>
                                    <?php else: ?>
                                        <span class="badge badge-success badge-status"><i class="fa fa-check mr-1"></i> Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <!-- Cetak Ulang PDF -->
                                        <a href="<?= base_url('anggota/bebas-pustaka/reprint/' . $l->id) ?>" target="_blank" class="btn btn-outline-primary" title="Cetak Ulang / Download PDF">
                                            <i class="fa fa-print"></i>
                                        </a>

                                        <!-- QR & Link Verifikasi -->
                                        <button type="button" class="btn btn-outline-info btn-show-verify" 
                                            data-nomor="<?= esc($l->nomor_surat) ?>"
                                            data-nama="<?= esc($l->nama) ?>"
                                            data-token="<?= esc($l->token_verifikasi) ?>"
                                            data-url="<?= base_url('anggota/bebas-pustaka/verify/' . $l->token_verifikasi) ?>"
                                            title="Lihat Link & QR Verifikasi">
                                            <i class="fa fa-qrcode"></i>
                                        </button>

                                        <!-- Kirim WA -->
                                        <button type="button" class="btn btn-outline-success btn-open-wa"
                                            data-nama="<?= esc($l->nama) ?>"
                                            data-nomor="<?= esc($l->nomor_surat) ?>"
                                            data-url="<?= base_url('anggota/bebas-pustaka/verify/' . $l->token_verifikasi) ?>"
                                            data-tgl="<?= date('d/m/Y', strtotime($l->tgl_terbit)) ?>"
                                            title="Kirim via WhatsApp">
                                            <i class="fa fa-whatsapp"></i>
                                        </button>

                                        <!-- Batalkan Surat -->
                                        <?php if ($l->status !== 'batal'): ?>
                                            <button type="button" class="btn btn-outline-danger btn-cancel-cert"
                                                data-id="<?= $l->id ?>"
                                                data-nomor="<?= esc($l->nomor_surat) ?>"
                                                title="Batalkan Surat">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL VERIFIKASI QR -->
<div class="modal fade" id="modalVerify" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><i class="fa fa-qrcode mr-2 text-primary"></i>Verifikasi Dokumen</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="modal_qr_container" class="mb-3"></div>
                <h6 class="font-weight-bold mb-1" id="modal_verify_nomor"></h6>
                <p class="text-muted small mb-3" id="modal_verify_nama"></p>

                <div class="input-group mb-2">
                    <input type="text" id="modal_verify_url" class="form-control form-control-sm" readonly>
                    <div class="input-group-append">
                        <button class="btn btn-primary btn-sm" id="btn_copy_verify_url" type="button">
                            <i class="fa fa-copy mr-1"></i> Salin
                        </button>
                    </div>
                </div>
                <small class="text-muted d-block">Tautan ini dapat diakses oleh publik untuk memverifikasi keaslian surat secara daring.</small>
            </div>
        </div>
    </div>
</div>

<!-- MODAL WA -->
<div class="modal fade" id="modalWA" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><i class="fa fa-whatsapp mr-2 text-success"></i>Kirim Notifikasi WhatsApp</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="font-weight-bold small">Nomor WhatsApp Penerima</label>
                    <input type="text" id="wa_phone" class="form-control" placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold small">Pesan</label>
                    <textarea id="wa_text" class="form-control" rows="5"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success btn-sm" id="btn_send_wa_now">
                    <i class="fa fa-paper-plane mr-1"></i> Buka WhatsApp Web / App
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PEMBATALAN -->
<div class="modal fade" id="modalCancel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-danger"><i class="fa fa-ban mr-2"></i>Batalkan Surat Bebas Pustaka</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin membatalkan surat <strong id="cancel_nomor_label"></strong>? Surat yang dibatalkan akan ditandai sebagai TIDAK BERLAKU pada halaman verifikasi.</p>
                <div class="form-group">
                    <label class="font-weight-bold small">Alasan Pembatalan *</label>
                    <textarea id="cancel_alasan" class="form-control" rows="3" placeholder="Contoh: Terjadi kesalahan pengetikan nama / ada buku yang belum kembali" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-danger btn-sm" id="btn_confirm_cancel">
                    <i class="fa fa-check mr-1"></i> Konfirmasi Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<!-- QRCode generator JS via CDN if needed for modal display -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    // QR Modal
    $('.btn-show-verify').on('click', function() {
        var nomor = $(this).data('nomor');
        var nama = $(this).data('nama');
        var url = $(this).data('url');

        $('#modal_verify_nomor').text(nomor);
        $('#modal_verify_nama').text('Penerima: ' + nama);
        $('#modal_verify_url').val(url);

        $('#modal_qr_container').empty();
        new QRCode(document.getElementById('modal_qr_container'), {
            text: url,
            width: 160,
            height: 160,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });

        $('#modalVerify').modal('show');
    });

    $('#btn_copy_verify_url').on('click', function() {
        var copyText = document.getElementById("modal_verify_url");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
        $(this).html('<i class="fa fa-check mr-1"></i> Tersalin!');
        setTimeout(() => {
            $('#btn_copy_verify_url').html('<i class="fa fa-copy mr-1"></i> Salin');
        }, 2000);
    });

    // WA Modal
    $('.btn-open-wa').on('click', function() {
        var nama = $(this).data('nama');
        var nomor = $(this).data('nomor');
        var url = $(this).data('url');
        var tgl = $(this).data('tgl');

        var template = 'Halo ' + nama + ',\n\n' +
            'Surat Keterangan Bebas Pustaka Anda telah diterbitkan dengan nomor: ' + nomor + ' pada tanggal ' + tgl + '.\n\n' +
            'Anda dapat memeriksa keaslian dan status dokumen melalui tautan resmi perpustakaan berikut:\n' + url + '\n\n' +
            'Terima kasih telah memanfaatkan layanan perpustakaan.';

        $('#wa_phone').val('');
        $('#wa_text').val(template);
        $('#modalWA').modal('show');
    });

    $('#btn_send_wa_now').on('click', function() {
        var phone = $('#wa_phone').val().replace(/[^0-9]/g, '');
        if (phone.startsWith('0')) {
            phone = '62' + phone.substring(1);
        }
        var text = encodeURIComponent($('#wa_text').val());
        var waUrl = phone ? ('https://api.whatsapp.com/send?phone=' + phone + '&text=' + text) : ('https://api.whatsapp.com/send?text=' + text);
        window.open(waUrl, '_blank');
        $('#modalWA').modal('hide');
    });

    // Pembatalan
    var targetCancelId = null;
    $('.btn-cancel-cert').on('click', function() {
        targetCancelId = $(this).data('id');
        var nomor = $(this).data('nomor');
        $('#cancel_nomor_label').text(nomor);
        $('#cancel_alasan').val('');
        $('#modalCancel').modal('show');
    });

    $('#btn_confirm_cancel').on('click', function() {
        var alasan = $('#cancel_alasan').val().trim();
        if (!alasan) {
            alert('Silakan masukkan alasan pembatalan.');
            return;
        }

        $.ajax({
            url: '<?= base_url('anggota/bebas-pustaka/cancel') ?>/' + targetCancelId,
            type: 'POST',
            data: {
                alasan: alasan,
                <?= csrf_token() ?>: '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#modalCancel').modal('hide');
                    location.reload();
                } else {
                    alert(res.message || 'Gagal membatalkan surat.');
                }
            },
            error: function() {
                alert('Terjadi kesalahan jaringan.');
            }
        });
    });
</script>
<?= $this->endSection('script'); ?>
