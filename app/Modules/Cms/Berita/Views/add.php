<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style') ?>
<style>
  .tox.tox-tinymce.tox-fullscreen { z-index: 1050; top: 60px !important; left: 85px !important; width: calc(100% - 85px) !important; }
  .preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
  .img-preview-box { position: relative; width: 120px; height: 120px; border: 1px solid #ddd; padding: 5px; border-radius: 5px; overflow: hidden; background: #f9f9f9; }
  .img-preview-box img { width: 100%; height: 100%; object-fit: cover; }
</style>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="dash-head-icon"><i class="fas fa-newspaper"></i></div>
    <div>
      <h1 class="h4 mb-0">Berita <?= ucwords(unslugify($slug)) ?></h1>
      <p class="text-muted mb-0 small">Mohon lengkapi data pada form berikut.</p>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white"><i class="fas fa-plus-circle me-1"></i> Form Tambah Berita</div>
  <div class="card-body">
    <div id="infoMessage"><?= $message ?? '' ?></div>
    <?= get_message('message') ?>

    <form id="frm_create" method="post" enctype="multipart/form-data" action="<?= base_url('cms/berita/create?slug=' . $slug) ?>">
      <div class="mb-3">
        <label for="title" class="form-label">Judul Berita*</label>
        <input type="text" class="form-control" name="title" id="title" placeholder="Judul Berita" value="<?= set_value('title') ?>" required />
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Uraian</label>
        <textarea id="content" name="content" placeholder="" rows="1" class="form-control autosize-input"><?= set_value('content') ?></textarea>
      </div>

      <div class="mb-3">
        <label for="frm_create_description" class="form-label">Keterangan</label>
        <textarea id="frm_create_description" name="description" placeholder="Keterangan" rows="2" class="form-control autosize-input" style="min-height: 38px;"><?= set_value('description') ?></textarea>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <div class="p-3 border rounded">
            <label for="file_cover" class="fw-bold mb-2">Cover (Wajib)</label>
            <input type="file" class="form-control" name="file_cover" id="file_cover" accept=".jpg,.jpeg,.png" onchange="previewFile(this, 'preview_cover_container')">
            <small class="text-muted">Format: JPG, JPEG, PNG (Max 2 MB)</small>
            <div id="preview_cover_container" class="preview-container"></div>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="p-3 border rounded">
            <label for="file_image" class="fw-bold mb-2">Images Gallery (Opsional)</label>
            <input type="file" class="form-control" name="file_image[]" id="file_image" multiple accept=".jpg,.jpeg,.png" onchange="previewMultipleFiles(this, 'preview_image_container')">
            <small class="text-muted">Tahan CTRL untuk memilih banyak foto. (Max 2 MB per file)</small>
            <div id="preview_image_container" class="preview-container"></div>
          </div>
        </div>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa fa-save"></i> Simpan Berita</button>
        <a href="<?= base_url('cms/berita') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
      </div>
    </form>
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

function previewMultipleFiles(input, previewId) {
  var previewContainer = document.getElementById(previewId);
  $(previewContainer).empty();
  if (input.files) {
    for (let i = 0; i < input.files.length; i++) {
      let reader = new FileReader();
      let file = input.files[i];
      reader.onload = function(event) {
        var html = '<div class="img-preview-box"><img src="' + event.target.result + '" title="' + file.name + '"></div>';
        $(previewContainer).append(html);
      }
      reader.readAsDataURL(file);
    }
  }
}

$(document).ready(function() {
  $('#content').summernote({
    height: 430, minHeight: null, maxHeight: null, focus: true,
    toolbar: [
      ['style', ['style', 'undo', 'redo', 'codeview']],
      ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
      ['fontname', ['fontname']],
      ['fontsize', ['fontsize']],
      ['color', ['color']],
      ['para', ['ul', 'ol', 'paragraph', 'table']],
      ['insert', ['link', 'picture', 'video', 'hr']],
    ],
    fontNames: ['System Font', 'Dosis', 'Andale Mono', 'Arial', 'Arial Black', 'Book Antiqua', 'Comic Sans MS', 'Courier New', 'Georgia', 'Helvetica', 'Impact', 'Symbol', 'Tahoma', 'Times New Roman', 'Trebuchet MS', 'Verdana'],
    fontSizes: ['12','13','14','15','16','17','18','19','20','24','28','32','34','36','72'],
    styleTags: ['p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6']
  });
});
</script>
<?= $this->endSection('script') ?>
