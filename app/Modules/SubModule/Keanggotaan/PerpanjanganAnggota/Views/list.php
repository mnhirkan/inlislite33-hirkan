<?= $this->extend('App\Views\layout\katalog'); ?>
<?= $this->section('style'); ?>
<style>
    #tbl_perpanjangans { font-size: .8125rem; width: 100% !important; table-layout: auto; }
    #tbl_perpanjangans td { vertical-align: middle; }
    table.dataTable#tbl_perpanjangans thead th,
    table.dataTable#tbl_perpanjangans thead td { font-size: .8125rem !important; white-space: nowrap; }
    table.dataTable#tbl_perpanjangans tbody td { font-size: .8125rem !important; }
    #tbl_perpanjangans .btn { font-size: .75rem; padding: .2rem .5rem; }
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
                    <i class="pe-7s-id icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Perpanjangan Anggota
                    <div class="page-title-subheading">Perpanjangan Massal &amp; History Perpanjangan Anggota</div>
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
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <i class="header-icon lnr-users icon-gradient bg-plum-plate"></i>
                Filter & Perpanjangan Massal Anggota
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#bulkExtendCollapse" aria-expanded="true">
                <i class="fa fa-sliders-h mr-1"></i> Tampilkan / Sembunyikan
            </button>
        </div>
        <div id="bulkExtendCollapse" class="collapse show">
            <div class="card-body">
                <?php
                $dbList = \Config\Database::connect('data');
                $schoolRows = $dbList->table('members')
                    ->select('InstitutionName')
                    ->where('IsKeranjang', 0)
                    ->where('InstitutionName IS NOT NULL', null, false)
                    ->where("TRIM(InstitutionName) !=", '')
                    ->groupBy('InstitutionName')
                    ->orderBy('InstitutionName', 'ASC')
                    ->get()->getResultArray();
                ?>
                <div class="row mb-3">
                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold mb-1">Status Masa Berlaku</label>
                        <select id="bulk_status_exp" class="form-control form-control-sm">
                            <option value="expired" selected>Sudah Expired</option>
                            <option value="soon_30">Akan Expired (≤ 30 Hari)</option>
                            <option value="active">Masih Aktif</option>
                            <option value="all">Semua Anggota</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold mb-1">Jenis Anggota</label>
                        <select id="bulk_jenis_id" class="form-control form-control-sm">
                            <option value="0">Semua Jenis</option>
                            <?php foreach (get_ref_table('jenis_anggota', 'id, jenisanggota', null, 'data') as $ja): ?>
                                <option value="<?= $ja->id ?>"><?= esc($ja->jenisanggota) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Sekolah / Instansi</label>
                        <select id="bulk_school" class="form-control form-control-sm">
                            <option value="">Semua Sekolah / Instansi</option>
                            <?php foreach ($schoolRows as $sr): ?>
                                <option value="<?= esc($sr['InstitutionName']) ?>"><?= esc($sr['InstitutionName']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Cari Nama / No. Anggota / NIK</label>
                        <input type="text" id="bulk_q" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
                    </div>
                    <div class="col-md-2 mb-2 d-flex align-items-end">
                        <button type="button" id="btn_load_members" class="btn btn-primary btn-sm btn-block">
                            <i class="fa fa-search mr-1"></i> Tampilkan
                        </button>
                    </div>
                </div>

                <div class="table-responsive border rounded mb-3" style="max-height: 280px; overflow-y: auto;">
                    <table class="table table-sm table-hover mb-0" id="tbl_bulk_members">
                        <thead class="thead-light" style="position: sticky; top: 0; z-index: 2;">
                            <tr>
                                <th width="36" class="text-center"><input type="checkbox" id="bulk_check_all"></th>
                                <th>No. Anggota</th>
                                <th>Nama Lengkap</th>
                                <th>Sekolah / Instansi</th>
                                <th>Jenis</th>
                                <th>Tgl Berakhir</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="bulk_members_body">
                            <tr><td colspan="7" class="text-center text-muted py-3">Klik <b>Tampilkan</b> untuk memuat daftar anggota sesuai filter.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-light border rounded">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold mb-1">Mode Tanggal Berakhir</label>
                            <select id="bulk_date_mode" class="form-control form-control-sm">
                                <option value="auto" selected>Otomatis sesuai Jenis Anggota</option>
                                <option value="fixed">Tanggal Tetap (Manual)</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2" id="bulk_fixed_date_wrap" style="display:none;">
                            <label class="small font-weight-bold mb-1">Tanggal Baru</label>
                            <input type="date" id="bulk_end_date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold mb-1">Ubah Jenis Anggota</label>
                            <select id="bulk_target_jenis" class="form-control form-control-sm">
                                <option value="keep" selected>Pertahankan masing-masing</option>
                                <?php foreach (get_ref_table('jenis_anggota', 'id, jenisanggota', null, 'data') as $ja): ?>
                                    <option value="<?= $ja->id ?>"><?= esc($ja->jenisanggota) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Biaya (Rp)</label>
                            <input type="number" id="bulk_biaya" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-end">
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="bulk_is_lunas" checked>
                                <label class="form-check-label small font-weight-bold" for="bulk_is_lunas">Sudah Lunas</label>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center mt-1">
                        <div class="col-md-8 mb-2 mb-md-0">
                            <input type="text" id="bulk_keterangan" class="form-control form-control-sm" value="Perpanjangan massal" placeholder="Keterangan perpanjangan...">
                        </div>
                        <div class="col-md-4 text-right">
                            <button type="button" id="btn_process_bulk" class="btn btn-success btn-sm btn-block">
                                <i class="fa fa-check-circle mr-1"></i> Proses Perpanjangan (<span id="bulk_selected_count">0</span>)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card">
        <div class="card-header d-flex align-items-center">
            <span>
                <i class="header-icon lnr-history icon-gradient bg-plum-plate"></i>
                History Perpanjangan Anggota
            </span>
            <div class="btn-actions-pane-right actions-icon-btn" style="margin-left:auto">
                <?php if (is_allowed('perpanjangan-anggota/create')): ?>
                    <a href="<?= base_url('perpanjangan-anggota/create') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-plus"></i> Form Lengkap
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?= get_message('message'); ?>
            <table style="width:100%;" id="tbl_perpanjangans"
                   class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th width="35">No</th>
                        <th>Nama</th>
                        <th>Nomor Anggota</th>
                        <th>Tgl Berakhir Baru</th>
                        <th>Keterangan</th>
                        <th width="100">Biaya</th>
                        <th width="50">Lunas</th>
                        <th width="80">Aksi</th>
                        <th style="display:none;">ID</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function () {
    <?php if (session()->getFlashdata('swal_icon')) : ?>
    Swal.fire({
        icon: '<?= session()->getFlashdata('swal_icon') ?>',
        title: '<?= session()->getFlashdata('swal_title') ?>',
        text: '<?= session()->getFlashdata('swal_text') ?>',
        showConfirmButton: false,
        timer: 3000
    });
    <?php endif; ?>

    var t = $('#tbl_perpanjangans').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        scrollX: true,
        scrollCollapse: true,
        ajax: {
            url: '<?= site_url('api/perpanjangan-anggota/datatable') ?>',
        },
        dom: "<'row mb-2'<'col-md-6 col-sm-12 text-left'l><'col-md-6 col-sm-12 text-right'f>>" +
             "<'row'<'col-md-12'tr>>" +
             "<'row mt-2'<'col-md-5 col-sm-12 text-left'i><'col-md-7 col-sm-12 d-flex justify-content-end'p>>",
        pagingType: "simple_numbers",
        pageLength: 10,
        lengthMenu: [[10, 25, 50], [10, 25, 50]],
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
            { data: 'nama' },
            { data: 'MembersNo' },
            {
                data: 'Tanggal',
                className: 'text-center',
                render: function(val) {
                    return val ? String(val).slice(0, 10) : '-';
                }
            },
            { data: 'Keterangan' },
            { data: 'biaya', className: 'text-center' },
            { data: 'IsLunas', className: 'text-center', searchable: false, orderable: false },
            { data: 'action', className: 'text-center', searchable: false, orderable: false },
            { data: 'ID', visible: false, searchable: false },
        ],
        order: [[8, "desc"]],
        drawCallback: function () {
            var api = this.api();
            api.column(0, { page: 'current' }).nodes().each(function(cell, i) {
                cell.innerHTML = api.page.info().start + i + 1;
            });
            $('.apply-status').bootstrapToggle();
            $(".apply-status").off('change').on('change', function() {
                var href = $(this).attr('data-href');
                var field = $(this).attr('data-field');
                var id = $(this).attr('data-id');
                var value = $(this).is(':checked') ? 1 : 0;
                window.location.href = href + '/' + id + '?field=' + field + '&value=' + value;
            });
        }
    });

    // === PERPANJANGAN MASSAL INLINE ===
    function updateBulkCount() {
        $('#bulk_selected_count').text($('.bulk-member-cb:checked').length);
    }

    function loadBulkMembers() {
        var params = new URLSearchParams({
            status_exp: $('#bulk_status_exp').val(),
            jenis_id: $('#bulk_jenis_id').val(),
            school: $('#bulk_school').val(),
            q: $('#bulk_q').val().trim()
        });
        $('#bulk_members_body').html('<tr><td colspan="7" class="text-center py-3"><i class="fa fa-spinner fa-spin mr-1"></i> Memuat data...</td></tr>');
        $('#bulk_check_all').prop('checked', false);
        updateBulkCount();

        fetch('<?= site_url('perpanjangan-anggota/members-filter') ?>?' + params.toString())
            .then(function(r) { return r.json(); })
            .then(function(res) {
                var rows = (res && res.data) ? res.data : [];
                if (rows.length === 0) {
                    $('#bulk_members_body').html('<tr><td colspan="7" class="text-center text-muted py-3">Tidak ada anggota yang cocok dengan filter.</td></tr>');
                    return;
                }
                var today = new Date().toISOString().slice(0, 10);
                var html = rows.map(function(m) {
                    var end = m.EndDate ? String(m.EndDate).slice(0, 10) : '-';
                    var expired = end !== '-' && end < today;
                    var badge = expired
                        ? '<span class="badge badge-danger">Expired</span>'
                        : '<span class="badge badge-success">Aktif</span>';
                    return '<tr>'
                        + '<td class="text-center"><input type="checkbox" class="bulk-member-cb" value="' + m.ID + '"></td>'
                        + '<td>' + (m.MemberNo || '-') + '</td>'
                        + '<td><strong>' + (m.Fullname || '-') + '</strong></td>'
                        + '<td>' + (m.InstitutionName || '-') + '</td>'
                        + '<td>' + (m.jenisanggota || '-') + '</td>'
                        + '<td>' + end + '</td>'
                        + '<td>' + badge + '</td>'
                        + '</tr>';
                }).join('');
                $('#bulk_members_body').html(html);
                updateBulkCount();
            })
            .catch(function() {
                $('#bulk_members_body').html('<tr><td colspan="7" class="text-center text-danger py-3">Gagal memuat daftar anggota.</td></tr>');
            });
    }

    $('#btn_load_members').on('click', loadBulkMembers);
    $('#bulk_q').on('keydown', function(e) { if (e.key === 'Enter') { e.preventDefault(); loadBulkMembers(); } });
    $('#bulk_check_all').on('change', function() {
        $('.bulk-member-cb').prop('checked', $(this).is(':checked'));
        updateBulkCount();
    });
    $(document).on('change', '.bulk-member-cb', updateBulkCount);
    $('#bulk_date_mode').on('change', function() {
        $('#bulk_fixed_date_wrap').toggle($(this).val() === 'fixed');
    });

    $('#btn_process_bulk').on('click', function() {
        var ids = $('.bulk-member-cb:checked').map(function() { return $(this).val(); }).get();
        if (ids.length === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu anggota untuk diperpanjang.', 'warning');
            return;
        }
        var dateMode = $('#bulk_date_mode').val();
        var endDate = $('#bulk_end_date').val();
        if (dateMode === 'fixed' && !endDate) {
            Swal.fire('Peringatan', 'Isi tanggal berakhir baru terlebih dahulu.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Proses Perpanjangan Massal?',
            text: 'Sebanyak ' + ids.length + ' anggota akan diperpanjang.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Proses',
            cancelButtonText: 'Batal'
        }).then(function(r) {
            if (!r.isConfirmed && !r.value) return;
            var body = new URLSearchParams();
            ids.forEach(function(id) { body.append('member_ids[]', id); });
            body.append('date_mode', dateMode);
            body.append('end_date', endDate);
            body.append('jenis_anggota_id', $('#bulk_target_jenis').val());
            body.append('biaya', $('#bulk_biaya').val() || '0');
            if ($('#bulk_is_lunas').is(':checked')) body.append('is_lunas', '1');
            body.append('keterangan', $('#bulk_keterangan').val().trim() || 'Perpanjangan massal');

            $('#btn_process_bulk').prop('disabled', true);
            fetch('<?= site_url('perpanjangan-anggota/bulk-extend') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString()
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.success) {
                    Swal.fire('Berhasil', data.message, 'success');
                    t.ajax.reload(null, false);
                    loadBulkMembers();
                } else {
                    Swal.fire('Gagal', data.message || 'Gagal memproses perpanjangan.', 'error');
                }
            })
            .catch(function() {
                Swal.fire('Error', 'Gagal menghubungi server.', 'error');
            })
            .finally(function() {
                $('#btn_process_bulk').prop('disabled', false);
            });
        });
    });
});

$("body").on("click", ".remove-data", function () {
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
        if (result.value) {
            window.location.href = url;
        }
    });
    return false;
});
</script>
<?= $this->endSection('script'); ?>
