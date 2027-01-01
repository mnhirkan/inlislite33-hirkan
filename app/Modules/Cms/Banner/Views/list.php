<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
helper('text');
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
<div class="app-page-title">
  <div class="page-title-wrapper">
    <div class="page-title-heading">
      <div class="page-title-icon">
        <i class="fas fa-images icon-gradient bg-strong-bliss"></i>
      </div>
      <div>Banner <?= ucwords(unslugify($slug)) ?>
        <div class="page-title-subheading">Daftar semua Banner</div>
      </div>
    </div>
    <div class="page-title-actions">
        <nav class="" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Banner</li>
            </ol>
        </nav>
    </div>
  </div>
</div>
<div class="main-card mb-3 card">
  <div class="card-header">
    <span><i class="fas fa-list me-1"></i> Tabel Banner <?= ucwords(unslugify($slug)) ?></span>
    <a href="<?= base_url('cms/banner/create?slug=' . $slug) ?>" class="btn btn-success btn-sm" style="margin-left:auto"><i class="fa fa-plus"></i> Tambah Banner</a>
  </div>
  <div class="card-body">
    <?= get_message('message'); ?>
    <div class="table-responsive">
      <table style="width: 100%;" id="tbl_pages" class="table table-hover table-striped table-bordered">
        <thead>
          <tr>
            <th>No.</th>
            <th width="80">Cover</th>
            <th>Kategori</th>
            <th>Judul Banner</th>
            <th>Keterangan</th>
            <th>Urutan</th>
            <th>Status</th>
            <th width="190">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($banner)): $no = 1; ?>
            <?php foreach ($banner as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if (!empty($row->file_cover)): ?>
                  <img src="<?= base_url('uploads/banner/' . $row->file_cover) ?>" alt="" style="width:60px;height:40px;object-fit:cover;border-radius:4px;">
                <?php endif; ?>
              </td>
              <td><?= esc($row->category) ?></td>
              <td><b><?= esc($row->title) ?></b></td>
              <td><?= character_limiter(esc($row->description), 80) ?></td>
              <td><?= $row->sort ?></td>
              <td>
                <?php if ($row->active == 1): ?>
                  <span class="badge bg-success">Active</span>
                <?php else: ?>
                  <span class="badge bg-danger">Inactive</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="<?= base_url('cms/banner/edit/' . $row->id) ?>" class="btn btn-primary btn-sm show-data" title="Ubah"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('cms/banner/apply_status/' . $row->id . '?field=active&value=1') ?>" class="btn btn-success btn-sm active-data" title="Active"><i class="fas fa-check"></i></a>
                <a href="<?= base_url('cms/banner/apply_status/' . $row->id . '?field=active&value=0') ?>" class="btn btn-warning btn-sm draft-data" title="Inactive"><i class="fas fa-times"></i></a>
                <a href="javascript:void(0);" data-href="<?= base_url('cms/banner/delete/' . $row->id) ?>" class="btn btn-danger btn-sm remove-data" title="Hapus"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
$(document).ready(function() {
  <?php if (session()->getFlashdata('swal_icon')) : ?>
    Swal.fire({
      type: '<?= session()->getFlashdata('swal_icon') ?>',
      title: '<?= session()->getFlashdata('swal_title') ?>',
      html: '<?= session()->getFlashdata('swal_html') ?? session()->getFlashdata('swal_text') ?>',
      showConfirmButton: false,
      timer: 3000,
      icon: 'success'
    });
  <?php endif; ?>
});

var t;
$(document).ready(function() {
  t = $('#tbl_pages').DataTable({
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
    "columnDefs": [{"searchable": false, "orderable": false, "targets": [0, 1, 7]}],
    "order": []
  });
});

$("body").on("click", ".remove-data", function() {
  var url = $(this).attr('data-href');
  Swal.fire({
    title: '<?= lang('App.swal.are_you_sure') ?>',
    text: "<?= lang('App.swal.can_not_be_restored') ?>",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: '<?= lang('App.btn.yes') ?>',
    cancelButtonText: '<?= lang('App.btn.no') ?>',
    reverseButtons: false
  }).then((result) => {
    if (result.value) { window.location.href = url; }
  });
  return false;
});
</script>
<?= $this->endSection('script'); ?>
