<?php
$regionModel = new \Region\Models\RegionModel();
$request = service('request');
?>

<?= $this->extend('App\Views\layout\katalog'); ?>

<?= $this->section('style'); ?>
<style>
    #tbl_data { font-size: .8125rem; table-layout: auto; }
    .dataTables_scrollHead table,
    .dataTables_scrollBody table { min-width: 1200px; }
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
    /* -- Kolom foto anggota (overlay aksi) -- */
    .anggota-foto { position: relative; width: 90px; height: 90px; }
    .anggota-foto img { width: 90px; height: 90px; object-fit: cover; border-radius: .375rem; display: block; }
    .anggota-foto-actions {
        position: absolute; top: 0; right: 0; bottom: 0; left: 0;
        display: flex; align-items: center; justify-content: center; gap: .35rem;
        background: rgba(15,23,42,.45); border-radius: .375rem;
        opacity: 0; transition: opacity .15s ease; pointer-events: none;
    }
    .anggota-foto:hover .anggota-foto-actions,
    .anggota-foto:focus-within .anggota-foto-actions { opacity: 1; }
    .anggota-foto-actions .btn { pointer-events: auto; padding: .2rem .45rem; line-height: 1; }

    /* -- Identitas anggota -- */
    .anggota-ident { min-width: 0; }
    .anggota-nama { font-weight: 600; color: #1e293b; font-size: .875rem; }
    .anggota-meta { color: #64748b; font-size: .8rem; margin-top: .15rem; }
    .anggota-meta i { display: inline-block; width: 1rem; text-align: center; }

    /* -- Baris tabel lebih lega -- */
    table.dataTable#tbl_data tbody td { padding-top: .7rem; padding-bottom: .7rem; }

</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>

    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-id icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Anggota
                    <div class="page-title-subheading">Daftar semua Anggota</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item" aria-current="page">Anggota</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card">
        <div class="card-header">
            <i class="header-icon lnr-list icon-gradient bg-plum-plate"></i>
            Tabel Anggota
            <div class="btn-actions-pane-right actions-icon-btn" style="margin-left:auto">
                <a href="<?= base_url('anggota/create') ?>" class="btn btn-success">
                    <i class="fa fa-plus"></i> Tambah Anggota
                </a>
            </div>
        </div>

        <div class="card-body">
            <form name="form_items" id="form_items">

                <div class="katalog-bulk-bar anggota-bulk-bar" id="anggotaBulkBar">
                    <span class="katalog-bulk-count"><span id="anggotaBulkCount">0</span> anggota terpilih</span>
                    <button type="button" id="proses_keranjang" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Semua anggota yang terpilih"><i class="fa fa-shopping-cart"></i> Pindahkan ke Keranjang</button>
                    <button type="button" id="print_kartu" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Print kartu anggota yang terpilih"><i class="fa fa-print"></i> Print Kartu</button>
                    <button type="button" id="aktifkan_online" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Aktifkan akses online untuk anggota yang terpilih"><i class="fa fa-globe"></i> Aktifkan Online</button>
                </div>

                <table style="width:100%;" id="tbl_data"
                       class="table table-hover table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width="35">No</th>
                            <th class="text-center" width="35">
                                <input type="checkbox" class="check_data" title="Pilih Semua">
                            </th>
                            <th>Nama Anggota</th>
                            <th>No. Anggota</th>
                            <th class="text-center" width="100">Tgl. Register</th>
                            <th class="text-center" width="100">Tgl. Berakhir</th>
                            <th class="text-center" width="130">Status Anggota</th>
                            <th class="text-center" style="min-width:150px;">Aksi</th>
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
<?= $this->include('Anggota\Views\modal_upload'); ?>
<?= $this->include('Anggota\Views\modal_camera'); ?>
<script>
$(document).ready(function () {

    <?php if (session()->getFlashdata('swal_icon')) : ?>
        Swal.fire({
            icon: '<?= session()->getFlashdata('swal_icon') ?>',
            title: '<?= session()->getFlashdata('swal_title') ?>',
            html: '<?= session()->getFlashdata('swal_html') ? session()->getFlashdata('swal_html') : session()->getFlashdata('swal_text') ?>',
            showConfirmButton: false,
            timer: 3000
        });
    <?php endif; ?>

    // ── DataTable (Server-Side) ──────────────────────────────────────────
    var isMobileTable = window.innerWidth <= 768;

    var t = $('#tbl_data').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        responsive: {
            details: {
                display: function (row, show, renderer) {
                    var content = renderer();

                    if (content === false || content === undefined) {
                        if (row.child.isShown()) {
                            row.child(false);
                            $(row.node()).removeClass('parent');
                        }
                        return false;
                    }

                    if (show) {
                        row.child(content, 'child').show();
                        $(row.node()).addClass('parent');
                        return true;
                    }

                    if (row.child.isShown()) {
                        row.child(false);
                        $(row.node()).removeClass('parent');
                        return false;
                    }

                    row.child(content, 'child').show();
                    $(row.node()).addClass('parent');
                    return true;
                },
                renderer: function (api, rowIdx, columns) {
                    var hidden = columns.filter(function (col) { return col.hidden; });
                    var rows = '';

                    hidden.forEach(function (col) {
                        var idx = col.columnIndex;
                        if (idx === 0 || idx === 1) return;

                        var label = col.title || '';
                        var val = col.data;
                        var escLabel = $('<div>').text(label).html();
                        var escVal = (val || val === 0) ? val : '-';
                        rows += '<div class="k-d-row">'
                            + '<div class="k-d-label">' + escLabel + '</div>'
                            + '<div class="k-d-val">' + escVal + '</div>'
                            + '</div>';
                    });

                    if (!rows) return false;
                    return $('<div class="katalog-detail-grid"/>').append(rows);
                }
            }
        },
        scrollX: !isMobileTable,
        scrollCollapse: !isMobileTable,
        columnDefs: [
            { targets: 0, responsivePriority: 8 },
            { targets: 1, responsivePriority: 2 },
            { targets: 2, responsivePriority: 1 },
            { targets: 3, responsivePriority: 3 },
            { targets: 4, responsivePriority: 5 },
            { targets: 5, responsivePriority: 6 },
            { targets: 6, responsivePriority: 4 },
            { targets: 7, responsivePriority: 7 }
        ],
        ajax: {
            url: '<?= site_url('api/anggota/datatable') ?>',
        },
        pagingType: "simple_numbers",
        pageLength: 10,
        lengthMenu: [[10, 25, 50], [10, 25, 50]],
        dom: "<'katalog-toolbar row mb-2'<'k-len'l><'k-search'f>>" +
             "<'row'<'col-md-12'tr>>" +
             "<'row mt-2'<'col-md-5 col-sm-12 text-left'i><'col-md-7 col-sm-12 d-flex justify-content-end'p>>",
        language: {
            search: "<i class='fa fa-search'></i> _INPUT_",
            lengthMenu: "_MENU_",
            zeroRecords: "Tidak ada data ditemukan",
            info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 s/d 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: {
                next: "<i class='fa fa-chevron-right'></i>",
                previous: "<i class='fa fa-chevron-left'></i>"
            }
        },
        columns: [
            { data: 'no', className: 'text-center', searchable: false, orderable: false },
            { data: 'cid', className: 'text-center', orderable: false, searchable: false },
            { data: 'FullName' },
            { data: 'MemberNo' },
            { data: 'RegisterDate', className: 'text-center' },
            { data: 'EndDate', className: 'text-center' },
            { data: 'StatusAnggota', className: 'text-center' },
            { data: 'action', className: 'text-center', searchable: false, orderable: false },
            { data: 'CreateDate', visible: false }
        ],
        order: [[8, "desc"]],
        drawCallback: function () {
            toggleBulkBar();
            $('.apply-status').bootstrapToggle();

            $(".apply-status").on('change', function() {
                var url = $(this).attr('data-href');
                var field = $(this).attr('data-field');
                var value = $(this).is(':checked') == true ? 1 : 0;
                var data_post = 'field=' + field + '&value=' + value;
                ajax_post(url, data_post);
            });

            $(".apply-select").on('change', function() {
                var url = $(this).attr('data-href');
                var field = $(this).attr('data-field');
                var value = $(this).val();
                var data_post = 'field=' + field + '&value=' + value;
                ajax_post(url, data_post);
            });

            var api = this.api();
            var data = api.rows().data();
            $.each(data, function(i, row) {
                $("#lazy" + row.id).Lazy();
            });

            $('.image-link').magnificPopup({ type: 'image' });
        }
    });

    // Mencegah klik checkbox ikut men-toggle detail-row responsif di mobile.
    $(document).on('click', '#tbl_data tbody input.check', function(e) {
        e.stopPropagation();
    });

    // ── Checkbox: Pilih Semua ─────────────────────────────────────────────
    $(".check_data").click(function() {
        $('#tbl_data input:checkbox').not(this).prop('checked', this.checked);
        toggleBulkBar();
    });

    // ── Contextual bulk action bar (tersembunyi sampai ada yang dipilih) ──
    function toggleBulkBar() {
        var count = $('#tbl_data input[name="ID[]"]:checked').length;
        $('#anggotaBulkCount').text(count);
        if (count > 0) {
            $('#anggotaBulkBar').addClass('show');
        } else {
            $('#anggotaBulkBar').removeClass('show');
        }
    }

    $(document).on('change', '#tbl_data input[name="ID[]"]', function() {
        toggleBulkBar();
    });

    // ── Pindahkan ke Keranjang ────────────────────────────────────────────
    $('#proses_keranjang').click(function() {
        var form = $('#form_items');
        var serialize_bulk = form.serialize();
        var url = "<?= base_url('anggota/proses_keranjang') ?>" + '?' + serialize_bulk;

        Swal.fire({
            title: 'Anda yakin?',
            html: "Semua anggota yang terpilih akan dipindahkan ke keranjang",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: '<?= lang('App.btn.yes') ?>',
            cancelButtonText: '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
        return false;
    });

    // ── Print Kartu ───────────────────────────────────────────────────────
    $('#print_kartu').click(function() {
        var checkedBoxes = $('#tbl_data input[type="checkbox"]:checked').not('.check_data');

        if (checkedBoxes.length === 0) {
            Swal.fire({ title: 'Peringatan', text: 'Silakan pilih minimal satu anggota untuk dicetak kartunya', icon: 'warning', showConfirmButton: true, confirmButtonText: 'OK' });
            return false;
        }

        var selectedIds = [];
        checkedBoxes.each(function() {
            var checkboxValue = $(this).val();
            if (checkboxValue && checkboxValue !== 'on') {
                selectedIds.push(checkboxValue);
            }
        });

        Swal.fire({
            title: 'Konfirmasi Print Kartu',
            html: `Akan mencetak kartu untuk <strong>${selectedIds.length}</strong> anggota yang dipilih`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: 'Ya, Print Kartu',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                printKartuAnggota(selectedIds);
            }
        });
        return false;
    });

    function printKartuAnggota(ids) {
        var form = $('<form></form>');
        form.attr('method', 'post');
        form.attr('action', '<?= base_url('anggota/multipleprint') ?>');
        form.attr('target', '_blank');
        <?php if (csrf_token()): ?>
        form.append('<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />');
        <?php endif; ?>
        $.each(ids, function(index, value) {
            form.append('<input type="hidden" name="member_ids[]" value="' + value + '" />');
        });
        $('body').append(form);
        form.submit();
        form.remove();
    }

    // ── Hapus Permanen ────────────────────────────────────────────────────
    $(document).on("click", ".remove-data", function() {
        var url = $(this).attr('data-href');
        Swal.fire({
            title: '<?= lang('App.swal.are_you_sure') ?>',
            text: "<?= lang('App.swal.can_not_be_restored') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: '<?= lang('App.btn.yes') ?>',
            cancelButtonText: '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
        return false;
    });

    // ── AJAX Helper ──────────────────────────────────────────────────────
    function ajax_post(url, data_post) {
        $.ajax({ url: url, type: 'POST', data: data_post })
            .done(function(res) {
                if (res.error == false) {
                    Swal.fire({ title: 'Berhasil', html: res.message, icon: 'success', showConfirmButton: false, timer: 5000 });
                } else {
                    Swal.fire({ title: 'Gagal', text: res.message, icon: 'error', showConfirmButton: false, timer: 5000 });
                }
            })
            .fail(function() {
                Swal.fire({ title: 'Oups', text: 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin', icon: 'error', showConfirmButton: false, timer: 5000 });
            });
    }

    // ── Aktifkan Online ───────────────────────────────────────────────────
    $('#aktifkan_online').click(function() {
        var checkedBoxes = $('#tbl_data input[type="checkbox"]:checked').not('.check_data');

        if (checkedBoxes.length === 0) {
            Swal.fire({ title: 'Peringatan', text: 'Silakan pilih minimal satu anggota untuk diaktifkan secara online', icon: 'warning', showConfirmButton: true, confirmButtonText: 'OK' });
            return false;
        }

        var selectedIds = [];
        checkedBoxes.each(function() {
            var checkboxValue = $(this).val();
            if (checkboxValue && checkboxValue !== 'on') {
                selectedIds.push(checkboxValue);
            }
        });

        Swal.fire({
            title: 'Konfirmasi Aktivasi Online',
            html: `Akan mengaktifkan akses online untuk <strong>${selectedIds.length}</strong> anggota yang dipilih.<br><br><small class="text-muted">Username akan sama dengan No. Anggota, dan password default sama dengan username.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: 'Ya, Aktifkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                aktifkanAnggotaOnline(selectedIds);
            }
        });
        return false;
    });

    function aktifkanAnggotaOnline(ids) {
        Swal.fire({ title: 'Memproses...', text: 'Sedang mengaktifkan anggota secara online', allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, willOpen: () => { Swal.showLoading(); } });

        $.ajax({
            url: '<?= base_url('anggota/aktifkan_online') ?>',
            type: 'POST',
            data: { '<?= csrf_token() ?>': '<?= csrf_hash() ?>', member_ids: ids },
            dataType: 'json'
        })
        .done(function(response) {
            if (response.error === false) {
                Swal.fire({ title: 'Berhasil!', html: response.message, icon: 'success', confirmButtonText: 'OK' }).then(() => {
                    t.ajax.reload(null, false);
                    $('#tbl_data input:checkbox').prop('checked', false);
                });
            } else {
                Swal.fire({ title: 'Gagal', html: response.message, icon: 'error', confirmButtonText: 'OK' });
            }
        })
        .fail(function() {
            Swal.fire({ title: 'Oops!', text: 'Terjadi kesalahan saat memproses data. Silakan coba lagi.', icon: 'error', confirmButtonText: 'OK' });
        });
    }

    // ── Modal Upload Foto ────────────────────────────────────────────────
    $(document).on('click', '.btn-upload-foto', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var field = $(this).attr('data-field');
        var title = $(this).attr('data-title');
        var formatTitle = $(this).attr('data-format-title');

        $('#upload_id').val(id);
        $('#upload_field').val(field);
        $('#upload_title').val(title);
        $('#upload_title_span').html(title);
        $('#upload_data_format_title').html(formatTitle || 'Format (JPG|PNG). Max 1 Files @ 2MB');

        if (Dropzone.instances.length > 0) {
            Dropzone.instances.forEach(dz => dz.destroy());
        }
        setDropzone('file_pendukung', 'anggota', '.png,.jpg,.jpeg', 1, 10);

        $('#modal_upload').modal('show');
    });

    $(document).on('hidden.bs.modal','#modal_upload', function (e) {
        if (Dropzone.instances.length > 0) {
            Dropzone.instances.forEach(dz => dz.destroy());
        }
        $('#form_upload_message').html('');
    });

    // ── Modal Camera ─────────────────────────────────────────────────────
    $(document).on('click', '.btn-ambil-foto', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        $('#capture_id').val(id);
        $('#modal_camera').modal('show');
    });

    $(document).on('shown.bs.modal','#modal_camera', function (e) {
        var width = 350;
        var height = 0;
        var streaming = false;
        var video = document.getElementById('video');
        var canvas = document.getElementById('canvas');
        var photo = document.getElementById('photo');
        var camera_image = document.getElementById('camera_image');
        var startbutton = document.getElementById('startbutton');

        function startup() {
            navigator.mediaDevices.getUserMedia({video: true, audio: false})
            .then(function(stream) {
                video.srcObject = stream;
                video.play();
            })
            .catch(function(err) {
                Swal.fire({ title: 'Error', text: 'Tidak dapat mengakses kamera: ' + err, icon: 'error' });
            });

            video.addEventListener('canplay', function(ev){
                if (!streaming) {
                    height = video.videoHeight / (video.videoWidth/width);
                    if (isNaN(height)) { height = width / (4/3); }
                    video.setAttribute('width', width);
                    video.setAttribute('height', height);
                    canvas.setAttribute('width', width);
                    canvas.setAttribute('height', height);
                    streaming = true;
                }
            }, false);

            startbutton.addEventListener('click', function(ev){
                takepicture();
                ev.preventDefault();
            }, false);
        }

        function takepicture() {
            var context = canvas.getContext('2d');
            if (width && height) {
                canvas.width = width;
                canvas.height = height;
                context.drawImage(video, 0, 0, width, height);
                var data = canvas.toDataURL('image/png');
                photo.setAttribute('src', data);
                camera_image.setAttribute('value', data);
            }
        }

        startup();
    });

    $(document).on('hidden.bs.modal','#modal_camera', function (e) {
        var video = document.getElementById('video');
        if (video && video.srcObject) {
            video.srcObject.getTracks().forEach(track => track.stop());
        }
    });

});
</script>
<?= $this->endSection('script'); ?>
