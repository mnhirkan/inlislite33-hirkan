<?= $this->extend('App\Views\layout\katalog'); ?>

<?= $this->section('page'); ?>
<div class="app-page-title">
  <div class="page-title-wrapper">
    <div class="page-title-heading">
      <div class="page-title-icon">
        <i class="pe-7s-book icon-gradient bg-strong-bliss"></i>
      </div>
      <div>Katalog
        <div class="page-title-subheading">Daftar semua Katalog</div>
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
  <div class="card-header katalog-card-header">
    <span><i class="header-icon lnr-list"></i> Tabel Daftar Katalog</span>
    <div class="katalog-add-wrap">
      <?php if (function_exists('is_allowed') && is_allowed('katalog/create')) : ?>
        <?php if (function_exists('get_setting_parameter') && get_setting_parameter('FormEntriKatalog', function_exists('is_profiling') ? is_profiling() : false) == 'Simple') : ?>
          <button type="button" class="btn btn-primary kad-toggle" data-toggle="kad-menu" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-plus"></i> <span>+ Tambah Katalog</span> <i class="fa fa-caret-down" aria-hidden="true"></i>
          </button>
          <div class="kad-menu" id="kadMenu">
            <a href="<?= base_url('katalog/create?rda=1') ?>"><i class="fa fa-file-alt"></i> Katalog RDA</a>
            <a href="<?= base_url('katalog/create?rda=0') ?>"><i class="fa fa-file"></i> Katalog AACR</a>
          </div>
        <?php else : ?>
          <a href="<?= base_url('katalog/create_marc') ?>" class="btn btn-success kad-toggle">Tambah Katalog</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body">
    <div class="katalog-bulk-bar" id="katalogBulkBar">
      <span class="katalog-bulk-count"><span id="katalogBulkCount">0</span> item terpilih</span>
      <button type="button" id="proses_karantina" class="btn btn-warning"><i class="fa fa-shopping-cart"></i> Pindahkan ke Karantina</button>
      <button type="button" id="proses_opac" class="btn btn-primary"><i class="fa fa-check-square"></i> Tampilkan di OPAC</button>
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
#tbl_data td:nth-child(4) { white-space: normal; word-break: break-word; }
table.dataTable#tbl_data thead th,
table.dataTable#tbl_data thead td { font-size: .8125rem !important; white-space: nowrap; }
table.dataTable#tbl_data tbody td { font-size: .8125rem !important; }
table.dataTable#tbl_data tbody tr td { font-size: .8125rem !important; }
#tbl_data .btn { font-size: .75rem; padding: .2rem .5rem; }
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

  var isMobileTable = window.innerWidth <= 768;

  var t = $('#tbl_data').DataTable({
    processing: true,
    serverSide: true,
    responsive: {
      details: {
        display: $.fn.dataTable.Responsive.display.childRow,
        renderer: function(api, rowIdx, columns) {
          var hidden = columns.filter(function(col) { return col.hidden; });
          var rows = '';

          hidden.forEach(function(col) {
            var idx = col.columnIndex;
            // 0 = No, 1 = checkbox, 2 = BIBID (ditampilkan sebagai sub-teks judul)
            if (idx === 0 || idx === 1 || idx === 2) return;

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
      { targets: 0, responsivePriority: 1 },
      { targets: 1, responsivePriority: 2 },
      { targets: 2, responsivePriority: 90 },
      { targets: 3, responsivePriority: 3 },
      { targets: 4, responsivePriority: 90 },
      { targets: 5, responsivePriority: 90 },
      { targets: 6, responsivePriority: 90 },
      { targets: 7, responsivePriority: 90 },
      { targets: 8, responsivePriority: 90 },
      { targets: 9, responsivePriority: 90 }
    ],
    ajax: {
      url: '<?= site_url('api/katalog/datatable') ?>',
      type: 'POST'
    },
    dom: "<'katalog-toolbar row mb-2'<'k-len'l><'k-search'f>>" +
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
      { data: 'Title', className: 'katalog-title-cell', render: function(val, type, row) {
          if (type === 'display' && val) {
            var bib = row.BIBID || '';
            var escBib = $('<div>').text(bib).html();
            var escTitle = $('<div>').text(val).html();
            return '<div class="k-title">' + escTitle + '</div><div class="k-bibid">' + escBib + '</div>';
          }
          return val;
        }
      },
      { data: 'Publisher', className: 'text-center' },
      { data: 'PhysicalDescription', className: 'text-center', render: function(val) { return val && val.toLowerCase() === 'lain-lain' ? '' : val; } },
      { data: 'CallNumber', className: 'text-center' },
      { data: 'Eksemplar', className: 'text-center', searchable: false, orderable: false },
      { data: 'IsRDA', className: 'text-center', orderable: false, searchable: false },
      { data: 'action', className: 'text-center', orderable: false, searchable: false }
    ],
    order: [[3, 'asc']],
    drawCallback: function() {
      $('[data-toggle="tooltip"]').tooltip();
      toggleBulkBar();
    }
  });

  function toggleBulkBar() {
    var count = $('#tbl_data input[name="ID[]"]:checked').length;
    $('#katalogBulkCount').text(count);
    if (count > 0) {
      $('#katalogBulkBar').addClass('show');
    } else {
      $('#katalogBulkBar').removeClass('show');
    }
  }

  $(document).on('change', '#tbl_data input[name="ID[]"]', function() {
    toggleBulkBar();
  });

  $('.check_data').on('click', function() {
    $('#tbl_data input:checkbox').not(this).prop('checked', this.checked);
    toggleBulkBar();
  });

  $('#proses_karantina').on('click', function() {
    var serialize_bulk = $('#form_items').serialize();
    var url = "<?= base_url('katalog/proses_karantina') ?>?" + serialize_bulk;
    Swal.fire({
      title: 'Anda yakin?',
      html: 'Semua katalog yang terpilih akan ditambah ke Karantina Katalog',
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

  $('#proses_opac').on('click', function() {
    var serialize_bulk = $('#form_items').serialize();
    var url = "<?= base_url('katalog/proses_opac') ?>?" + serialize_bulk;
    Swal.fire({
      title: 'Anda yakin?',
      html: 'Semua katalog yang terpilih akan ditampilkan di OPAC',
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

  $(document).on('change', '.apply-status', function() {
    var url = $(this).data('href');
    var field = $(this).data('field');
    var value = $(this).is(':checked');
    $.ajax({
      url: url,
      type: 'POST',
      data: { field: field, value: value }
    }).done(function(res) {
      if (res.error == false) {
        Swal.fire({ title: 'Berhasil', text: res.message, icon: 'success', showConfirmButton: false, timer: 3000 });
      } else {
        Swal.fire({ title: 'Gagal', text: res.message, icon: 'error', showConfirmButton: false, timer: 3000 });
      }
    }).fail(function() {
      Swal.fire({ title: 'Oups', text: 'Terjadi kesalahan', icon: 'error', showConfirmButton: false, timer: 3000 });
    });
  });

  $(document).on('click', '.remove-data', function() {
    var url = $(this).data('href');
    Swal.fire({
      title: 'Anda yakin?',
      text: 'Data yang sudah dihapus tidak dapat dikembalikan lagi',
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

  // Dropdown "Tambah Katalog" (RDA / AACR)
  var kadMenu = document.getElementById('kadMenu');
  if (kadMenu) {
    document.querySelectorAll('[data-toggle="kad-menu"]').forEach(function(toggle) {
      toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = kadMenu.classList.contains('show');
        kadMenu.classList.toggle('show', !isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
      });
    });
    document.addEventListener('click', function() {
      kadMenu.classList.remove('show');
      document.querySelectorAll('[data-toggle="kad-menu"]').forEach(function(t) {
        t.setAttribute('aria-expanded', 'false');
      });
    });
    kadMenu.addEventListener('click', function(e) { e.stopPropagation(); });
  }
});
</script>
<?= $this->endSection('script'); ?>
