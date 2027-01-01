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
				<div>Tag
					<div class="page-title-subheading">Daftar semua Tag</div>
				</div>
			</div>
			<div class="page-title-actions">
				<nav class="" aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i></a></li>
						<li class="breadcrumb-item">Administrasi</li>
						<li class="breadcrumb-item">Pengaturan Katalog</li>
						<li class="breadcrumb-item" aria-current="page">Tag</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>

	<div class="main-card mb-3 card">
		<div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate"> </i>Tabel Tag
			<div class="btn-actions-pane-right actions-icon-btn">
				<?php if (is_allowed('master-tag/create')) : ?>
					<a href="<?= base_url('master-tag/create') ?>" class=" btn btn-success" title=""><i class="fa fa-plus"></i> Tambah </a>
				<?php endif; ?>
			</div>
		</div>
		<div class="card-body">
			<?= get_message('message'); ?>
			<table style="width: 100%;" id="tbl_data" class="table table-hover table-striped table-bordered">
				<thead>
					<tr>
						<th class="text-center" width="35">No </th>
						<th class="text-center" width="">Format</th>
						<th class="text-center" width="">Group</th>
						<th class="text-center" width="">Tag</th>
						<th class="text-center" width="">Nama</th>
						<th class="text-center" width="">Enabled</th>
						<th class="text-center" width="">Fixed</th>
						<th class="text-center" width="">Mandatory</th>
						<th class="text-center" width="">Repeatable</th>
						<th class="text-center" width="">Customable</th>
						<th class="text-center" width="">Length</th>
						<th class="text-center" style="min-width: 150px;">Aksi</th>
					</tr>
				</thead>
                <tbody>
                    <?php $no = 1; foreach ($tag as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= esc($row->format) ?></td>
                        <td class="text-center"><?= esc($row->group) ?></td>
                        <td><b><?= esc($row->tag) ?></b></td>
                        <td><?= esc($row->name) ?></td>
                        <td class="text-center"><input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-tag/switch/' . $row->id) ?>" data-field="enabled" <?= $row->enabled == 1 ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini"></td>
                        <td class="text-center"><input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-tag/switch/' . $row->id) ?>" data-field="fixed" <?= $row->fixed == 1 ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini"></td>
                        <td class="text-center"><input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-tag/switch/' . $row->id) ?>" data-field="mandatory" <?= $row->mandatory == 1 ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini"></td>
                        <td class="text-center"><input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-tag/switch/' . $row->id) ?>" data-field="repeatable" <?= $row->repeatable == 1 ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini"></td>
                        <td class="text-center"><input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-tag/switch/' . $row->id) ?>" data-field="iscustomable" <?= $row->customable == 1 ? 'checked' : '' ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini"></td>
                        <td class="text-center"><?= esc($row->length) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('master-tag/edit/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-warning"><i class="pe-7s-note font-weight-bold"> </i></a>
                            <a href="javascript:void(0);" data-href="<?= base_url('master-tag/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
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
        t = $('#tbl_data').DataTable({
            "responsive": true,
            "scrollX": true,
            "scrollCollapse": true,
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
                    "sLast": "<i class='fa fa-chevron-double-right"></i>",
                    "sFirst": "<i class='fa fa-chevron-double-left"></i>",
                }
            },
            "drawCallback": function(data, type, full, meta) {
                $('[data-toggle="tooltip"]').tooltip();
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
                            if (res.error == false) {
                                Swal.fire({
                                    title: 'Berhasil',
                                    html: res.message,
                                    type: 'success',
                                    showConfirmButton: false,
                                    timer: 5000,
                                }).then(() => {});
                            } else {
                                Swal.fire({
                                    title: 'Gagal',
                                    text: res.message,
                                    type: 'error',
                                    showConfirmButton: false,
                                    timer: 5000
                                }).then(() => {});
                            }
                        })
                        .fail(function(res) {
                            Swal.fire({
                                title: 'Oups',
                                text: 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin',
                                type: 'error',
                                showConfirmButton: false,
                                timer: 5000
                            }).then(() => {});
                        });
                });
            }
        });
    });
				});
			},
			"initComplete": function(settings, json) {
				var $searchInput = $('div.dataTables_filter input');
				$searchInput.unbind();
				$searchInput.bind('keyup', function(e) {
					if (e.keyCode == 13) {
						if (this.value.length == 0) {
							t.search('').draw();
						}

						if (this.value.length >= 3) {
							t.search(this.value).draw();
						}
					}
				});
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