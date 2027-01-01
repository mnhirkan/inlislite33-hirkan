<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<style>
.dataTables_wrapper .dataTables_paginate .paginate_button {
  padding: 4px 10px; margin: 0 2px; border-radius: 6px;
  border: 1px solid #dee2e6; background: #fff; color: #0d6efd !important;
  font-size: .85rem; transition: all .15s;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: #e9ecef; border-color: #c0c5cc;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: #0d6efd; border-color: #0d6efd; color: #fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
  color: #adb5bd !important; border-color: #eee; background: #f8f9fa;
  cursor: default;
}
.dataTables_wrapper .dataTables_info {
  font-size: .85rem; color: #6c757d; padding-top: 8px;
}
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="app-main__inner">
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-note icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Faq <?= ucwords(unslugify($slug)) ?>
                    <div class="page-title-subheading">Daftar semua Faq
                    </div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Beranda</a></li>
                        <li class="breadcrumb-item">Faq </li>
                        <li class="active breadcrumb-item" aria-current="page"><?= ucwords(unslugify($slug)) ?> </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card">
        <div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate">
            </i>Tabel Faq <?= ucwords(unslugify($slug)) ?>
            <div class="btn-actions-pane-right actions-icon-btn">
                <?php if (is_allowed('faq/create')) : ?>
                    <a href="<?= base_url('cms/faq/create?slug=' . $slug) ?>" class=" btn btn-success" title=""><i class="fa fa-plus"></i>
                        Tambah Faq </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?= get_message('message'); ?>
            <table style="width: 100%;" id="tbl_pages" class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No. </th>
                        <th>Kategori</th>
                        <th>Judul Faq</th>
                        <th>Keterangan</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($faq as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge badge-primary badge-pill"><?= esc($row->category) ?></span>
                            <?php if (!empty($row->category_sub)): ?>
                            <br><span class="badge badge-secondary badge-pill"><?= esc($row->category_sub) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><b><?= esc($row->title) ?></b></td>
                        <td><?= esc(character_limiter($row->description, 100)) ?></td>
                        <td><?= esc($row->sort) ?></td>
                        <td><span class="badge badge-<?= $row->active == 1 ? 'success' : 'danger' ?> badge-pill"><?= $row->active == 1 ? 'Active' : 'Inactive' ?></span></td>
                        <td>
                            <a href="<?= base_url('cms/faq/edit/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>
                            <a href="<?= base_url('cms/faq/apply_status/' . $row->id . '?field=active&value=1') ?>" data-id="<?= $row->id ?>" data-toggle="tooltip" data-placement="top" title="Active" class="btn btn-success active-data"><i class="pe-7s-check font-weight-bold"> </i></a>
                            <a href="<?= base_url('cms/faq/apply_status/' . $row->id . '?field=active&value=0') ?>" data-id="<?= $row->id ?>" data-toggle="tooltip" data-placement="top" title="Inactive" class="btn btn-warning draft-data"><i class="pe-7s-close font-weight-bold"> </i></a>
                            <a href="javascript:void(0);" data-href="<?= base_url('cms/faq/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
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
<script>
    var t;
    $(document).ready(function() {
        t = $('#tbl_pages').DataTable({
            "responsive": true,
            "dom": "<'d-flex justify-content-between align-items-center mb-2'lf>" +
                "t" +
                "<'d-flex justify-content-between align-items-center mt-2'ip>",
            "pagingType": "full_numbers",
            "pageLength": 5,
            "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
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
            "drawCallback": function(data, type, full, meta) {
                $('[data-toggle="tooltip"]').tooltip();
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
<?= $this->endSection('script'); ?>