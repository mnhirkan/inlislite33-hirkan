<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="app-main__inner">
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-config icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Parameter
                    <div class="page-title-subheading">Daftar Semua Parameter</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item">Setting</li>
                        <li class="breadcrumb-item" aria-current="page">Paramater</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

   

    <ul class="body-tabs body-tabs-layout tabs-animated body-tabs-animated nav">
        <li class="nav-item">
            <a class="nav-link <?= ($slug == '') ? 'active' : '' ?>" href="<?= base_url('parameter/?slug=') ?>">
                <span>Semua</span>
            </a>
        </li>
        <?php foreach (get_ref('ref-parameter', 'slug') as $row) : ?>
            <li class="nav-item">
                <a class="nav-link <?= ($slug == (slugify($row->name))) ? 'active' : '' ?>" href="<?= base_url('parameter/?slug=' . slugify(($row->name))) ?>">
                    <span><?= $row->name ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="main-card mb-3 card">
        <div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate"> </i>Tabel Paramater
            <div class="btn-actions-pane-right actions-icon-btn">
                <a data-toggle="modal" data-target="#modal_create" href="javascript:void(0);" class=" btn btn-success" title=""><i class="fa fa-plus"></i> Tambah Parameter</a>
            </div>
        </div>
        <div class="card-body">
            <table style="width: 100%;" id="tbl_params" class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" width="35">No</th>
                        <th class="text-center" width="100">Kategori</th>
                        <th class="text-center">Nama Parameter</th>
                        <th class="text-center">Nilai Parameter</th>
                        <th class="text-center">Keterangan</th>
                        <th class="text-center" width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($parameter as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><b><?= esc($row->category) ?></b></td>
                        <td><?= esc($row->name) ?></td>
                        <td><?= esc($row->value) ?></td>
                        <td><?= esc(character_limiter($row->description ?? '', 100)) ?></td>
                        <td class="text-center">
                            <a href="javascript:void(0);" data-href="<?= base_url('api/parameter/show/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-warning show-data"><i class="pe-7s-note font-weight-bold"> </i></a>
                            <a href="javascript:void(0);" data-href="<?= base_url('parameter/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= $this->include('Parameter\Views\add_modal'); ?>
<?= $this->include('Parameter\Views\update_modal'); ?>
<script>
    var t;
    $(document).ready(function() {
        t = $('#tbl_params').DataTable({
            "responsive": true,
            "dom": "<'row mb-2'<'col-md-6 col-sm-12 text-left'l><'col-md-6 col-sm-12 text-right'f>>" +
                   "<'row'<'col-md-12'tr>>" +
                   "<'row mt-2'<'col-md-5 col-sm-12 text-left'i><'col-md-7 col-sm-12 d-flex justify-content-end'p>>",
            "pagingType": "full_numbers",
            "oLanguage": {
                "sSearch": "<i class='fa fa-search'></i> _INPUT_",
                "sLengthMenu": "_MENU_",
                "oPaginate": {
                    "sNext": "<i class='fa fa-chevron-right'></i>",
                    "sPrevious": "<i class='fa fa-chevron-left'></i>",
                    "sLast": "<i class='fa fa-chevron-double-right'></i>",
                    "sFirst": "<i class='fa fa-chevron-double-left"></i>",
                }
            },
            "drawCallback": function(data, type, full, meta) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    });

    $('#search_name').on('keyup', function(e) {
        t.columns('name:name').search(this.value).draw();
    });

    $('#search_value').on('keyup', function() {
        t.columns('value:name').search(this.value).draw();
    });

    $('#search_description').on('keyup', function() {
        t.columns('description:name').search(this.value).draw();
    });

    $('#tbl_params').on('click', '.remove-data', function() {
        var url = $(this).attr('data-href');
        Swal.fire({
            title: '<?= lang('App.swal.are_you_sure') ?>',
            text: "<?= lang('App.swal.can_not_be_restored') ?>",
            type: 'warning',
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

    $(".apply-param-status").on('change', function() {
        var switchStatus = $(this).is(':checked');
        var paramName = $(this).attr('data-param');
        var paramValue = $(this).attr('data-class');

        if (switchStatus) {
            setParameter(paramName, 1);
        } else {
            setParameter(paramName, 0);
        }
    });
</script>
<?= $this->endSection('script'); ?>