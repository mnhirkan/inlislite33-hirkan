<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Katalog List</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.11/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@2.5.0/css/responsive.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.11/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.11/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive@2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@2.5.0/js/responsive.bootstrap5.min.js"></script>
</head>
<body>
<div class="container-fluid py-3">
  <h2>Katalog List</h2>
  <table id="tbl_data" class="table table-striped table-bordered" style="width:100%">
    <thead>
      <tr>
        <th>No</th>
        <th>BIBID</th>
        <th>Title</th>
        <th>Edition</th>
        <th>Publisher</th>
        <th>CallNumber</th>
        <th>Eksemplar</th>
        <th>IsOPAC</th>
        <th>IsRDA</th>
        <th>Aksi</th>
      </tr>
    </thead>
  </table>
</div>
<script>
$(document).ready(function() {
  console.log('jQuery version:', $.fn.jquery);
  console.log('DataTable available:', typeof $.fn.DataTable);
  
  $('#tbl_data').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= site_url('api/katalog/datatable') ?>',
      type: 'GET'
    },
    columns: [
      { data: 'no', orderable: false, searchable: false },
      { data: 'BIBID' },
      { data: 'Title' },
      { data: 'Edition' },
      { data: 'Publisher' },
      { data: 'CallNumber' },
      { data: 'Eksemplar' },
      { data: 'IsOPAC', orderable: false, searchable: false },
      { data: 'IsRDA', orderable: false, searchable: false },
      { data: 'action', orderable: false, searchable: false }
    ],
    order: [[2, 'asc']],
    responsive: true
  });
});
</script>
</body>
</html>
