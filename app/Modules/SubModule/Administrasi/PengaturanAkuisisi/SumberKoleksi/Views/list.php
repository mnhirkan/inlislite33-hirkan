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
                    <i class="pe-7s-server icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Sumber Koleksi
                    <div class="page-title-subheading">Daftar semua Sumber Koleksi</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i></a></li>
                        <li class="breadcrumb-item">Administrasi</li>
                        <li class="breadcrumb-item">Pengaturan Akuisisi</li>
                        <li class="breadcrumb-item">Sumber Koleksi</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card col-md-12">
        <div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate"> </i>Tabel Sumber Koleksi
            <div class="btn-actions-pane-right actions-icon-btn">
                <?php if (is_allowed('master-sumber-koleksi/create')) : ?>
                    <a data-bs-toggle="modal" data-bs-target="#modal_create" data-toggle="modal" data-target="#modal_create" href="javascript:void(0);" class="btn btn-success" title="Tambah"><i class="fa fa-plus"></i> Sumber Koleksi</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?= get_message('message'); ?>
            <table style="width: 100%;" id="tbl_data" class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" width="35">No</th>
                        <th class="text-center">Sumber Koleksi</th>
                        <th class="text-center">Jumlah Koleksi</th>
                        <th class="text-center" width="100">Tanggal Update</th>
                        <th class="text-center" width="90">Status</th>
                        <th class="text-center" style="min-width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($sumber)) : ?>
                  <?php $no = 1; ?>
                  <?php foreach ($sumber as $row) : ?>
                    <tr>
                      <td class="text-center"><?= $no++ ?></td>
                      <td><b><?= esc($row->Nama) ?></b></td>
                      <td class="text-center"><?= $row->JumlahKoleksi ?></td>
                      <td class="text-center"><span class="badge badge-info"><?= $row->UpdateDate ?></span></td>
                      <td class="text-center">
                        <span class="badge badge-<?= $row->active == 1 ? 'success' : 'danger' ?> badge-pill"><?= $row->active == 1 ? 'Aktif' : 'Non Aktif' ?></span>
                      </td>
                      <td class="text-center">
                        <?php if ((user()->category ?? '') == 'admin' || $row->Branch_id != 0) : ?>
                          <a href="javascript:void(0);" data-href="<?= base_url('api/master-sumber-koleksi/detail/' . $row->ID) ?>" data-toggle="tooltip" title="Ubah" class="btn btn-primary btn-sm show-data"><i class="pe-7s-note font-weight-bold"></i></a>
                          <a href="<?= base_url('master-sumber-koleksi/apply_status/' . $row->ID . '?field=active&value=1') ?>" data-toggle="tooltip" title="Active" class="btn btn-success btn-sm active-data"><i class="pe-7s-check font-weight-bold"></i></a>
                          <a href="<?= base_url('master-sumber-koleksi/apply_status/' . $row->ID . '?field=active&value=0') ?>" data-toggle="tooltip" title="Inactive" class="btn btn-warning btn-sm draft-data"><i class="pe-7s-close font-weight-bold"></i></a>
                          <a href="javascript:void(0);" data-href="<?= base_url('master-sumber-koleksi/delete/' . $row->ID) ?>" data-toggle="tooltip" title="Hapus" class="btn btn-danger btn-sm remove-data"><i class="pe-7s-trash font-weight-bold"></i></a>
                        <?php else : ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else : ?>
                  <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= $this->include('SumberKoleksi\Views\add_modal'); ?>
<?= $this->include('SumberKoleksi\Views\update_modal'); ?>
<script>
    var t;
    $(document).ready(function() {
        t = $('#tbl_data').DataTable({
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
            },
            "columnDefs": [
                { targets: [0, 4, 5], searchable: false, orderable: false }
            ],
            "order": [[3, "desc"]]
        });
        $('[data-toggle="tooltip"]').tooltip();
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
<?= $this->endSection('script'); ?>