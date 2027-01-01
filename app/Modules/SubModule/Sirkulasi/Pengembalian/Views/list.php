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
		background: #ecfdf5;
		color: #047857;
		border: 1px solid #a7f3d0;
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
		background: linear-gradient(135deg, #059669 0%, #047857 100%);
		color: #ffffff !important;
		transform: translateY(-1px);
		box-shadow: 0 4px 12px rgba(5, 150, 105, 0.28);
		text-decoration: none !important;
	}
	.btn-struk-trx .btn-struk-icon {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 22px;
		height: 22px;
		border-radius: 50%;
		background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
				<div>Pengembalian
					<div class="page-title-subheading">Daftar semua Pengembalian</div>
				</div>
			</div>
   <div class="page-title-actions">
                   <nav class="" aria-label="breadcrumb">
                       <ol class="breadcrumb">
                           <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
                           <li class="breadcrumb-item" aria-current="page">Pengembalian</li>
                       </ol>
                   </nav>
               </div>
		</div>
	</div>

	<div class="main-card mb-3 card">
		<div class="card-header">Daftar Pengembalian
			<div class="btn-actions-pane-right actions-icon-btn">
				<?php if (is_allowed('sirkulasi-pengembalian/create')) : ?>
					<!-- <a data-toggle="modal" data-target="#modal_create" href="javascript:void(0);" class="btn btn-success" title="Tambah"><i class="fa fa-plus"></i> Pengembalian</a> -->
					<a href="<?= base_url('sirkulasi-pengembalian/create') ?>" class="btn btn-success">+ Pengembalian</a>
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
						<th class="text-center" width="150">Pinjam & Jatuh Tempo</th>
						<th class="text-center" width="115">Tgl. Kembali</th>
						<th class="text-center" width="145">Status & Lokasi</th>
					</tr>
				</thead>
				<tbody>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<script>
    // Index 6 adalah CollectionLoan_id yang berisi info Member & No Transaksi + tombol Lihat Struk
    var groupColumn = 6; 
    var t;

    $(document).ready(function() {
        t = $('#tbl_data').DataTable({
            "processing": true,
            "serverSide": true,
            "scrollCollapse": true,
            "scrollX": true,
            "ajax": {
                "url": '<?php echo site_url('api/sirkulasi-pengembalian/datatable/' . $slug) ?>',
                "error": function(x, status, error) { console.error('DT ajax error:', status, error, x.responseText); },
            },
            "columns": [
                { data: 'no', className: 'text-center', orderable: false }, // 0
                { data: 'NomorBarcode', className: 'text-center' },         // 1
                { data: 'Title' },                                          // 2
                { data: 'LoanDate', className: 'text-center' },             // 3
                { data: 'ActualReturn', className: 'text-center' },         // 4
                { data: 'LateDays', className: 'text-center' },             // 5
                { data: 'CollectionLoan_id', visible: false },              // 6 (Untuk Grouping)
                { data: 'Fullname', visible: false },                       // 7
                { data: 'MemberNo', visible: false },                       // 8
                { data: 'DueDate', visible: false },                        // 9
                { data: 'Publisher', visible: false },                      // 10
            ],
            "columnDefs": [
                {
                    targets: [0, 9],
                    searchable: false
                },
                {
                    targets: [0, 2, 3, 5],
                    orderable: false
                }
            ],
            "order": [[groupColumn, "desc"]],
            "drawCallback": function(settings) {
                try {
                    var api = this.api();
                    var rows = api.rows({ page: 'current' }).nodes();
                    var last = null;

                    api.column(groupColumn, { page: 'current' })
                        .data()
                        .each(function(group, i) {
                            if (last !== group) {
                                $(rows).eq(i).before(
                                    '<tr class="group"><td colspan="6">' + group + '</td></tr>'
                                );
                                last = group;
                            }
                        });
                } catch(e) { console.error('DT drawCallback error:', e); }
            },
            "initComplete": function(settings, json) {
                var $searchInput = $('div.dataTables_filter input');
                $searchInput.unbind();
                $searchInput.bind('keyup', function(e) {
                    if (e.keyCode == 13) {
                        t.search(this.value).draw();
                    }
                });
            }
        });
    });

    // Handle klik pada baris grup untuk sorting
    $('#tbl_data tbody').on('click', 'tr.group', function() {
        var currentOrder = t.order()[0];
        if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
            t.order([groupColumn, 'desc']).draw();
        } else {
            t.order([groupColumn, 'asc']).draw();
        }
    });
</script>
<?= $this->endSection('script'); ?>