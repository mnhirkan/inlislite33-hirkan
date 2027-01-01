<?php
$request = service('request');
$slug = $request->getGet('slug');
$branch_id = $request->getGet('branch_id');

/**
 * Daftar aksi massal.
 * Aksi cetak-label memunculkan panel tambahan (jenis kertas + model).
 */
$actions = [
    'cetak-label'         => 'Cetak Label',
    'karantina-eksemplar' => 'Karantina Eksemplar',
];

/**
 * Konfigurasi lengkap semua jenis kertas beserta model-model label-nya.
 *
 * Format:
 *   'paper_size_key' => [
 *       'label'  => 'Nama tampilan di dropdown',
 *       'group'  => 'Nama group optgroup',
 *       'models' => [
 *           'template_key' => 'Label model',
 *       ]
 *   ]
 *
 * template_key = nama file view tanpa prefix path dan tanpa .php
 * Contoh: 'cetak-label-a4-1' → Views/template/cetak-label-a4-1.php
 */
$paper_size_config = [
    'a4' => [
        'label'  => 'Kertas A4',
        'group'  => 'Kertas A4',
        'models' => [
            'cetak-label-a4-1'        => 'Call Number + Barcode',
            'cetak-label-a4-3'        => 'Call Number + Barcode Warna',
            'cetak-label-a4-qrcode'   => 'A4 QR Code',
            'cetak-label-a4-4-qrcode' => 'A4 QR Code Warna',
        ],
    ],
    'label-roll' => [
        'label'  => 'Kertas Label Roll',
        'group'  => 'Kertas Label Roll',
        'models' => [
            'cetak-label-lr1' => 'Model LR1 (No. Panggil + Barcode)',
            'cetak-label-lr2' => 'Model LR2 (No. Panggil + Barcode)',
            'cetak-label-lr3' => 'Model LR3 (No. Panggil + Barcode + 1 Warna)',
            'cetak-label-lr4' => 'Model LR4 (No. Panggil + Barcode + 1 Warna)',
            'cetak-label-lr5' => 'Model LR5 (No. Panggil Tanpa Barcode)',
            'cetak-label-lr6' => 'Model LR6 (No. Panggil Tanpa Barcode + 1 Warna)',
        ],
    ],
    'barcode-roll' => [
        'label'  => 'Kertas Barcode Roll',
        'group'  => 'Kertas Label Roll',
        'models' => [
            'cetak-label-br1' => 'Model BR1 (Barcode)',
            'cetak-label-br2' => 'Model BR2 (Barcode + Judul)',
        ],
    ],
    'label-tj121' => [
        'label'  => 'Kertas Label Tom & Jerry 121',
        'group'  => 'Kertas Label Stiker',
        'models' => [
            'cetak-label-tj121-1' => 'Model TJ121-1 (No. Panggil + Barcode)',
            'cetak-label-tj121-2' => 'Model TJ121-2 (No. Panggil + Barcode)',
        ],
    ],
    'f4' => [
        'label'  => 'Kertas F4 / Folio',
        'group'  => 'Kertas F4 / Folio',
        'models' => [
            'cetak-label-f4-qrcode'   => 'F4 QR Code',
            'cetak-label-f4-4-qrcode' => 'F4 QR Code Warna',
        ],
    ],

];

// Encode ke JSON agar bisa dikonsumsi JavaScript tanpa request AJAX tambahan
$paper_size_json = json_encode($paper_size_config, JSON_UNESCAPED_UNICODE);
?>
<?= $this->extend('App\Views\layout\katalog'); ?>

<?= $this->section('style'); ?>
<style>
    #cetak_panel .input-group-prepend .btn,
    .aksi-bar .input-group-prepend .btn {
        height     : 38px;
        line-height: 1;
        white-space: nowrap;
        font-size  : 13px;
    }
    .app-page-title .page-title-icon {
        padding: 0; width: 50px; height: 50px;
    }
    #tbl_data { font-size: .8125rem; width: 100% !important; table-layout: auto; }
    #tbl_data td { vertical-align: middle; }
    table.dataTable#tbl_data thead th,
    table.dataTable#tbl_data thead td { font-size: .8125rem !important; white-space: nowrap; }
    table.dataTable#tbl_data tbody td { font-size: .8125rem !important; }
    #tbl_data .btn { font-size: .75rem; padding: .2rem .5rem; }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: .375rem .75rem; margin: 0 2px;
        border: 1px solid #dee2e6; border-radius: .375rem;
        background: #fff; color: #475569 !important;
        font-size: .875rem; cursor: pointer;
        transition: all .15s ease;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9; border-color: #cbd5e1;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #5e72e4; border-color: #5e72e4;
        color: #fff !important; font-weight: 600;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #4a5bd6;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: .4; cursor: default;
    }
    .dataTables_wrapper .dataTables_info {
        padding-top: .5rem; font-size: .875rem; color: #64748b;
    }
    .dataTables_wrapper .dataTables_length label {
        font-size: .875rem; color: #475569;
    }
    .dataTables_wrapper .dataTables_length select {
        padding: .25rem 2rem .25rem .5rem; border: 1px solid #dee2e6;
        border-radius: .375rem; font-size: .875rem; background: #fff;
    }
    .dataTables_wrapper .dataTables_filter input {
        padding: .375rem .75rem; border: 1px solid #dee2e6;
        border-radius: .375rem; font-size: .875rem;
        background: #fff; min-width: 200px;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none; border-color: #5e72e4; box-shadow: 0 0 0 2px rgba(94,114,228,.15);
    }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>

    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-server icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Eksemplar
                    <div class="page-title-subheading">Daftar semua Eksemplar</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item" aria-current="page">Eksemplar</li>
                    </ol>
                </nav>
            </div>

        </div>
    </div>

    <div class="main-card mb-3 card">

        <!-- ── Card Header ──────────────────────────────────────────────── -->
        <div class="card-header">
            <i class="header-icon lnr-list icon-gradient bg-plum-plate"></i>
            Daftar Eksemplar
            <div class="btn-actions-pane-right actions-icon-btn" style="margin-left:auto; display:flex; gap:6px;">
                <a href="<?= base_url('eksemplar/keranjang') ?>" class="btn btn-warning">
                    <i class="fa fa-shopping-basket"></i> Keranjang Koleksi
                </a>
                <a href="<?= base_url('karantina-eksemplar') ?>" class="btn btn-secondary">
                    <i class="fa fa-lock"></i> Karantina
                </a>
                <?php if (is_allowed('eksemplar/create')) : ?>
                    <a href="<?= base_url('eksemplar/create?slug=' . $slug) ?>" class="btn btn-success">
                        <i class="fa fa-plus"></i> Tambah Eksemplar
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Card Footer: Panel Aksi Massal ──────────────────────────── -->
        <div class="card-footer">

            <!-- ── Baris 1: Pilih Aksi + Tombol Proses ── -->
            <div class="d-flex align-items-center flex-wrap" style="gap:6px; padding: 8px 0 4px 0;">
                <div class="input-group" style="width:280px; flex-shrink:0;">
                    <div class="input-group-prepend">
                        <span class="btn btn-secondary">Pilih Aksi</span>
                    </div>
                    <select class="form-control" id="action" name="action">
                        <option value="">-- Pilih Aksi --</option>
                        <?php foreach ($actions as $key => $value) : ?>
                            <option value="<?= esc($key) ?>"><?= esc($value) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-primary" id="btnProcess2" type="button" style="height:38px; padding: 0 16px; flex-shrink:0;">
                    <i class="fa fa-check"></i> Proses
                </button>
                <button class="btn btn-warning" id="btnKeranjang" type="button" style="height:38px; padding: 0 16px; flex-shrink:0;">
                    <i class="fa fa-shopping-basket"></i> + ke Keranjang
                </button>
            </div>

            <!-- ── Baris 2: Opsi Cetak (muncul jika aksi = Cetak Label) ── -->
            <div id="cetak_panel" style="display:none; padding: 8px 0 4px 0;">
                <div class="d-flex align-items-center flex-wrap" style="gap:6px;">

                    <!-- Jenis Kertas -->
                    <div class="input-group" style="width:280px; flex-shrink:0;">
                        <div class="input-group-prepend">
                            <span class="btn btn-secondary">Jenis Kertas</span>
                        </div>
                        <select class="form-control" id="paper_size" name="paper_size">
                            <option value="">-- Pilih Jenis Kertas --</option>
                            <option value="a4">A4</option>
                            <option value="f4">F4 / Folio</option>
                            <option value="label-roll">Label Roll</option>
                            <option value="barcode-roll">Label Barcode Roll</option>
                            <option value="label-tj121">Tom &amp; Jerry 121</option>
                        </select>
                    </div>

                    <!-- Model Label (muncul setelah kertas dipilih) -->
                    <div class="input-group" id="label_model_wrapper" style="display:none; width:320px; flex-shrink:0;">
                        <div class="input-group-prepend">
                            <span class="btn btn-secondary">Model Label</span>
                        </div>
                        <select class="form-control" id="label_model" name="label_model">
                            <option value="">-- Pilih Model --</option>
                        </select>
                    </div>

                </div>

                <!-- Info ringkas pilihan aktif -->
                <div id="model_info_row" style="display:none; margin-top:4px;">
                    <small class="text-muted">
                        <i class="fa fa-info-circle text-primary"></i>
                        <span id="model_info_text"></span>
                    </small>
                </div>
            </div>
            <!-- end #cetak_panel -->

        </div>
        <!-- end card-footer -->

        <!-- ── Card Body: Tabel DataTable ─────────────────────────────── -->
        <div class="card-body">
            <form name="form_items" id="form_items">
                <table style="width:100%;" id="tbl_data"
                       class="table table-hover table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width="35">No</th>
                            <th class="text-center" width="35">
                                <input type="checkbox" class="check_data" title="Pilih Semua">
                            </th>
                            <th class="text-center" width="100">No. Barcode</th>
                            <th class="text-center" width="100">Tanggal Pengadaan</th>
                            <th class="text-center" width="100">No. Induk</th>
                            <th class="text-center" style="min-width: 300px;">Data Bibliografis</th>
                            <th class="text-center" width="80">Keranjang</th>
                            <th class="text-center">OPAC</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="100">Lokasi</th>
                            <th class="text-center" width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </form>
        </div>

    </div>

<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function () {

    // ── SweetAlert Flashdata ───────────────────────────────────────────────
    <?php if (session()->getFlashdata('swal_icon')) : ?>
        Swal.fire({
            icon            : 'success',
            title           : '<?= session()->getFlashdata('swal_title') ?>',
            html            : '<?= session()->getFlashdata('swal_html') ?? session()->getFlashdata('swal_text') ?>',
            showConfirmButton: false,
            timer           : 3000
        });
    <?php endif; ?>

    // ── Konfigurasi kertas & model (di-inject dari PHP) ────────────────────
    var paperSizeConfig = <?= $paper_size_json ?>;

    // ── DataTable (Server-Side) ──────────────────────────────────────────
    var t = $('#tbl_data').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '<?= base_url('api/eksemplar/datatable/0') ?>',
            type: 'POST'
        },
        scrollX    : true,
        scrollCollapse: true,
        pagingType: "simple_numbers",
        pageLength: 10,
        lengthMenu: [[10, 25, 50], [10, 25, 50]],
        columns: [
            { data: 'no',                  className: 'text-center', searchable: false, orderable: false },
            { data: 'ID',                  className: 'text-center', searchable: false, orderable: false },
            { data: 'NomorBarcode' },
            { data: 'TanggalPengadaan',    className: 'text-center', render: function(d) { if (!d) return '-'; var p = d.substring(0,10).split('-'); return p[2]+'-'+p[1]+'-'+p[0]; } },
            { data: 'NoInduk',             className: 'text-center' },
            { data: 'Catalog_id' },
            { data: 'IsQUARANTINE',        className: 'text-center', searchable: false, orderable: false },
            { data: 'IsOPAC',              className: 'text-center', searchable: false, orderable: false },
            { data: 'StatusName',          className: 'text-center' },
            { data: 'LocationLibraryName', className: 'text-center' },
            { data: 'action',              className: 'text-center', searchable: false, orderable: false }
        ],
        order: [[3, "desc"]],
        drawCallback: function () {
            $('[data-toggle="tooltip"]').tooltip();
            $('.apply-status').bootstrapToggle();
        }
    });

    // ── BootstrapToggle change handler ─────────────────────────────────────
    $(document).on('change', '.apply-status', function () {
        var url       = $(this).attr('data-href');
        var field     = $(this).attr('data-field');
        var value     = $(this).is(':checked');
        $.ajax({ url: url, type: 'POST', data: 'field=' + field + '&value=' + value })
            .done(function (res) {
                Swal.fire({
                    title           : res.error == false ? 'Berhasil' : 'Gagal',
                    html            : res.message,
                    icon            : res.error == false ? 'success' : 'error',
                    showConfirmButton: false,
                    timer           : 5000
                });
            })
            .fail(function () {
                Swal.fire({
                    title           : 'Oups',
                    text            : 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin',
                    icon            : 'error',
                    showConfirmButton: false,
                    timer           : 5000
                });
            });
    });

    // ── Tampil/Sembunyikan panel cetak ────────────────────────────────────
    $('#action').on('change', function () {
        if ($(this).val() === 'cetak-label') {
            $('#cetak_panel').slideDown(200);
        } else {
            $('#cetak_panel').slideUp(200);
            resetCetakPanel();
        }
    });

    // Reset semua pilihan dalam panel cetak
    function resetCetakPanel() {
        $('#paper_size').val('');
        $('#label_model').html('<option value="">-- Pilih Model --</option>');
        $('#label_model_wrapper').hide();
        $('#model_info_row').hide();
        $('#model_info_text').text('');
    }

    // ── Isi dropdown Model saat Jenis Kertas berubah ──────────────────────
    $('#paper_size').on('change', function () {
        var paperKey  = $(this).val();
        var $modelSel = $('#label_model');

        // Reset model
        $modelSel.html('<option value="">-- Pilih Model --</option>');
        $('#model_info_row').hide();
        $('#model_info_text').text('');

        if (!paperKey || !paperSizeConfig[paperKey]) {
            $('#label_model_wrapper').slideUp(200);
            return;
        }

        var models = paperSizeConfig[paperKey].models;
        $.each(models, function (modelKey, modelLabel) {
            $modelSel.append(
                $('<option>', { value: modelKey, text: modelLabel })
            );
        });

        $('#label_model_wrapper').slideDown(200);
    });

    // ── Info model yang dipilih & tampilkan format dokumen ────────────────
    $('#label_model').on('change', function () {
        var modelText = $(this).find('option:selected').text();
        var paperText = $('#paper_size').find('option:selected').text();

        if ($(this).val()) {
            $('#model_info_text').text(paperText + '  →  ' + modelText);
            $('#model_info_row').show();
        } else {
            $('#model_info_row').hide();
        }
    });

    // ── Tombol Proses ─────────────────────────────────────────────────────
    $('#btnProcess2').on('click', function () {
        var action     = $('#action').val();
        var paperSize  = $('#paper_size').val();
        var labelModel = $('#label_model').val();

        // Validasi aksi
        if (!action) {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih aksi terlebih dahulu!', showConfirmButton: true });
            return false;
        }

        // Validasi khusus cetak label
        if (action === 'cetak-label') {
            if (!paperSize) {
                Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih jenis kertas terlebih dahulu!', showConfirmButton: true });
                return false;
            }
            if (!labelModel) {
                Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih model label terlebih dahulu!', showConfirmButton: true });
                return false;
            }
        }

        // Kumpulkan ID eksemplar yang dicentang
        var checkedItems = [];
        $('#tbl_data tbody input.check:checked').each(function () {
            checkedItems.push($(this).val());
        });

        if (checkedItems.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih minimal satu eksemplar!', showConfirmButton: true });
            return false;
        }

        // URL tujuan berdasarkan aksi
        var urlMap = {
            'cetak-label'        : '<?= base_url('eksemplar/print_label') ?>',
            'tampil-opac'        : '<?= base_url('eksemplar/proses_opac') ?>',
            'karantina-eksemplar': '<?= base_url('eksemplar/proses_karantina') ?>'
        };

        var targetUrl = urlMap[action] || '';
        if (!targetUrl) return false;

        // Submit via virtual form
        var form = $('<form>', { method: 'post', action: targetUrl });
        form.append($('<input>', { type: 'hidden', name: '<?= csrf_token() ?>', value: '<?= csrf_hash() ?>' }));
        form.append($('<input>', { type: 'hidden', name: 'eksemplar_ids', value: checkedItems.join(',') }));

        if (action === 'cetak-label') {
            form.append($('<input>', { type: 'hidden', name: 'eksemplar_tpl', value: labelModel }));
        }

        form.appendTo('body').submit();
    });

    // ── Tombol + ke Keranjang ───────────────────────────────────────────────
    $('#btnKeranjang').on('click', function () {
        var checkedItems = [];
        $('#tbl_data tbody input.check:checked').each(function () {
            checkedItems.push($(this).val());
        });

        if (checkedItems.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih minimal satu eksemplar!', showConfirmButton: true });
            return false;
        }

        var form = $('<form>', { method: 'post', action: '<?= base_url('eksemplar/proses_keranjang') ?>' });
        form.append($('<input>', { type: 'hidden', name: '<?= csrf_token() ?>', value: '<?= csrf_hash() ?>' }));
        form.append($('<input>', { type: 'hidden', name: 'eksemplar_ids', value: checkedItems.join(',') }));
        form.appendTo('body').submit();
    });

    // ── Checkbox: Pilih Semua ─────────────────────────────────────────────
    $(document).on('change', '.check_data', function () {
        $('#tbl_data tbody .check').prop('checked', $(this).prop('checked'));
    });

    $('#tbl_data tbody').on('change', '.check', function () {
        if (!$(this).prop('checked')) {
            $('.check_data').prop('checked', false);
        } else {
            var total   = $('#tbl_data tbody .check').length;
            var checked = $('#tbl_data tbody .check:checked').length;
            $('.check_data').prop('checked', total === checked);
        }
    });

    t.on('draw', function () {
        $('.check_data').prop('checked', false);
    });

    // ── Tombol + Keranjang per Row ──────────────────────────────────────────
    $(document).on('click', '.btn-keranjang-single', function () {
        var btn = $(this);
        var id = btn.data('id');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
        $.ajax({
            url: '<?= base_url('eksemplar/proses_keranjang') ?>',
            type: 'POST',
            data: { eksemplar_ids: id },
            dataType: 'json'
        }).done(function (res) {
            Swal.fire({
                icon: res.error ? 'error' : 'success',
                title: res.error ? 'Gagal' : 'Berhasil',
                text: res.message,
                showConfirmButton: false,
                timer: 3000
            });
            if (!res.error) t.ajax.reload(null, false);
        }).fail(function () {
            Swal.fire({ icon: 'error', title: 'Oups', text: 'Terjadi kesalahan', showConfirmButton: false, timer: 3000 });
        }).always(function () {
            btn.prop('disabled', false).html('<i class="fa fa-shopping-basket"></i>');
        });
    });

});
</script>
<?= $this->endSection('script'); ?>