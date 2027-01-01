<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style') ?>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="app-main__inner">
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-note icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Visitor <?= ucwords(unslugify($slug)) ?>
                    <div class="page-title-subheading">Daftar semua Visitor
                    </div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(
                                                                    'dashboard'
                                                                ) ?>"><i class="fa fa-home"></i> Beranda</a></li>
                        <li class="breadcrumb-item">Visitor </li>
                        <li class="active breadcrumb-item" aria-current="page"><?= ucwords(
                                                                                    unslugify($slug)
                                                                                ) ?> </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card">
        <div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate">
            </i>Tabel Visitor <?= ucwords(unslugify($slug)) ?>
            <div class="btn-actions-pane-right actions-icon-btn">

            </div>
        </div>
        <div class="card-body">
            <?= get_message('message') ?>
            <table style="width: 100%;" id="tbl_visitor" class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th width="35">No. </th>
                        <th width="100">Timestamp</th>
                        <th width="100">IP Address</th>
                        <th>Permalink</th>
                        <th width="35">Hits</th>
                        <th width="90">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($visitor as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($row->created_at) ?></td>
                        <td><?= esc($row->ip_address) ?></td>
                        <td><?= permalink($row->slug) ?></td>
                        <td><?= $row->hits ?></td>
                        <td>
                            <a href="<?= base_url('visitor/detail/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Detail" class="btn btn-primary show-data"><i class="fa fa-eye"> </i></a>
                            <a href="javascript:void(0);" data-href="<?= base_url('visitor/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
<script>
    var t;
    $(document).ready(function() {
        t = $('#tbl_visitor').DataTable({
            "responsive": true,
            "dom": "<'row'<'col-md-6 col-sm-8 col-xs-12 text-left'f><'col-md-6 col-sm-4 col-xs-12 d-none d-sm-block text-right'p>>" +
                "<'row'<'col-md-12'tr>>" +
                "<'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12 text-right'i>>",
            "pagingType": "full_numbers",
            "oLanguage": {
                "sSearch": "<i class='fa fa-search'></i> _INPUT_",
                "sLengthMenu": "_MENU_",
                "oPaginate": {
                    "sNext": "<i class='fa fa-chevron-right'></i>",
                    "sPrevious": "<i class='fa fa-chevron-left'></i>",
                    "sLast": "<i class='fa fa-chevron-double-right'></i>",
                    "sFirst": "<i class='fa fa-chevron-double-left'></i>",
                }
            }
        });
    });

    $("body").on("click", ".remove-data", function() {
        var url = $(this).attr('data-href');
        console.log(url);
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
</script>
<?= $this->endSection('script') ?>