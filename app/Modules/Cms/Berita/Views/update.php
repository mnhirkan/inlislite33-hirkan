<?php
$request = service('request');
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style') ?>
<style>
  .preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
  .img-preview-box { position: relative; width: 120px; height: 120px; border: 1px solid #ddd; padding: 5px; border-radius: 5px; overflow: hidden; background: #f9f9f9; }
  .img-preview-box img { width: 100%; height: 100%; object-fit: cover; }
  .existing-file-container { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; padding: 10px; background: #f1f4f6; border-radius: 5px; border: 1px dashed #ccc; }
  .existing-item { position: relative; width: 130px; text-align: center; }
  .existing-item img { width: 100%; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
  .remove-checkbox { margin-top: 5px; font-size: 12px; color: #d92550; font-weight: bold; display: block; }
</style>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="dash-head-icon"><i class="fas fa-newspaper"></i></div>
    <div>
      <h1 class="h4 mb-0">Berita <?= $berita->category ?></h1>
      <p class="text-muted mb-0 small">Mohon lengkapi data pada form berikut.</p>
    </div>
  </div>

</div>

<div class="card shadow-sm">
  <div class="card-header bg-white"><i class="fas fa-edit me-1"></i> Form Ubah Berita</div>
  <div class="card-body">
    <div id="infoMessage"><?= $message ?? '' ?></div>
    <?= get_message('message') ?>

    <form id="frm" method="post" enctype="multipart/form-data" action="">
      <div class="row mb-3">
        <div class="col-md-8">
          <label for="title" class="form-label">Judul Berita*</label>
          <input type="text" class="form-control" id="title" name="title" placeholder="Judul Berita" value="<?= set_value('title', $berita->title) ?>" />
          <small class="text-muted">Permalink: <a href="<?= permalink('berita/' . $berita->slug) ?>" target="_blank"><?= permalink('berita/' . $berita->slug) ?></a></small>
        </div>
        <div class="col-md-4">
          <label for="sort" class="form-label">Urutan</label>
          <input type="number" min="1" step="1" class="form-control" name="sort" id="sort" placeholder="Urutan" oninput="this.value = this.value.replace(/[^0-9]/g, '');" value="<?= set_value('sort', $berita->sort) ?>" />
        </div>
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Uraian</label>
        <textarea id="content" name="content" placeholder="" rows="1" class="form-control autosize-input"><?= set_value('content', $berita->content) ?></textarea>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Keterangan</label>
        <textarea id="description" name="description" placeholder="Keterangan" rows="2" class="form-control autosize-input" style="min-height: 38px;"><?= set_value('description', $berita->description) ?></textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <div class="p-3 border rounded">
            <label for="file_cover" class="fw-bold mb-2">Cover (Single)</label>
            <?php if (!empty($berita->file_cover)): ?>
              <div class="existing-file-container">
                <div class="existing-item">
                  <p class="mb-1 text-muted small">Cover Saat Ini:</p>
                  <img src="<?= base_url('uploads/berita/' . $berita->file_cover) ?>" alt="Current Cover">
                  <small class="text-muted d-block text-truncate"><?= $berita->file_cover ?></small>
                </div>
              </div>
            <?php endif; ?>
            <div class="mt-2">
              <small class="text-muted">Ganti Cover (Biarkan kosong jika tidak ingin mengubah):</small>
              <input type="file" class="form-control mt-1" name="file_cover" id="file_cover" accept=".jpg,.jpeg,.png" onchange="previewFile(this, 'preview_cover_container')">
            </div>
            <div id="preview_cover_container" class="preview-container"></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 border rounded">
            <label class="fw-bold mb-2">Images Gallery (Multiple)</label>
            <?php if (!empty($old_file_image_data)): ?>
              <p class="mb-1 text-muted small">Gallery Saat Ini (Centang "Hapus" untuk membuang gambar):</p>
              <div class="existing-file-container">
                <?php foreach ($old_file_image_data as $img): ?>
                  <div class="existing-item">
                    <img src="<?= base_url('uploads/berita/' . $img['name']) ?>" alt="Gallery">
                    <label class="remove-checkbox"><input type="checkbox" name="remove_gallery[]" value="<?= $img['name'] ?>"> Hapus</label>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <div class="mt-2">
              <small class="text-muted">Tambah Foto Baru:</small>
              <input type="file" class="form-control mt-1" name="file_image[]" id="file_image" multiple accept=".jpg,.jpeg,.png" onchange="previewMultipleFiles(this, 'preview_image_container')">
              <small class="text-muted">Tahan CTRL untuk memilih banyak foto.</small>
            </div>
            <div id="preview_image_container" class="preview-container"></div>
          </div>
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa fa-save"></i> Simpan Perubahan</button>
        <a href="<?= base_url('cms/berita') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
<script>
function previewFile(input, previewId) {
  var previewContainer = document.getElementById(previewId);
  $(previewContainer).empty();
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var html = '<div class="img-preview-box"><div class="text-center text-success mb-1" style="font-size:10px;"><b>Akan Diupload</b></div><img src="' + e.target.result + '" title="' + input.files[0].name + '"></div>';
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
        var html = '<div class="img-preview-box"><div class="text-center text-success mb-1" style="font-size:10px;"><b>Akan Diupload</b></div><img src="' + event.target.result + '" title="' + file.name + '"></div>';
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
