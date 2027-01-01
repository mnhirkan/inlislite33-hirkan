<?= $this->extend('App\Views\layout\katalog'); ?>

<?= $this->section('page'); ?>
<div class="app-page-title">
  <div class="page-title-wrapper">
    <div class="page-title-heading">
      <div class="page-title-icon">
        <i class="pe-7s-server icon-gradient bg-strong-bliss"></i>
      </div>
      <div>Karantina Katalog
        <div class="page-title-subheading">Daftar semua Karantina Katalog</div>
      </div>
    </div>
    <div class="page-title-actions">
                   <nav class="" aria-label="breadcrumb">
                       <ol class="breadcrumb">
                           <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                           <li class="breadcrumb-item" aria-current="page">Katalog</li>
                       </ol>
                   </nav>
               </div>
  </div>
</div>

<div class="main-card mb-3 card">
  <div class="card-header">
    <span><i class="header-icon lnr-list icon-gradient bg-plum-plate"></i> Tabel Karantina Katalog</span>
  </div>
  <div class="card-body">
    <div class="mb-3 pb-3 border-bottom">
      <button type="button" id="pulihkan_katalog" class="btn btn-warning"><i class="fa fa-undo"></i> Pulihkan dari Karantina</button>
      <button type="button" id="hapus_permanen" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus Permanen</button>
    </div>
    <form name="form_items" id="form_items">
      <table style="width:100%" id="tbl_data" class="table table-hover table-striped table-bordered">
        <thead>
          <tr>
            <th class="text-center" style="width:40px">No</th>
            <th class="text-center" style="width:40px"><input type="checkbox" class="check_data" title="Pilih Semua"></th>
            <th class="text-center" style="width:100px">BIBID</th>
            <th class="text-center" style="min-width:350px">Judul</th>
            <th class="text-center" style="width:180px">Publisher</th>
            <th class="text-center" style="width:150px">Deskripsi Fisik</th>
            <th class="text-center" style="width:150px">No. Panggil</th>
            <th class="text-center" style="width:90px">Eksemplar</th>
            <th class="text-center" style="width:120px">Pedoman Katalog</th>
            <th class="text-center" style="width:70px">Aksi</th>
          </tr>
        </thead>
      </table>
    </form>
  </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('style'); ?>
<style>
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
.app-page-title .page-title-icon {
  padding: 0; width: 50px; height: 50px;
}
#tbl_data { font-size: .8125rem; width: 100% !important; table-layout: auto; }
#tbl_data td { vertical-align: middle; }
#tbl_data td:nth-child(3) { white-space: normal; word-break: break-word; }
table.dataTable#tbl_data thead th,
table.dataTable#tbl_data thead td { font-size: .8125rem !important; white-space: nowrap; }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('script'); ?>
<script>
$(function() {
  <?php if (session()->getFlashdata('swal_icon')) : ?>
  Swal.fire({
    icon: '<?= session()->getFlashdata('swal_icon') ?>',
    title: '<?= session()->getFlashdata('swal_title') ?>',
    html: '<?= addslashes(session()->getFlashdata('swal_html') ?? session()->getFlashdata('swal_text') ?? '') ?>',
    showConfirmButton: false,
    timer: 3000
  });
  <?php endif; ?>

  var t = $('#tbl_data').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    scrollX: true,
    scrollCollapse: true,
    ajax: {
      url: '<?= site_url('api/katalog/datatable/1') ?>',
      type: 'POST'
    },
    dom: "<'row mb-2'<'col-md-6 col-sm-12 text-left'l><'col-md-6 col-sm-12 text-right'f>>" +
         "<'row'<'col-md-12'tr>>" +
         "<'row mt-2'<'col-md-5 col-sm-12 text-left'i><'col-md-7 col-sm-12 d-flex justify-content-end'p>>",
    pagingType: "simple_numbers",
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
      { data: 'no', className: 'text-center', orderable: false, searchable: false },
      { data: 'ID', className: 'text-center', orderable: false, searchable: false },
      { data: 'BIBID', className: 'text-center' },
      { data: 'Title' },
      { data: 'Publisher', className: 'text-center' },
      { data: 'PhysicalDescription', className: 'text-center' },
      { data: 'CallNumber', className: 'text-center' },
      { data: 'Eksemplar', className: 'text-center', searchable: false, orderable: false },
      { data: 'IsRDA', className: 'text-center', orderable: false, searchable: false },
      { data: 'action', className: 'text-center', orderable: false, searchable: false }
    ],
    order: [[3, 'asc']],
    drawCallback: function() {
      $('[data-toggle="tooltip"]').tooltip();
    }
  });

  $('.check_data').on('click', function() {
    $('#tbl_data input:checkbox').not(this).prop('checked', this.checked);
  });

  $('#pulihkan_katalog').on('click', function() {
    var serialize_bulk = $('#form_items').serialize();
    var url = "<?= base_url('katalog/pulihkan_katalog') ?>?" + serialize_bulk;
    Swal.fire({
      title: 'Anda yakin?',
      html: "Semua katalog yang terpilih akan dipulihkan <br>ke Daftar Katalog",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#dd6b55',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then(function(r) {
      if (r.value) window.location.href = url;
    });
  });

  $('#hapus_permanen').on('click', function() {
    var serialize_bulk = $('#form_items').serialize();
    var url = "<?= base_url('katalog/hapus_permanen') ?>?" + serialize_bulk;
    Swal.fire({
      title: 'Anda yakin?',
      html: "Semua katalog yang terpilih akan dihapus permanen.<br><?= lang('App.swal.can_not_be_restored') ?>",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#dd6b55',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then(function(r) {
      if (r.value) window.location.href = url;
    });
  });

  $(document).on('click', '.remove-data', function() {
    var url = $(this).data('href');
    Swal.fire({
      title: '<?= lang('App.swal.are_you_sure') ?>',
      text: "<?= lang('App.swal.can_not_be_restored') ?>",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#dd6b55',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then(function(r) {
      if (r.value) window.location.href = url;
    });
  });
});
</script>
<?= $this->endSection('script'); ?>
