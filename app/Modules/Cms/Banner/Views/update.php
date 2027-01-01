<?php
$request = service('request');
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<style>
  .preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
  .img-preview-box { position: relative; width: 100%; max-width: 400px; border: 1px solid #ddd; padding: 5px; border-radius: 5px; overflow: hidden; background: #f9f9f9; }
  .img-preview-box img { width: 100%; height: auto; object-fit: cover; }
  .current-image-box { padding: 10px; background: #f1f4f6; border: 1px dashed #ccc; border-radius: 5px; margin-bottom: 10px; }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="dash-head-icon"><i class="fas fa-images"></i></div>
    <div>
      <h1 class="h4 mb-0">Banner <?= $banner->category ?></h1>
      <p class="text-muted mb-0 small">Mohon lengkapi data pada form berikut.</p>
    </div>
  </div>

</div>

<div class="card shadow-sm">
  <div class="card-header bg-white"><i class="fas fa-edit me-1"></i> Form Ubah Banner</div>
  <div class="card-body">
    <div id="infoMessage"><?= $message ?? ''; ?></div>
    <?= get_message('message'); ?>

    <form id="frm" method="post" enctype="multipart/form-data" action="">
      <div class="row mb-3">
        <div class="col-md-12">
          <label for="title" class="form-label">Judul Banner*</label>
          <input type="text" class="form-control" id="title" name="title" placeholder="Judul Banner" value="<?= set_value('title', $banner->title); ?>" required />
          <small class="text-muted">Permalink: <a href="<?= permalink('banner/' . slugify($banner->category) . '/' . $banner->slug) ?>" target="_blank"><?= permalink('banner/' . slugify($banner->category) . '/' . $banner->slug) ?></a></small>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Kategori*</label>
          <select class="form-select" name="category" id="category">
            <?php foreach (get_ref('ref-banner', 'slug') as $row) : ?>
              <option value="<?= $row->name ?>" <?= ($row->name == $banner->category) ? 'selected' : '' ?>><?= $row->name ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="sort" class="form-label">Urutan</label>
          <input type="number" class="form-control" name="sort" id="sort" placeholder="Urutan" value="<?= set_value('sort', $banner->sort); ?>" />
        </div>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Keterangan</label>
        <textarea id="description" name="description" placeholder="Keterangan" rows="2" class="form-control autosize-input" style="min-height: 38px;"><?= set_value('description', $banner->description) ?></textarea>
      </div>

      <div class="mb-3">
        <div class="p-3 border rounded">
          <label for="file_cover" class="fw-bold mb-2">File Banner</label>
          <?php if (!empty($banner->file_cover)): ?>
            <div class="current-image-box">
              <p class="mb-1 text-muted small">Banner Saat Ini:</p>
              <img src="<?= base_url('uploads/banner/' . $banner->file_cover) ?>" style="max-width: 100%; height: auto; border-radius: 4px;" alt="Current Banner">
            </div>
          <?php endif; ?>
          <div class="mt-2">
            <small class="text-muted">Ganti Banner (Biarkan kosong jika tidak ingin mengubah):</small>
            <input type="file" class="form-control mt-1" name="file_cover" id="file_cover" accept=".jpg,.jpeg,.png" onchange="previewFile(this, 'preview_cover_container')">
            <small class="text-muted">Format (JPG|PNG). Max 2MB.</small>
          </div>
          <div id="preview_cover_container" class="preview-container"></div>
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa fa-save"></i> Simpan Perubahan</button>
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
      var html = '<div class="img-preview-box"><div class="text-center text-success mb-1" style="font-size:10px;"><b>Akan Diupload</b></div><img src="' + e.target.result + '" title="' + input.files[0].name + '"></div>';
      $(previewContainer).html(html);
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?= $this->endSection('script'); ?>
