<?php
$request = \Config\Services::request();
$slug = $request->getGet('slug') ?? 'depan';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style') ?>
<style>
	.table td,
	.table th {
		vertical-align: middle;
	}
</style>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="app-main__inner">
	<div class="app-page-title">
		<div class="page-title-wrapper">
			<div class="page-title-heading">
				<div class="page-title-icon">
					<i class="pe-7s-note2 icon-gradient bg-strong-bliss"></i>
				</div>
				<div>Template Kartu <?= ucwords(unslugify($slug)) ?> </li>
					<div class="page-title-subheading">Daftar semua Template Kartu
					</div>
				</div>
			</div>
			<div class="page-title-actions">
				<nav class="" aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Beranda</a></li>
						<li class="breadcrumb-item">Template Kartu</li>
						<li class="active breadcrumb-item" aria-current="page"><?= ucwords(unslugify($slug)) ?> </li>
					</ol>
				</nav>
			</div>
		</div>
	</div>

	<ul class="body-tabs body-tabs-layout tabs-animated body-tabs-animated nav">
		<?php $rows = ['depan', 'belakang']; ?>
		<?php foreach ($rows as $row) : ?>
			<li class="nav-item">
				<a class="nav-link <?= ($slug == $row) ? 'active' : '' ?>" href="<?= base_url('master-template?slug=' . $row) ?>">
					<span><?= strtoupper($row) ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="main-card mb-3 card">
		<div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate">
			</i>Tabel Template Kartu<?= ucwords(unslugify($slug)) ?>
			<div class="btn-actions-pane-right actions-icon-btn">
				<?php if (is_allowed('master-template/create')) : ?>
					<a href="<?= base_url('master-template/create?slug=' . $slug) ?>" class=" btn btn-success" title=""><i class="fa fa-plus"></i>
						Tambah Template Kartu</a>
				<?php endif; ?>
			</div>
		</div>
		<div class="card-body">
			<?= get_message('message') ?>
			<table style="width: 100%;" id="tbl_pages" class="table table-hover table-striped table-bordered">
				<thead>
					<tr>
						<th>No. </th>
						<th>Kategori</th>
						<th>Nama Template</th>
						<th>Keterangan</th>
						<th>Ukuran</th>
						<th>Background</th>
						<th>Aktif</th>
						<th width="150">Aksi</th>
					</tr>
				</thead>
				<tbody>
				    <?php $no = 1; foreach ($template as $row): ?>
				    <?php 
				        $default = base_url('uploads/default/no_cover.jpg');
				        $image = (!empty($row->file_image)) ? base_url('uploads/master-template/' . $row->file_image) : $default;
				        $checked = $row->active == 1 ? 'checked' : '';
				    ?>
				    <tr>
				        <td><?= $no++ ?></td>
				        <td><span class="badge badge-primary badge-pill"><?= esc($row->category) ?></span>
				            <?php if (!empty($row->category_sub)): ?>
				            <br><span class="badge badge-secondary badge-pill"><?= esc($row->category_sub) ?></span>
				            <?php endif; ?>
				        </td>
				        <td><b><?= esc($row->title) ?></b><br><?= esc($row->slug) ?></td>
				        <td><?= esc(character_limiter($row->description, 100)) ?></td>
				        <td class="text-center"><?= ($row->file_size ?? '0') . ' KB' ?></td>
				        <td class="text-center">
				            <a href="<?= $image ?>" class="image-link"><img width="100" class="rounded" src="<?= $default ?>" id="lazy<?= $row->id ?>" class="lazy" data-src="<?= $image ?>" onerror="this.onerror=null;this.src='<?= $default ?>';" alt=""></a>
				        </td>
				        <td>
				            <input type="checkbox" class="apply-status" data-href="<?= base_url('api/master-template/switch/' . $row->id) ?>" data-checked="<?= $checked ?>" data-field="active" <?= $checked ?> data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini">
				        </td>
				        <td class="text-center">
				            <a href="javascript:void(0);" data-parent="" data-id="<?= $row->id ?>" data-field="file_image" data-url="<?= base_url('api/master-template/upload_file') ?>" data-dz_url="<?= base_url('master-template/do_upload') ?>" data-controller="template" data-title="Upload File" data-sub_title="Format (.jpg,.jpeg,.png). Max 5MB" data-redirect="<?= base_url('master-template') ?>" data-format=".jpg,.jpeg,.png" data-count="1" data-max="5" data-toggle="tooltip" data-placement="top" title="Upload File" class="btn btn-primary upload-data"><i class="fa fa-upload"> </i></a>
				            <a href="<?= base_url('master-template/edit/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-warning show-data"><i class="pe-7s-note font-weight-bold"> </i></a>
				            <a href="javascript:void(0);" data-href="<?= base_url('master-template/delete/' . $row->id) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
				        </td>
				    </tr>
				    <?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
<?= $this->include('Widget\Views\modal_upload'); ?>
<script>
	var t;
	$(document).ready(function() {
		t = $('#tbl_pages').DataTable({
		    "responsive": true,
		    "dom": "<'row'<'col-md-6 col-sm-8 col-xs-12 text-left'f><'col-md-6 col-sm-4 col-xs-12 d-none d-sm-block text-right'p>>" +
		        "<'row'<'col-md-12'tr>>" +
		        "<'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12 text-right'i>>",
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
		        $('[data-toggle="tooltip"]').tooltip();
		        $('[id^="lazy"]').Lazy();
		        $('.image-link').magnificPopup({
		            type: 'image'
		        });
		        $('.apply-status').bootstrapToggle();
		        $(".apply-status").on('change', function() {
		            var url = $(this).attr('data-href');
		            var field = $(this).attr('data-field');
		            var value = $(this).is(':checked');
		            var data_post = 'field=' + field + '&value=' + value;
		            $.ajax({ url: url, type: 'POST', data: data_post })
		                .done(function(res) {
		                    if (res.error == false) {
		                        Swal.fire({ title: 'Berhasil', html: res.message, type: 'success', showConfirmButton: false, timer: 5000 });
		                    } else {
		                        Swal.fire({ title: 'Gagal', text: res.message, type: 'error', showConfirmButton: false, timer: 5000 });
		                    }
		                })
		                .fail(function(res) {
		                    Swal.fire({ title: 'Oups', text: 'Maaf, terjadi kesalahan.', type: 'error', showConfirmButton: false, timer: 5000 });
		                });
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
<?= $this->endSection('script') ?>