<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\katalog'); ?>
<?= $this->section('style'); ?>
<style>
    #tbl_data { font-size: .8125rem; width: 100% !important; table-layout: auto; }
    #tbl_data td { vertical-align: middle; }
    table.dataTable#tbl_data thead th,
    table.dataTable#tbl_data thead td { font-size: .8125rem !important; white-space: nowrap; }
    table.dataTable#tbl_data tbody td { font-size: .8125rem !important; }
    #tbl_data .btn { font-size: .75rem; padding: .2rem .5rem; }
    .app-page-title .page-title-icon { padding: 0; width: 50px; height: 50px; }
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
                <div>Karantina Eksemplar
                    <div class="page-title-subheading">Daftar semua Karantina Eksemplar</div>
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
        <div class="card-header">
            <i class="header-icon lnr-list icon-gradient bg-plum-plate"></i>
            Daftar Karantina Eksemplar
        </div>
        <div class="card-body">
            <form name="form_items" id="form_items">
                <table style="width:100%;" id="tbl_data"
                       class="table table-hover table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width="35">
                                <input type="checkbox" class="check_data" title="Pilih Semua">
                            </th>
                            <th class="text-center" width="100">No. Barcode</th>
                            <th class="text-center" width="100">Tanggal Pengadaan</th>
                            <th class="text-center" width="100">No. Induk</th>
                            <th class="text-center" style="min-width: 300px;">Data Bibliografis</th>
                            <th class="text-center">OPAC</th>
                            <th class="text-center">Karantina</th>
                            <th class="text-center" width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </form>
        </div>
        <div class="card-footer">
            <div class="d-block">
                <button type="button" id="pulihkan_eksemplar" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Semua eksemplar yang terpilih"><i class="fa fa-undo"></i> Pulihkan ke Daftar Eksemplar</button> &nbsp;
                <button type="button" id="hapus_permanen" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Semua eksemplar yang terpilih"><i class="fa fa-trash"></i> Hapus Permanen</button>
            </div>
        </div>
    </div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function () {

    // ── DataTable (Server-Side) ──────────────────────────────────────────
    var t = $('#tbl_data').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '<?= base_url('api/eksemplar/datatable/1') ?>',
            type: 'POST'
        },
        scrollX    : true,
        scrollCollapse: true,
        pagingType: "simple_numbers",
        pageLength: 10,
        lengthMenu: [[10, 25, 50], [10, 25, 50]],
        columns: [
            { data: 'ID',                  className: 'text-center', searchable: false, orderable: false },
            { data: 'NomorBarcode' },
            { data: 'TanggalPengadaan',    className: 'text-center' },
            { data: 'NoInduk',             className: 'text-center' },
            { data: 'Catalog_id' },
            { data: 'IsOPAC',              className: 'text-center', searchable: false, orderable: false },
            { data: 'IsQUARANTINE',        className: 'text-center', searchable: false, orderable: false },
            { data: 'action',              className: 'text-center', searchable: false, orderable: false }
        ],
        order: [[1, "asc"]],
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

    // ── Pulihkan ────────────────────────────────────────────────────
    $('#pulihkan_eksemplar').click(function() {
        var form = $('#form_items');
        var checkboxes = form.find('input[name="ID[]"]:checked');

        if (checkboxes.length === 0) {
            Swal.fire({ title: 'Peringatan', text: 'Silahkan pilih minimal satu eksemplar', type: 'warning', showConfirmButton: true });
            return false;
        }

        var formSubmit = $('<form>', { 'method': 'post', 'action': '<?= base_url('eksemplar/pulihkan_eksemplar') ?>' });
        checkboxes.each(function() {
            formSubmit.append($('<input>', { 'type': 'hidden', 'name': 'ID[]', 'value': $(this).val() }));
        });
        <?php if (csrf_token() !== null): ?>
        formSubmit.append($('<input>', { 'type': 'hidden', 'name': '<?= csrf_token() ?>', 'value': '<?= csrf_hash() ?>' }));
        <?php endif; ?>

        Swal.fire({
            title: 'Anda yakin?',
            html: "Semua eksemplar yang terpilih akan dipulihkan <br>ke Daftar Eksemplar",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: '<?= lang('App.btn.yes') ?>',
            cancelButtonText: '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.value) {
                $('body').append(formSubmit);
                formSubmit.submit();
            }
        });
        return false;
    });

    // ── Hapus Permanen ──────────────────────────────────────────────
    $('#hapus_permanen').click(function() {
        var form = $('#form_items');
        var checkboxes = form.find('input[name="ID[]"]:checked');

        if (checkboxes.length === 0) {
            Swal.fire({ title: 'Peringatan', text: 'Silahkan pilih minimal satu eksemplar', type: 'warning', showConfirmButton: true });
            return false;
        }

        var formSubmit = $('<form>', { 'method': 'post', 'action': '<?= base_url('eksemplar/hapus_permanen') ?>' });
        checkboxes.each(function() {
            formSubmit.append($('<input>', { 'type': 'hidden', 'name': 'ID[]', 'value': $(this).val() }));
        });
        <?php if (csrf_token() !== null): ?>
        formSubmit.append($('<input>', { 'type': 'hidden', 'name': '<?= csrf_token() ?>', 'value': '<?= csrf_hash() ?>' }));
        <?php endif; ?>

        Swal.fire({
            title: 'Anda yakin?',
            html: "Semua eksemplar yang terpilih akan dihapus permanen.<br><?= lang('App.swal.can_not_be_restored') ?>",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: '<?= lang('App.btn.yes') ?>',
            cancelButtonText: '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.value) {
                $('body').append(formSubmit);
                formSubmit.submit();
            }
        });
        return false;
    });

});
</script>
<?= $this->endSection('script'); ?>
