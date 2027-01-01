<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\katalog'); ?>
<?= $this->section('style'); ?>
<style>
    tr.group,
    tr.group:hover {
        background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%) !important;
    }

    tr.group td {
        padding: 9px 14px !important;
        border-top: 2px solid #e2e8f0 !important;
        border-bottom: 1px solid #cbd5e1 !important;
    }
    .trx-group-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .trx-group-info {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .trx-id-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-family: 'JetBrains Mono', Consolas, monospace;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
    }
    .trx-id-pill i {
        font-size: 10px;
        opacity: 0.7;
    }
    .trx-member-name {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
    }
    .trx-member-name i {
        color: #64748b;
        font-size: 14px;
    }
    .trx-member-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .btn-struk-trx {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 12px 4px 5px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #ffffff !important;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.12);
        transition: all 0.2s ease;
        white-space: nowrap;
        line-height: 1;
    }
    .btn-struk-trx:hover {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.28);
        text-decoration: none !important;
    }
    .btn-struk-trx .btn-struk-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 10.5px;
        flex-shrink: 0;
    }
    .btn-struk-trx:hover .btn-struk-icon {
        background: rgba(255, 255, 255, 0.22);
    }
    .btn-struk-trx .btn-struk-arrow {
        font-size: 11px;
        opacity: 0.75;
        transition: transform 0.2s ease;
    }
    .btn-struk-trx:hover .btn-struk-arrow {
        transform: translateX(2px);
        opacity: 1;
    }

    dl {
        display: grid;
        grid-template-columns: max-content auto;
    }

    dt {
        grid-column-start: 1;
        width: 100px;
        font-weight: normal;
    }

    dd {
        grid-column-start: 2;
    }
</style>

<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-sirkulasi.css">
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="sirkulasi-page">
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-refresh-2 icon-gradient bg-strong-bliss"></i>
            </div>
            <div>Perpanjangan
                <div class="page-title-subheading">Daftar semua Perpanjangan</div>
            </div>
        </div>
     <div class="page-title-actions">
                     <nav class="" aria-label="breadcrumb">
                         <ol class="breadcrumb">
                             <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                             <li class="breadcrumb-item" aria-current="page">Perpanjangan</li>
                         </ol>
                     </nav>
                 </div>
    </div>
</div>

    <div class="main-card mb-3 card">
        <div class="card-header">
            Daftar Perpanjangan
            <div class="btn-actions-pane-right actions-icon-btn">
                <?php if (is_allowed('sirkulasi-perpanjangan/create')) : ?>
                    <a href="<?= base_url('sirkulasi-perpanjangan/create') ?>" class="btn btn-success" title="Tambah">
                        + Perpanjangan
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?= get_message('message'); ?>
            <table style="width: 100%;" id="tbl_data" class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="40">No</th>
                        <th class="text-center" width="115">No. Barcode</th>
                        <th class="text-center">Judul & Penerbit</th>
                        <th class="text-center" width="155">Pinjam & Tempo Baru</th>
                        <th class="text-center" width="125">Tgl. Perpanjang</th>
                        <th class="text-center" width="145">Status & Lokasi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
    // index 6 = CollectionLoan_id (hidden) — dipakai untuk group header
    var groupColumn = 6;
    var t;

    $(document).ready(function () {
        t = $('#tbl_data').DataTable({
            "processing": true,
            "serverSide": true,
            "scrollCollapse": true,
            "scrollX": true,
            "ajax": {
                "url": '<?= site_url('api/sirkulasi-perpanjangan/datatable/' . $slug) ?>',
                "error": function(x, status, error) { console.error('DT ajax error:', status, error, x.responseText); },
            },
            "columns": [
                // 0
                { data: 'no',               className: 'text-center', orderable: false },
                // 1
                { data: 'NomorBarcode',     className: 'text-center' },
                // 2
                { data: 'Title' },
                // 3
                { data: 'LoanDate',         className: 'text-center' },
                // 4
                { data: 'DateExtend',       className: 'text-center' },
                // 5
                { data: 'LoanStatus',       className: 'text-center' },
                // 6 — hidden, untuk group
                { data: 'CollectionLoan_id', visible: false },
                // 7 — hidden
                { data: 'Fullname',          visible: false },
                // 8 — hidden
                { data: 'MemberNo',          visible: false },
                // 9 — hidden
                { data: 'DueDate',           visible: false },
                // 10 — hidden
                { data: 'PublishLocation',   visible: false },
                // 11 — hidden
                { data: 'Publisher',         visible: false },
                // 12 — hidden
                { data: 'PublishYear',       visible: false },
            ],
            "columnDefs": [
                { targets: [0, 9], searchable: false },
                { targets: [0, 2, 3, 4, 5], orderable: false },
                { targets: [6, 7, 8, 9, 10, 11, 12], visible: false },
            ],
            "order": [[4, "desc"]],

            "drawCallback": function (settings) {
                try {
                    var api  = this.api();
                    var rows = api.rows({ page: 'current' }).nodes();
                    var last = null;

                    api.column(groupColumn, { page: 'current' }).data().each(function (group, i) {
                        if (last !== group) {
                            $(rows).eq(i).before(
                                '<tr class="group"><td colspan="6">' + group + '</td></tr>'
                            );
                            last = group;
                        }
                    });

                    $(".apply-status").bootstrapToggle();

                    $(".apply-status").on('change', function () {
                        var url       = $(this).attr('data-href');
                        var field     = $(this).attr('data-field');
                        var value     = $(this).is(':checked');
                        var data_post = 'field=' + field + '&value=' + value;

                        $.ajax({ url: url, type: 'POST', data: data_post })
                            .done(function (res) {
                                if (res.error == false) {
                                    Swal.fire({ title: 'Berhasil', html: res.message, type: 'success', showConfirmButton: false, timer: 5000 });
                                } else {
                                    Swal.fire({ title: 'Gagal', text: res.message, type: 'error', showConfirmButton: false, timer: 5000 });
                                }
                            })
                            .fail(function () {
                                Swal.fire({ title: 'Oups', text: 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin', type: 'error', showConfirmButton: false, timer: 5000 });
                            });
                    });
                } catch(e) { console.error('DT drawCallback error:', e); }
            },

            "initComplete": function (settings, json) {
                var $searchInput = $('div.dataTables_filter input');
                $searchInput.unbind();
                $searchInput.bind('keyup', function (e) {
                    if (e.keyCode == 13) {
                        if (this.value.length === 0) t.search('').draw();
                        if (this.value.length >= 3)  t.search(this.value).draw();
                    }
                });
            }
        });
    });

    // Klik group row → toggle sort
    $('#tbl_data tbody').on('click', 'tr.group', function () {
        var currentOrder = t.order()[0];
        if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
            t.order([groupColumn, 'desc']).draw();
        } else {
            t.order([groupColumn, 'asc']).draw();
        }
    });

    // Konfirmasi hapus
    $("body").on("click", ".remove-data", function () {
        var url = $(this).attr('data-href');
        Swal.fire({
            title             : '<?= lang('App.swal.are_you_sure') ?>',
            text              : "<?= lang('App.swal.can_not_be_restored') ?>",
            type              : 'warning',
            showCancelButton  : true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor : '#dd6b55',
            confirmButtonText : '<?= lang('App.btn.yes') ?>',
            cancelButtonText  : '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.value) window.location.href = url;
        });
        return false;
    });
</script>
<?= $this->endSection('script'); ?>