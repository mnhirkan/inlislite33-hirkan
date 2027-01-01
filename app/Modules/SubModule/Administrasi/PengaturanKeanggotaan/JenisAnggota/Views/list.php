<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<style>
	#tbl_data th,
	#tbl_data td {
		vertical-align: middle !important;
		white-space: nowrap;
	}
	#tbl_data td .btn-action-group {
		display: inline-flex;
		align-items: center;
		gap: 4px;
		flex-wrap: nowrap;
	}
	#tbl_data td .btn-action-group .btn {
		padding: 4px 8px;
		font-size: 12px;
	}
	.dataTables_scrollHeadInner,
	.dataTables_scrollHeadInner table {
		width: 100% !important;
	}
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="app-main__inner">
	<div class="app-page-title">
		<div class="page-title-wrapper">
			<div class="page-title-heading">
				<div class="page-title-icon">
					<i class="pe-7s-server icon-gradient bg-strong-bliss"></i>
				</div>
				<div>Jenis Anggota
					<div class="page-title-subheading">Daftar semua Jenis Anggota</div>
				</div>
			</div>
			<div class="page-title-actions">
				<nav class="" aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('jenisanggota') ?>"><i class="fa fa-home"></i> Home</a></li>
						<li class="breadcrumb-item" aria-current="page">Administrasi</li>
                        <li class="breadcrumb-item" aria-current="page">Pengaturan Keanggotaan</li>
						<li class="breadcrumb-item" aria-current="page">Jenis Anggota</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>

	<div class="main-card mb-3 card">
		<div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate"> </i>Tabel Jenis Anggota
			<div class="btn-actions-pane-right actions-icon-btn">
				
					 <a data-bs-toggle="modal" data-bs-target="#modal_create" data-toggle="modal" data-target="#modal_create" href="javascript:void(0);" class="btn btn-success" title="Tambah"><i class="fa fa-plus"></i> Jenis Anggota</a>
				
			</div>
		</div>
		<div class="card-body">
			<?= get_message('message'); ?>
			<div class="table-responsive">
			<table style="width: 100%;" id="tbl_data" class="table table-hover table-striped table-bordered">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Jenis Anggota</th>
						<th class="text-center">Masa Berlaku</th>
						<th class="text-center">Biaya Daftar</th>
						<th class="text-center">Biaya Perpanjang</th>
						<th class="text-center">Maks. Pinjam</th>
						<th class="text-center">Lama Pinjam</th>
						<th class="text-center">Lama Perpanjang</th>
						<th class="text-center">Maks. Perpanjang</th>
						<th class="text-center">Upload Dokumen</th>
						<th class="text-center">Default Lokasi</th>
						<th class="text-center">Default Bahan</th>
						<th class="text-center">Status</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
                <?php $no = 1; foreach ($jenisanggota as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><b><?= esc($row->jenisanggota) ?></b></td>
                    <td class="text-center"><?= formatRupiah($row->MasaBerlakuAnggota, '') . ' hari' ?></td>
                    <td class="text-right"><?= formatRupiah($row->BiayaPendaftaran) ?></td>
                    <td class="text-right"><?= formatRupiah($row->BiayaPerpanjangan) ?></td>
                    <td class="text-center"><?= $row->MaxPinjamKoleksi ?></td>
                    <td class="text-center"><?= formatRupiah($row->MaxLoanDays, '') . ' hari' ?></td>
                    <td class="text-center"><?= (int) ($row->DayPerpanjang ?? 0) . ' hari' ?></td>
                    <td class="text-center"><?= (int) ($row->CountPerpanjang ?? 0) > 0 ? (int) $row->CountPerpanjang . 'x' : '<span class="text-muted">Tidak boleh</span>' ?></td>
                    <td class="text-center">
                        <input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-jenis-anggota/switch/' . $row->id) ?>" data-checked="<?= ($row->UploadDokumenKeanggotaanOnline == 1) ? 'checked' : '' ?>" data-field="UploadDokumenKeanggotaanOnline" <?= ($row->UploadDokumenKeanggotaanOnline == 1) ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini">
                    </td>
                    <td class="text-center">
                        <a href="<?= base_url('master-jenis-anggota/defaultlokasi/' . $row->id) ?>" data-placement="top" title="Ubah" class="btn btn-primary show-data">Default Lokasi</a>
                    </td>
                    <td class="text-center">
                        <a href="<?= base_url('master-jenis-anggota/defaultbahan/' . $row->id) ?>" data-placement="top" title="Ubah" class="btn btn-primary show-data">Default Bahan</a>
                    </td>
                    <td class="text-center"><span class="badge badge-<?= $row->active == 1 ? 'success' : 'danger' ?> badge-pill"><?= $row->active == 1 ? 'Aktif' : 'Non Aktif' ?></span></td>
                    <td class="text-center">
                        <div class="btn-action-group">
                            <a href="javascript:void(0);" data-href="<?= base_url('api/master-jenis-anggota/detail/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary btn-sm show-data"><i class="pe-7s-note font-weight-bold"></i></a>
                            <a href="<?= base_url('master-jenis-anggota/apply_status/' . $row->id . '?field=active&value=1') ?>" data-id="<?= $row->id ?>" data-toggle="tooltip" data-placement="top" title="Active" class="btn btn-success btn-sm active-data"><i class="pe-7s-check font-weight-bold"></i></a>
                            <a href="<?= base_url('master-jenis-anggota/apply_status/' . $row->id . '?field=active&value=0') ?>" data-id="<?= $row->id ?>" data-toggle="tooltip" data-placement="top" title="Inactive" class="btn btn-warning btn-sm draft-data"><i class="pe-7s-close font-weight-bold"></i></a>
                            <a href="javascript:void(0);" data-href="<?= base_url('master-jenis-anggota/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus" class="btn btn-danger btn-sm remove-data"><i class="pe-7s-trash font-weight-bold"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
			</table>
			</div>
		</div>
	</div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= $this->include('JenisAnggota\Views\add_modal'); ?>
<?= $this->include('JenisAnggota\Views\update_modal'); ?>
<script>
	var t;
	$(document).ready(function() {
		t = $('#tbl_data').DataTable({
    "responsive": false,
    "scrollX": true,
    "autoWidth": false,
    "initComplete": function() {
        this.api().columns.adjust();
    },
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
            "sFirst": "<i class='fa fa-chevron-double-left'></i>",
        }
    },
    "drawCallback": function(data, type, full, meta) {
        $('.apply-status').bootstrapToggle();
        $(".apply-status").on('change', function() {
            var url = $(this).attr('data-href');
            var field = $(this).attr('data-field');
            var value = $(this).is(':checked');
            var data_post = 'field=' + field + '&value=' + value;
            $.ajax({
                    url: url,
                    type: 'POST',
                    data: data_post,
                })
                .done(function(res) {
                    console.log(res)
                    if (res.error == false) {
                        Swal.fire({
                            title: 'Berhasil',
                            icon: 'success',
                            html: res.message,
                            showConfirmButton: false,
                            timer: 5000,
                        }).then(() => {});
                    } else {
                        Swal.fire({
                            title: 'Gagal',
                            icon: 'error',
                            text: res.message,
                            showConfirmButton: false,
                            timer: 5000
                        }).then(() => {});
                    }
                })
                .fail(function(res) {
                    console.log(res);
                    Swal.fire({
                        title: 'Oups',
                        text: 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin',
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 5000
                    }).then(() => {});
                });
        });
    }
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