<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<style>
	:root {
		--brand-50: #e3f2fd;
		--brand-100: #bbdefb;
		--brand-500: #1565c0;
		--brand-600: #1565c0;
		--brand-700: #0d47a1;
	}
	.btn-brand:hover { background-color: #0d47a1 !important; }
</style>
<div class="guest-location-page">
    <div class="guest-location-shell">
        <header class="guest-location-header">
            <a class="guest-location-back" href="<?= base_url('home') ?>" aria-label="Kembali"><i data-lucide="arrow-left"></i></a>
            <span class="guest-location-heading-icon" aria-hidden="true"><i data-lucide="map-pin"></i></span>
            <div>
                <h1>Lokasi Ruang Perpustakaan</h1>
                <p>Pilih ruang layanan untuk menentukan lokasi buku tamu.</p>
            </div>
        </header>

        <section class="guest-location-card" aria-labelledby="location-form-title">
            <div class="guest-location-card-heading">
                <span aria-hidden="true"><i data-lucide="door-open"></i></span>
                <div>
                    <h2 id="location-form-title">Pilih lokasi ruang</h2>
                    <p>Daftar ruang yang tersedia di perpustakaan.</p>
                </div>
            </div>

            <form id="frm_register" method="post" action="<?= base_url('buku-tamu') ?>" novalidate>
                <?= csrf_field() ?>

                <div class="guest-location-field">
                    <label for="Location_id">Ruang perpustakaan</label>
                    <select name="Location_id" id="Location_id" class="form-control" required>
                        <option value="">-- Pilih ruang --</option>
                        <?php if (!empty($locations)): ?>
                            <?php
                            $currentLib = null;
                            foreach ($locations as $loc):
                                if ($currentLib !== ($loc->LocationLibrary_name ?? '')):
                                    if ($currentLib !== null) echo '</optgroup>';
                                    $currentLib = $loc->LocationLibrary_name ?? '';
                                    echo '<optgroup label="' . esc($currentLib) . '">';
                                endif;
                            ?>
                                <option value="<?= esc($loc->ID) ?>" data-code="<?= esc($loc->Code) ?>" data-name="<?= esc($loc->Name) ?>"><?= esc($loc->Name) ?> (<?= esc($loc->Code) ?>)</option>
                            <?php endforeach; ?>
                            <?php if ($currentLib !== null) echo '</optgroup>'; ?>
                        <?php endif; ?>
                    </select>
                    <small>Pilih ruang layanan sesuai tempat Anda berada.</small>
                </div>

                <div class="guest-location-actions">
                    <button type="reset" class="guest-location-reset"><i data-lucide="rotate-ccw"></i>Reset</button>
                    <button type="submit" class="guest-location-submit"><i data-lucide="check"></i>Simpan lokasi</button>
                </div>

                <div style="display:none"><label>Fill This Field</label><input type="text" name="honeypot" value=""/></div>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $('#frm_register').submit(function (e) {
        e.preventDefault();
        const locationId = $('#Location_id').val();
        if (!locationId) {
            Swal.fire({
                title: 'Data belum lengkap',
                text: 'Pilih ruang perpustakaan terlebih dahulu.',
                icon: 'warning',
                confirmButtonText: 'Mengerti'
            });
            return false;
        }
        document.cookie = 'Location_id=' + locationId + '; path=/; expires=' + new Date(new Date().getTime() + 7 * 24 * 60 * 60 * 1000).toUTCString();
        window.location.href = '<?= base_url('buku-tamu') ?>';
        return false;
    });
</script>
<?= $this->endSection() ?>
