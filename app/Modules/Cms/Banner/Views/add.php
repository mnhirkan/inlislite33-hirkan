<?php
$request = service('request');
$slug = $request->getGet('slug');
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<style>
  .preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
  .img-preview-box { position: relative; width: 100%; max-width: 300px; border: 1px solid #ddd; padding: 5px; border-radius: 5px; overflow: hidden; background: #f9f9f9; }
  .img-preview-box img { width: 100%; height: auto; object-fit: cover; }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="dash-head-icon"><i class="fas fa-images"></i></div>
    <div>
      <h1 class="h4 mb-0">Banner <?= ucwords(unslugify($slug)) ?></h1>
      <p class="text-muted mb-0 small">Mohon lengkapi data pada form berikut.</p>
    </div>
  </div>

</div>

<div class="card shadow-sm">
  <div class="card-header bg-white"><i class="fas fa-plus-circle me-1"></i> Form Tambah Banner</div>
  <div class="card-body">
    <div id="infoMessage"><?= $message ?? ''; ?></div>
    <?= get_message('message'); ?>

    <form id="frm_create" method="post" enctype="multipart/form-data" action="<?= base_url('cms/banner/create?slug=' . $slug); ?>">
      <div class="row mb-3">
        <div class="col-md-8">
          <label for="title" class="form-label">Judul Banner*</label>
          <input type="text" class="form-control" name="title" id="title" placeholder="Judul Banner" value="<?= set_value('title'); ?>" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">Kategori*</label>
          <select class="form-select" name="category" id="category">
            <?php foreach (get_ref('ref-banner', 'slug') as $row) : ?>
              <option value="<?= $row->name ?>" <?= (slugify($row->name) == $slug) ? 'selected' : '' ?>><?= $row->name ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label for="frm_create_description" class="form-label">Keterangan</label>
        <textarea id="frm_create_description" name="description" placeholder="Keterangan" rows="2" class="form-control autosize-input" style="min-height: 38px;"><?= set_value('description') ?></textarea>
      </div>

      <div class="mb-3">
        <div class="p-3 border rounded">
          <label for="file_cover" class="fw-bold mb-2">Upload Banner (Wajib)</label>
          <input type="file" class="form-control" name="file_cover" id="file_cover" accept=".jpg,.jpeg,.png" onchange="previewFile(this, 'preview_cover_container')" required>
          <small class="text-muted mt-1 d-block">Format: JPG, JPEG, PNG | Maksimal Ukuran: 2 MB</small>
          <div id="preview_cover_container" class="preview-container"></div>
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa fa-save"></i> Submit</button>
        <a href="<?= base_url('cms/banner') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
      </div>
    </form>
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
      icon:'error'
    });
  <?php endif; ?>
});

function previewFile(input, previewId) {
  var previewContainer = document.getElementById(previewId);
  previewContainer.innerHTML = '';
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var html = '<div class="img-preview-box"><img src="' + e.target.result + '" title="' + input.files[0].name + '"></div>';
      $(previewContainer).html(html);
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?= $this->endSection('script'); ?>
