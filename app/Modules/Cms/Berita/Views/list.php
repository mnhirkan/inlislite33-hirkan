<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
helper('text');
?>

<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('page') ?>
<div class="app-page-title">
  <div class="page-title-wrapper">
    <div class="page-title-heading">
      Berita <?= ucwords(unslugify($slug)) ?>
      <div class="page-title-subheading">Daftar semua Berita</div>
    </div>
    <div class="page-title-actions">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Berita</li>
            </ol>
        </nav>
    </div>
  </div>
</div>

<div class="d-none fx-add-slot">
  <a href="<?= base_url('cms/berita/create?slug=' . $slug) ?>" class="btn btn-primary fx-add-btn">
    <i class="fa fa-plus"></i> Tambah Berita
  </a>
</div>

<div class="main-card mb-3 card">
  <div class="card-body">
    <?= get_message('message') ?>
    <div class="table-responsive">
      <table style="width: 100%;" id="tbl_pages" class="table table-hover">
        <thead>
          <tr>
            <th>No.</th>
            <th>Judul Berita</th>
            <th>Keterangan</th>
            <th>Urutan</th>
            <th>Status</th>
            <th width="150">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($berita)): $no = 1; ?>
            <?php foreach ($berita as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><b><?= esc($row->title) ?></b></td>
              <td><?= character_limiter(esc($row->description), 100) ?></td>
              <td><?= $row->sort ?></td>
              <td>
                <?php if ($row->active == 1): ?>
                  <span class="badge bg-success">Active</span>
                <?php else: ?>
                  <span class="badge bg-danger">Inactive</span>
                <?php endif; ?>
              </td>
              <td class="text-nowrap">
                <a href="<?= base_url('cms/berita/edit/' . $row->id) ?>" class="btn btn-primary btn-sm show-data" title="Ubah"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('cms/berita/apply_status/' . $row->id . '?field=active&value=1') ?>" class="btn btn-success btn-sm active-data" title="Active"><i class="fas fa-check"></i></a>
                <a href="<?= base_url('cms/berita/apply_status/' . $row->id . '?field=active&value=0') ?>" class="btn btn-warning btn-sm draft-data" title="Inactive"><i class="fas fa-times"></i></a>
                <a href="javascript:void(0);" data-href="<?= base_url('cms/berita/delete/' . $row->id) ?>" class="btn btn-danger btn-sm remove-data" title="Hapus"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td></td><td></td><td></td><td></td><td></td><td class="text-center">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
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

$(document).ready(function() {
  $('#tbl_pages').DataTable({
    dom: '<"fx-table-toolbar"lf>t<"fx-table-footer"ip>',
    pagingType: 'full_numbers',
    pageLength: 10,
    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Semua']],
    language: {
      search: '',
      searchPlaceholder: 'Cari berita...',
      lengthMenu: 'Tampilkan _MENU_ data',
      info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
      infoEmpty: 'Tidak ada data',
      infoFiltered: '(difilter dari _MAX_ total data)',
      zeroRecords: 'Data tidak ditemukan',
      emptyTable: 'Tidak ada data',
      paginate: {
        first: '<i class="fa fa-chevron-double-left"></i>',
        previous: '<i class="fa fa-chevron-left"></i>',
        next: '<i class="fa fa-chevron-right"></i>',
        last: '<i class="fa fa-chevron-double-right"></i>'
      }
    },
    columnDefs: [{ searchable: false, orderable: false, targets: [0, 5] }],
    order: [],
    initComplete: function (settings) {
      var $wrap = $(settings.nTableWrapper);
      $('.fx-add-slot').children().appendTo($wrap.find('.fx-table-toolbar'));
      $('.fx-add-slot').remove();
    }
  });
});

$("body").on("click", ".remove-data", function() {
  var url = $(this).attr('data-href');
  Swal.fire({
    title: '<?= lang('App.swal.are_you_sure') ?>',
    text: "<?= lang('App.swal.can_not_be_restored') ?>",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#1565c0',
    cancelButtonColor: '#dd6b55',
    confirmButtonText: '<?= lang('App.btn.yes') ?>',
    cancelButtonText: '<?= lang('App.btn.no') ?>'
  }).then((result) => {
    if (result.value) { window.location.href = url; }
  });
  return false;
});
</script>
<?= $this->endSection('script') ?>
