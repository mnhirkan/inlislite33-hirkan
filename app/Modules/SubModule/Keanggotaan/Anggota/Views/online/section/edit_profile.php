<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-pencil icon-gradient bg-success"> </i>
            Edit Profil
        </div>
    </div>
    <div class="card-body">
        <form action="<?= base_url('anggota/edit_self') ?>" method="post" enctype="multipart/form-data" class="col-lg-6">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $anggota->Email ?>">
            </div>
            <div class="form-group">
                <label>No. HP / WhatsApp</label>
                <input type="text" name="phone" class="form-control" value="<?= $anggota->Phone ?>">
            </div>
            <div class="form-group">
                <label>Foto</label>
                <input type="file" name="photo" class="form-control-file" accept="image/*">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto. Maks 2MB, format: JPG/PNG.</small>
                <?php if (!empty($anggota->PhotoUrl)) : ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/anggota/' . $anggota->PhotoUrl) ?>" style="max-height:120px" class="rounded" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
                    </div>
                <?php endif; ?>
            </div>
            <hr>
            <h6><i class="fa fa-phone-alt mr-1"></i> Nomor Darurat</h6>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="NamaDarurat" class="form-control" placeholder="Nama Kontak Darurat" value="<?= $anggota->NamaDarurat ?? '' ?>">
            </div>
            <div class="form-group">
                <label>Nomor Whatsapp</label>
                <input type="text" name="TelpDarurat" class="form-control" placeholder="Nomor Whatsapp" value="<?= $anggota->TelpDarurat ?? '' ?>" maxlength="15">
            </div>
            <div class="form-group">
                <label>Hubungan</label>
                <select name="StatusHubunganDarurat" class="form-control">
                    <option value="">Pilih Hubungan</option>
                    <option value="Orang Tua" <?= ($anggota->StatusHubunganDarurat ?? '') == 'Orang Tua' ? 'selected' : '' ?>>Orang Tua</option>
                    <option value="Suami/Istri" <?= ($anggota->StatusHubunganDarurat ?? '') == 'Suami/Istri' ? 'selected' : '' ?>>Suami/Istri</option>
                    <option value="Saudara" <?= ($anggota->StatusHubunganDarurat ?? '') == 'Saudara' ? 'selected' : '' ?>>Saudara</option>
                    <option value="Teman" <?= ($anggota->StatusHubunganDarurat ?? '') == 'Teman' ? 'selected' : '' ?>>Teman</option>
                    <option value="Lainnya" <?= ($anggota->StatusHubunganDarurat ?? '') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('anggota/online?slug=profile') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>