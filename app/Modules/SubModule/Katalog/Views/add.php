<?php
$request = service('request');
$slug = $request->getGet('slug') ?? 'katalog_add';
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
					<i class="pe-7s-note icon-gradient bg-strong-bliss"></i>
				</div>
				<div>Tambah Katalog
					<div class="page-title-subheading">Mohon lengkapi data pada form berikut.</div>
				</div>
			</div>
			<div class="page-title-actions">
				<nav class="" aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fa fa-home"></i> Home</a></li>
						<li class="breadcrumb-item"><a href="<?= base_url('katalog') ?>">Katalog</a></li>
						<li class="active breadcrumb-item" aria-current="page">Tambah</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>

	<form id="frm_create" class="main-card mb-3 card" method="post" action="<?= base_url('katalog/create'); ?>">
		<?= $this->include("Katalog\Views\slug\\$slug"); ?>
	</form>

	<a href="<?= base_url('katalog') ?>" class="btn btn-secondary btn-lg mb-3"><i class="fa fa-list mr-2"></i> Kembali ke Daftar Katalog</a>
</div>

<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= $this->include('Katalog\Views\add_script'); ?>
<script>
    $(document).ready(function() {
        <?php if (session()->getFlashdata('swal_icon')) : ?>
            Swal.fire({
                type: '<?= session()->getFlashdata('swal_icon') ?>', // gunakan 'icon' jika SweetAlert2 versi terbaru
                title: '<?= session()->getFlashdata('swal_title') ?>',
                html: '<?= session()->getFlashdata('swal_html') ?? session()->getFlashdata('swal_text') ?>',
                showConfirmButton: false,
                timer: 3000,
				icon:'success'
            });
        <?php endif; ?>
    });
</script>
<script>
	const nomorInput = document.getElementById('nomorInput');
	const ddcInput = document.querySelector('input[name="DeweyNo"]');
	const pengarangInput = document.querySelector('input[name="judul[c]"]');
	const judulInput = document.querySelector('input[name="judul[a]"]');

	nomorInput.addEventListener('click', function() {

    const ddcValue = (ddcInput.value || '').trim();
    const pengarangValue = (pengarangInput.value || '').trim();
    const judulValue = (judulInput.value || '').trim();

    const concatenatedValue =
        ddcValue.toUpperCase() + " " +
        pengarangValue.substring(0, 3).toUpperCase() + " " +
        judulValue.substring(0, 1).toUpperCase();

    nomorInput.value = concatenatedValue;
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const judulInput = document.querySelector('input[name="judul[a]"]');
    const anakJudulInput = document.querySelector('input[name="judul[b]"]');
    const pengarangInput = document.querySelector('input[name="judul[c]"]');

    // ========== ISBN AUTO-FILL (Lokal + Google Books + OpenLibrary + Crossref) + AI DDC + KDT OCR ==========
    var isbnInput = document.querySelector('#ISBN input.form-control');
    var pengarangUtamaInput = document.getElementById('pengarangUtamaInput');
    var pubLocInput = document.querySelector('input[name="penerbit[a]"]');
    var pubInput = document.querySelector('input[name="penerbit[b]"]');
    var yearInput = document.querySelector('input[name="penerbit[c]"]');
    var pageInput = document.querySelector('input[name="PhysicalDescription[a]"]');
    var subSelect = document.querySelector('#subjectSelect-0');
    var subInput = document.querySelector('#subjectInput-0');
    var lastSubjects = [];
    var lastDescription = '';

    function applyCatalogMetadata(d) {
        if (!d) return;
        if (d.title && judulInput) judulInput.value = d.title;
        if (d.subtitle && anakJudulInput) anakJudulInput.value = d.subtitle;
        if (d.author) {
            if (pengarangInput && !pengarangInput.value.trim()) pengarangInput.value = d.author;
            if (pengarangUtamaInput) pengarangUtamaInput.value = d.author;
        }
        if (d.publish_location && pubLocInput) pubLocInput.value = d.publish_location;
        if (d.publisher && pubInput) pubInput.value = d.publisher;
        if (d.publish_year && yearInput) {
            var yr = String(d.publish_year).match(/\d{4}/);
            if (yr) yearInput.value = yr[0];
        }
        if (d.pages && pageInput) {
            var pStr = String(d.pages).replace(/[^\d]/g, '');
            if (pStr && pStr !== '0') pageInput.value = pStr + ' hlm.';
        }
        if (d.isbn && isbnInput && !isbnInput.value.trim()) {
            isbnInput.value = d.isbn;
        }
        if (Array.isArray(d.subjects) && d.subjects.length > 0) {
            lastSubjects = d.subjects.map(String);
            if (subSelect && subInput) {
                subSelect.value = '650';
                subInput.value = lastSubjects[0];
                subInput.setAttribute('name', 'subject[650-0][]');
            }
        } else if (d.subject && subSelect && subInput) {
            lastSubjects = [String(d.subject)];
            subSelect.value = '650';
            subInput.value = d.subject;
            subInput.setAttribute('name', 'subject[650-0][]');
        }
        if (d.description) lastDescription = String(d.description);
        if (d.ddc && ddcInput) ddcInput.value = d.ddc;
        if (d.call_number && nomorInput) nomorInput.value = d.call_number;
    }

    function runAiSuggest(silentSuccess) {
        const title = (judulInput ? judulInput.value : '').trim();
        const subtitle = (anakJudulInput ? anakJudulInput.value : '').trim();
        const author = ((pengarangUtamaInput ? pengarangUtamaInput.value : '') || (pengarangInput ? pengarangInput.value : '')).trim();
        if (!title) {
            if (!silentSuccess) {
                Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Isi judul utama terlebih dahulu', timer: 2000, showConfirmButton: false });
            }
            return Promise.resolve();
        }
        const saranBtnEl = document.getElementById('btn-ai-ddc-saran');
        const loadingEl = document.getElementById('ai-ddc-loading');
        if (saranBtnEl) saranBtnEl.disabled = true;
        if (loadingEl) loadingEl.style.display = 'inline-block';

        const subjPayload = lastSubjects.length > 0
            ? lastSubjects.join(', ')
            : (subInput && subInput.value.trim() ? subInput.value.trim() : '');

        return fetch('<?= base_url('api/katalog/ai-suggest') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                title: title,
                subtitle: subtitle,
                author: author,
                subjects: subjPayload,
                description: lastDescription
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(result) {
            if (result.error || !result.data) {
                if (!silentSuccess) Swal.fire({ icon: 'error', title: 'Gagal', text: result.message || 'Gagal memproses AI DDC' });
                return;
            }
            if (result.data.ddc && ddcInput) ddcInput.value = result.data.ddc;
            if (result.data.subject && subSelect && subInput) {
                subSelect.value = '650';
                subInput.value = result.data.subject;
                subInput.setAttribute('name', 'subject[650-0][]');
            }
            if (result.data.call_number && nomorInput && !nomorInput.value.trim()) {
                nomorInput.value = result.data.call_number;
            }
            if (!silentSuccess) {
                Swal.fire({ icon: 'success', title: 'AI DDC', text: 'DDC (' + (result.data.ddc || '-') + '), Subjek, & No. Panggil diisi', timer: 1600, showConfirmButton: false });
            }
        })
        .catch(function(err) {
            if (!silentSuccess) Swal.fire({ icon: 'error', title: 'Kesalahan', text: err.message || 'Terjadi kesalahan' });
        })
        .finally(function() {
            if (saranBtnEl) saranBtnEl.disabled = false;
            if (loadingEl) loadingEl.style.display = 'none';
        });
    }

    if (isbnInput) {
        var isbnCardBody = isbnInput.closest('.card-body');
        var toolbar = document.createElement('div');
        toolbar.className = 'd-flex flex-wrap align-items-center mt-2';
        toolbar.style.gap = '8px';

        var btnIsbn = document.createElement('button');
        btnIsbn.type = 'button';
        btnIsbn.id = 'btn-isbn-lookup';
        btnIsbn.className = 'btn btn-primary btn-sm';
        btnIsbn.innerHTML = '<i class="fa fa-search mr-1"></i> Tarik Data ISBN + AI DDC';

        var btnKdt = document.createElement('button');
        btnKdt.type = 'button';
        btnKdt.id = 'btn-ocr-kdt';
        btnKdt.className = 'btn btn-outline-info btn-sm';
        btnKdt.innerHTML = '<i class="fa fa-camera mr-1"></i> Scan / Foto Halaman KDT (AI)';

        var kdtFileInput = document.createElement('input');
        kdtFileInput.type = 'file';
        kdtFileInput.accept = 'image/*';
        kdtFileInput.capture = 'environment';
        kdtFileInput.style.display = 'none';

        var isbnLoading = document.createElement('i');
        isbnLoading.className = 'fa fa-spinner fa-spin ml-2';
        isbnLoading.style.display = 'none';

        toolbar.appendChild(btnIsbn);
        toolbar.appendChild(btnKdt);
        toolbar.appendChild(kdtFileInput);
        toolbar.appendChild(isbnLoading);
        if (isbnCardBody) isbnCardBody.appendChild(toolbar);

        var lastLookupIsbn = '';
        function lookupIsbn(force) {
            var raw = isbnInput.value.replace(/[^0-9X]/gi, '').trim().toUpperCase();
            if (raw.length < 10) {
                if (force) Swal.fire({ icon: 'warning', title: 'ISBN belum lengkap', text: 'Masukkan minimal 10 digit ISBN.', timer: 1800, showConfirmButton: false });
                return;
            }
            if (!force && raw === lastLookupIsbn) return;
            lastLookupIsbn = raw;

            btnIsbn.disabled = true;
            isbnLoading.style.display = 'inline-block';

            fetch('<?= base_url('api/katalog/isbn-lookup') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ isbn: raw })
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.error || !res.data) {
                    Swal.fire({ icon: 'warning', title: 'ISBN tidak ditemukan', text: res.message || 'Coba gunakan Scan Halaman KDT (AI).', timer: 2600, showConfirmButton: false });
                    return;
                }
                applyCatalogMetadata(res.data);
                var srcText = res.data.source ? (' (' + res.data.source.replace('_', ' ') + ')') : '';
                if (judulInput && judulInput.value.trim() && (!ddcInput || !ddcInput.value.trim())) {
                    return runAiSuggest(true).then(function() {
                        Swal.fire({ icon: 'success', title: 'Berhasil' + srcText, text: 'Data ISBN + AI DDC & No. Panggil diisi otomatis!', timer: 1800, showConfirmButton: false });
                    });
                }
                Swal.fire({ icon: 'success', title: 'ISBN ditemukan' + srcText, text: 'Data buku berhasil diisi otomatis.', timer: 1600, showConfirmButton: false });
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghubungi layanan tarik data ISBN.', timer: 2000, showConfirmButton: false });
            })
            .finally(function() {
                btnIsbn.disabled = false;
                isbnLoading.style.display = 'none';
            });
        }

        isbnInput.addEventListener('blur', function() { lookupIsbn(false); });
        btnIsbn.addEventListener('click', function() { lookupIsbn(true); });

        btnKdt.addEventListener('click', function() { kdtFileInput.click(); });
        kdtFileInput.addEventListener('change', function() {
            if (!this.files || !this.files[0]) return;
            var fd = new FormData();
            fd.append('image', this.files[0]);
            btnKdt.disabled = true;
            isbnLoading.style.display = 'inline-block';

            fetch('<?= base_url('api/katalog/ocr-kdt') ?>', {
                method: 'POST',
                body: fd
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.error || !res.data) {
                    Swal.fire({ icon: 'error', title: 'Gagal Membaca KDT', text: res.message || 'Pastikan foto halaman KDT jelas dan tajam.' });
                    return;
                }
                applyCatalogMetadata(res.data);
                if (judulInput && judulInput.value.trim() && (!ddcInput || !ddcInput.value.trim())) {
                    return runAiSuggest(true).then(function() {
                        Swal.fire({ icon: 'success', title: 'KDT Terbaca AI', text: 'Data bibliografi & DDC berhasil diisi otomatis!', timer: 1800, showConfirmButton: false });
                    });
                }
                Swal.fire({ icon: 'success', title: 'KDT Terbaca AI', text: 'Data bibliografi berhasil diisi otomatis.', timer: 1600, showConfirmButton: false });
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memproses foto halaman KDT.' });
            })
            .finally(function() {
                btnKdt.disabled = false;
                isbnLoading.style.display = 'none';
                kdtFileInput.value = '';
            });
        });
    }

    const deweyContainer = document.getElementById('DeweyNo');
    if (!deweyContainer) return;

    const saranBtn = document.createElement('button');
    saranBtn.type = 'button';
    saranBtn.id = 'btn-ai-ddc-saran';
    saranBtn.className = 'btn btn-info btn-sm ml-2';
    saranBtn.innerHTML = '<i class="fa fa-magic mr-1"></i>AI Saran';
    saranBtn.style.marginTop = '5px';

    const wrapper = document.createElement('div');
    wrapper.className = 'd-flex align-items-center flex-wrap';

    deweyContainer.parentNode.insertBefore(wrapper, deweyContainer);
    wrapper.appendChild(deweyContainer);
    wrapper.appendChild(saranBtn);

    const loadingIcon = document.createElement('i');
    loadingIcon.id = 'ai-ddc-loading';
    loadingIcon.className = 'fa fa-spinner fa-spin ml-2';
    loadingIcon.style.display = 'none';
    wrapper.appendChild(loadingIcon);

    saranBtn.addEventListener('click', function() {
        runAiSuggest(false);
    });
});
</script>
<?= $this->endSection('script'); ?>