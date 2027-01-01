<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('style') ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .photo-field { display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap; }
    .photo-preview {
        width: 120px; height: 120px; flex: 0 0 auto;
        border-radius: 16px; border: 2px dashed #d7dbe0; background: #f8fafc;
        display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    .photo-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .photo-preview .photo-placeholder { width: 44px; height: 44px; color: #cbd5e1; }
    .photo-meta { flex: 1 1 220px; min-width: 200px; }
    .photo-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
    .photo-actions .btn { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; }
    .photo-actions .btn svg { width: 16px; height: 16px; }
    .photo-hint { font-size: 12.5px; line-height: 1.5; color: #6b7280; margin: 0; }

    .photo-modal { position: fixed; inset: 0; z-index: 1080; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, .66); }
    .photo-modal.is-open { display: flex; }
    .photo-modal__dialog { width: 100%; max-width: 420px; background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, .35); }
    .photo-modal__head { display: flex; align-items: center; justify-content: space-between; padding: 16px 18px; border-bottom: 1px solid #eef1f4; }
    .photo-modal__head h3 { margin: 0; font-size: 16px; font-weight: 700; color: #1f2937; }
    .photo-modal__close { border: 0; background: transparent; font-size: 22px; line-height: 1; color: #64748b; cursor: pointer; padding: 0 4px; }
    .photo-modal__body { padding: 18px; }
    .photo-modal__foot { display: flex; gap: 10px; padding: 16px 18px; border-top: 1px solid #eef1f4; }
    .photo-modal__foot .btn { flex: 1; justify-content: center; }
    .camera-stage, .crop-wrap { width: 100%; max-width: 300px; margin: 0 auto; }
    .camera-stage video { width: 100%; border-radius: 14px; background: #0f172a; display: block; }
    .crop-stage { position: relative; width: 100%; aspect-ratio: 1 / 1; border-radius: 14px; overflow: hidden; background: #0f172a; touch-action: none; cursor: grab; }
    .crop-stage:active { cursor: grabbing; }
    .crop-stage canvas { width: 100%; height: 100%; display: block; }
    .zoom-row { display: flex; align-items: center; gap: 12px; margin-top: 14px; }
    .zoom-row input[type=range] { flex: 1; }
    .photo-modal .btn-ghost { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="member-registration-page">
    <div class="registration-shell">
        <header class="registration-page-header">
            <a href="<?= base_url('home') ?>" class="registration-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <div class="registration-heading">
                <h1>Pendaftaran Anggota</h1>
                <p>Lengkapi data untuk Perpustakaan Umum.</p>
            </div>
            <div class="registration-heading-icon" aria-hidden="true"><i data-lucide="user-plus"></i></div>
        </header>

        <section class="registration-progress" aria-label="Progres pendaftaran">
            <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div></div>
            <div class="step-indicator">
                <div class="step active"><span class="step-icon"><i data-lucide="badge-check"></i></span><span>Identitas</span></div>
                <div class="step"><span class="step-icon"><i data-lucide="contact"></i></span><span>Data diri</span></div>
                <div class="step"><span class="step-icon"><i data-lucide="circle-check"></i></span><span>Selesai</span></div>
            </div>
        </section>

        <div class="registration-container">
            <form id="frm_register" class="registration-form" action="" method="post">
                <section class="registration-card" aria-labelledby="registration-identity-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="shield-check"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 1</span>
                            <h2 id="registration-identity-title">Verifikasi identitas</h2>
                            <p>Gunakan identitas dan email yang masih aktif.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required" for="IdentityNo">No. Identitas</label>
                                <div class="input-group-icon"><i data-lucide="id-card" class="icon"></i>
                                    <input type="text" name="IdentityNo" id="IdentityNo" class="form-control" required autocomplete="off" placeholder="Masukkan nomor identitas">
                                </div>
                                <div class="help-text">Nomor ini akan digunakan sebagai nomor anggota.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="IdentityType_id">Jenis Identitas</label>
                                <select class="form-select" name="IdentityType_id" id="IdentityType_id">
                                    <option value="" disabled selected>Pilih jenis identitas</option>
                                    <?php foreach (get_table('master_jenis_identitas', 'id, Nama', null, 'data') as $row) : ?>
                                        <option value="<?= $row->id ?>" <?= $row->id == 1 ? 'selected' : '' ?> <?= set_select('IdentityType_id', $row->id) ?>><?= $row->Nama ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label required" for="Email">Email</label>
                                <div class="input-group-icon"><i data-lucide="mail" class="icon"></i>
                                    <input type="email" name="Email" id="Email" class="form-control" required autocomplete="email" placeholder="nama@email.com">
                                </div>
                                <div class="help-text">Tautan verifikasi akan dikirim ke alamat email ini.</div>
                            </div>
                        </div>
                        <div class="col-md-4 registration-check-column">
                            <div class="form-group">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn registration-check-button" id="btnCheck">
                                    <i data-lucide="search-check"></i><span>Periksa format</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card" aria-labelledby="registration-personal-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="user-round"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 2</span>
                            <h2 id="registration-personal-title">Data diri</h2>
                            <p>Isi sesuai dengan dokumen identitas.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required" for="Fullname">Nama Lengkap</label>
                                <div class="input-group-icon"><i data-lucide="user" class="icon"></i>
                                    <input type="text" name="Fullname" id="Fullname" class="form-control" required autocomplete="name" placeholder="Nama lengkap">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="Phone">No. HP (WhatsApp)</label>
                                <div class="input-group-icon"><i data-lucide="phone" class="icon"></i>
                                    <input type="tel" name="Phone" id="Phone" class="form-control" pattern="^(08|628)\d{8,13}$" title="Nomor WhatsApp harus diawali 08 atau 628 dan berisi 10-15 angka" autocomplete="tel" inputmode="numeric" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label required" for="PlaceOfBirth">Tempat Lahir</label>
                                <input type="text" name="PlaceOfBirth" id="PlaceOfBirth" class="form-control" required placeholder="Tempat lahir">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label required" for="DateOfBirth">Tanggal Lahir</label>
                                <input type="date" name="DateOfBirth" id="DateOfBirth" class="form-control" required autocomplete="bday">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="Sex_id">Jenis Kelamin</label>
                                <select class="form-select" name="Sex_id" id="Sex_id">
                                    <option value="" selected>Pilih jenis kelamin</option>
                                    <?php foreach (get_table('jenis_kelamin', 'ID, Name', null, 'data') as $row): ?>
                                        <option value="<?= $row->ID ?>"><?= $row->Name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="Agama_id">Agama</label>
                                <select class="form-select" name="Agama_id" id="Agama_id">
                                    <option value="" selected>Pilih agama</option>
                                    <?php foreach (get_table('agama', 'ID, Name', null, 'data') as $row): ?>
                                        <option value="<?= $row->ID ?>"><?= $row->Name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="JenisAnggota_id">Jenis Anggota</label>
                                <select class="form-select" name="JenisAnggota_id" id="JenisAnggota_id">
                                    <option value="" selected>Pilih jenis anggota</option>
                                    <?php foreach (get_table('jenis_anggota', 'id, jenisanggota', 'active = 1', 'data') as $row): ?>
                                        <option value="<?= $row->id ?>"><?= $row->jenisanggota ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card" aria-labelledby="registration-photo-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="camera"></i></span>
                        <div>
                            <span class="registration-section-number">Foto</span>
                            <h2 id="registration-photo-title">Foto Anggota</h2>
                            <p>Ambil selfie lewat kamera atau unggah foto. Foto ini menjadi foto profil keanggotaan Anda.</p>
                        </div>
                    </header>
                    <div class="photo-field">
                        <div class="photo-preview" id="photoPreview">
                            <i data-lucide="user-round" class="photo-placeholder"></i>
                        </div>
                        <div class="photo-meta">
                            <div class="photo-actions">
                                <button type="button" class="btn registration-check-button" id="btnTakePhoto"><i data-lucide="camera"></i><span>Ambil Foto</span></button>
                                <button type="button" class="btn registration-check-button" id="btnPickPhoto"><i data-lucide="image-plus"></i><span>Pilih File</span></button>
                            </div>
                            <p class="photo-hint">Format JPG/PNG, maksimal 8MB. Foto dipotong otomatis menjadi persegi. Wajib diisi saat mendaftar dari ponsel.</p>
                            <input type="file" id="photoInput" accept="image/*" style="display:none;">
                        </div>
                    </div>
                    <input type="hidden" name="PhotoBase64" id="PhotoBase64" value="">
                    <input type="hidden" name="photo_device" id="photo_device" value="">
                </section>

                <section class="registration-card" aria-labelledby="registration-education-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="graduation-cap"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 3</span>
                            <h2 id="registration-education-title">Pendidikan dan pekerjaan</h2>
                            <p>Lengkapi informasi yang sesuai dengan kegiatan Anda saat ini.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <div class="form-group">
                                <label class="form-label" for="Job_id">Pekerjaan</label>
                                <select class="form-select" name="Job_id" id="Job_id">
                                    <option value="" selected>Pilih pekerjaan</option>
                                    <?php foreach (get_table('master_pekerjaan', 'id,Pekerjaan', null, 'data') as $row): ?>
                                        <option value="<?= $row->id ?>"><?= $row->Pekerjaan ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="form-group">
                                <label class="form-label" for="JenjangPendidikan_id">Pendidikan</label>
                                <select class="form-select" name="JenjangPendidikan_id" id="JenjangPendidikan_id">
                                    <option value="" selected>Pilih pendidikan</option>
                                    <?php foreach (get_table('master_pendidikan', 'id, Nama', null, 'data') as $row): ?>
                                        <option value="<?= $row->id ?>"><?= $row->Nama ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="InstitutionName">Nama Instansi</label>
                                <input type="text" name="InstitutionName" id="InstitutionName" class="form-control" maxlength="255" placeholder="Sekolah, kampus, atau tempat kerja">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="InstitutionPhone">Telepon Instansi</label>
                                <input type="tel" name="InstitutionPhone" id="InstitutionPhone" class="form-control" maxlength="50" placeholder="Nomor telepon instansi">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label" for="InstitutionAddress">Alamat Instansi</label>
                                <textarea name="InstitutionAddress" id="InstitutionAddress" class="form-control" rows="2" maxlength="255" placeholder="Alamat sekolah, kampus, atau tempat kerja"></textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card" aria-labelledby="registration-emergency-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="shield-plus"></i></span>
                        <div>
                            <span class="registration-section-number">Kontak</span>
                            <h2 id="registration-emergency-title">Kontak darurat</h2>
                            <p>Kontak yang dapat dihubungi ketika diperlukan.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="NamaDarurat">Nama Kontak</label>
                                <input type="text" name="NamaDarurat" id="NamaDarurat" class="form-control" maxlength="100" placeholder="Nama kontak darurat">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="TelpDarurat">Nomor Telepon</label>
                                <input type="tel" name="TelpDarurat" id="TelpDarurat" class="form-control" maxlength="100" placeholder="Nomor telepon kontak darurat">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="StatusHubunganDarurat">Hubungan</label>
                                <select class="form-select" name="StatusHubunganDarurat" id="StatusHubunganDarurat">
                                    <option value="" selected>Pilih hubungan</option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Suami/Istri">Suami/Istri</option>
                                    <option value="Saudara">Saudara</option>
                                    <option value="Teman">Teman</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card" aria-labelledby="registration-address-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="map-pin"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 4</span>
                            <h2 id="registration-address-title">Alamat identitas</h2>
                            <p>Masukkan alamat yang tercantum pada identitas.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label required" for="Address">Alamat Lengkap</label>
                                <textarea name="Address" id="Address" class="form-control" rows="3" required autocomplete="street-address" placeholder="Nama jalan, nomor rumah, RT/RW"></textarea>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="RT">RT</label>
                                <input type="text" name="RT" id="RT" class="form-control" maxlength="10" inputmode="numeric" placeholder="001">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="RW">RW</label>
                                <input type="text" name="RW" id="RW" class="form-control" maxlength="10" inputmode="numeric" placeholder="001">
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="Province">Provinsi</label>
                                <select class="form-select" id="Province" name="Province"><option value="" selected>Pilih provinsi</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="City">Kota/Kabupaten</label>
                                <select class="form-select" id="City" name="City"><option value="" selected>Pilih kota/kabupaten</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="District">Kecamatan</label>
                                <select class="form-select" id="District" name="Kecamatan"><option value="" selected>Pilih kecamatan</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="SubDistrict">Kelurahan</label>
                                <select class="form-select" id="SubDistrict" name="Kelurahan"><option value="" selected>Pilih kelurahan</option></select>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card" aria-labelledby="registration-current-address-title">
                    <header class="registration-section-header registration-section-header-with-action">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="house"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 5</span>
                            <h2 id="registration-current-address-title">Alamat saat ini</h2>
                            <p>Isi alamat tempat tinggal Anda sekarang.</p>
                        </div>
                    </header>
                    <label class="copy-address-control" for="check_copy">
                        <input class="form-check-input" type="checkbox" id="check_copy">
                        <span><strong>Sama dengan alamat identitas</strong><small>Salin alamat dan wilayah dari bagian sebelumnya.</small></span>
                    </label>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label" for="AddressNow">Alamat Lengkap</label>
                                <textarea name="AddressNow" id="AddressNow" class="form-control" rows="3" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, RT/RW"></textarea>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="RTNow">RT</label>
                                <input type="text" name="RTNow" id="RTNow" class="form-control" maxlength="10" inputmode="numeric" placeholder="001">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="RWNow">RW</label>
                                <input type="text" name="RWNow" id="RWNow" class="form-control" maxlength="10" inputmode="numeric" placeholder="001">
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="ProvinceNow">Provinsi</label>
                                <select class="form-select" id="ProvinceNow" name="ProvinceNow"><option value="" selected>Pilih provinsi</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="CityNow">Kota/Kabupaten</label>
                                <select class="form-select" id="CityNow" name="CityNow"><option value="" selected>Pilih kota/kabupaten</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="DistrictNow">Kecamatan</label>
                                <select class="form-select" id="DistrictNow" name="KecamatanNow"><option value="" selected>Pilih kecamatan</option></select>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="form-group">
                                <label class="form-label" for="SubDistrictNow">Kelurahan</label>
                                <select class="form-select" id="SubDistrictNow" name="KelurahanNow"><option value="" selected>Pilih kelurahan</option></select>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="registration-card registration-consent" aria-labelledby="registration-consent-title">
                    <header class="registration-section-header">
                        <span class="registration-section-icon" aria-hidden="true"><i data-lucide="file-check-2"></i></span>
                        <div>
                            <span class="registration-section-number">Bagian 6</span>
                            <h2 id="registration-consent-title">Pernyataan</h2>
                        </div>
                    </header>
                    <label class="agreement-control" for="check_agree">
                        <input class="form-check-input" type="checkbox" id="check_agree" required>
                        <span>Saya menyatakan data yang diisi benar dan dapat dipertanggungjawabkan.</span>
                    </label>
                </section>

                <div class="registration-actions">
                    <button type="submit" class="btn registration-submit" id="btnSubmit"><i data-lucide="user-plus"></i><span>Daftar sebagai anggota</span></button>
                    <div id="msgSubmit" class="registration-message d-none" role="status"></div>
                </div>

                <input type="hidden" value="0" name="IsKeranjang" id="IsKeranjang">
                <div style="display:none"><label>Fill This Field</label><input type="text" name="honeypot" value=""/></div>
            </form>
        </div>

        <aside class="registration-login">
            <span>Sudah memiliki nomor anggota?</span>
            <a href="<?= base_url('login') ?>">Login anggota <i data-lucide="arrow-right"></i></a>
        </aside>
    </div>
</div>

<div class="photo-modal" id="photoModal" aria-hidden="true">
    <div class="photo-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle">
        <div class="photo-modal__head">
            <h3 id="photoModalTitle">Ambil Foto</h3>
            <button type="button" class="photo-modal__close" id="photoClose" aria-label="Tutup">&times;</button>
        </div>
        <div class="photo-modal__body">
            <div class="camera-stage" id="cameraView">
                <video id="cameraVideo" playsinline autoplay muted></video>
                <p class="photo-hint" style="text-align:center;margin-top:10px;">Posisikan wajah di tengah bingkai lalu tekan tombol jepret.</p>
            </div>
            <div id="cropView" style="display:none;">
                <div class="crop-wrap">
                    <div class="crop-stage" id="cropStage">
                        <canvas id="cropCanvas" width="300" height="300"></canvas>
                    </div>
                </div>
                <div class="zoom-row">
                    <i data-lucide="zoom-out" style="color:#94a3b8;width:18px;height:18px;"></i>
                    <input type="range" id="zoomRange" min="1" max="3" step="0.01" value="1">
                    <i data-lucide="zoom-in" style="color:#94a3b8;width:18px;height:18px;"></i>
                </div>
                <p class="photo-hint" style="text-align:center;margin-top:10px;">Geser untuk mengatur posisi, gunakan slider untuk zoom.</p>
            </div>
        </div>
        <div class="photo-modal__foot">
            <button type="button" class="btn btn-ghost" id="photoRetake" style="display:none;">Ambil Ulang</button>
            <button type="button" class="btn btn-ghost" id="photoCancel">Batal</button>
            <button type="button" class="btn registration-check-button" id="photoCapture">Jepret</button>
            <button type="button" class="btn registration-check-button" id="photoUse" style="display:none;">Gunakan Foto</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.4.0/axios.min.js"></script>

<script>
    function refreshRegistrationIcons() {
        if (window.renderLucideIcons) window.renderLucideIcons();
    }

    // Fix select2 jQuery 4 incompatibility
    if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.select2 && typeof jQuery.isArray === 'undefined') {
        jQuery.isArray = Array.isArray;
    }

    // Initialize form
    $(document).ready(function() {
        // Initialize Select2
        $('.form-select').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        // Progress tracking
        updateProgress();
    });

    /* Axios - API calls */
    const regionRequestSeq = {};
    let copyingAddress = false;
    const getData = async (url, dom, selected = false) => {
        const seq = regionRequestSeq[dom] = (regionRequestSeq[dom] || 0) + 1;
        try {
            const res = await axios.get(url);
            if (seq !== regionRequestSeq[dom]) return;
            $(dom).empty();
            var output = '<option value="">-Select-</option>';
            $.each(res.data, function(key, val) {
                output += '<option value="' + val.code + '" data-text="' + val.name + '">' + val.name + '</option>';
            });
            $(dom).html(output);
            $(dom).val(selected || '').trigger('change');
        } catch (err) {
            console.error(err);
        }
    };

    const baseUrl = '<?= base_url() ?>';
    getData(baseUrl + '/api/region/province', '#Province');

    $('#Province').change(function() {
        var code = $(this).val();
        $('#City').html('<option value="">Pilih kota/kabupaten</option>');
        $('#District').html('<option value="">Pilih kecamatan</option>');
        $('#SubDistrict').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/city/' + code, '#City');
    });

    $('#City').change(function() {
        var code = $(this).val();
        $('#District').html('<option value="">Pilih kecamatan</option>');
        $('#SubDistrict').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/district/' + code, '#District');
    });

    $('#District').change(function() {
        var code = $(this).val();
        $('#SubDistrict').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/sub_district/' + code, '#SubDistrict');
    });

    getData(baseUrl + '/api/region/province', '#ProvinceNow');

    $('#ProvinceNow').change(function() {
        if (copyingAddress) return;
        var code = $(this).val();
        $('#CityNow').html('<option value="">Pilih kota/kabupaten</option>');
        $('#DistrictNow').html('<option value="">Pilih kecamatan</option>');
        $('#SubDistrictNow').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/city/' + code, '#CityNow');
    });

    $('#CityNow').change(function() {
        if (copyingAddress) return;
        var code = $(this).val();
        $('#DistrictNow').html('<option value="">Pilih kecamatan</option>');
        $('#SubDistrictNow').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/district/' + code, '#DistrictNow');
    });

    $('#DistrictNow').change(function() {
        if (copyingAddress) return;
        var code = $(this).val();
        $('#SubDistrictNow').html('<option value="">Pilih kelurahan</option>');
        if (!code) return;
        getData(baseUrl + '/api/region/sub_district/' + code, '#SubDistrictNow');
    });

    // Copy address functionality
    let copySession = 0;
    $('#check_copy').change(async function() {
        const session = ++copySession;
        if (this.checked) {
            copyingAddress = true;
            try {
                const province = $('#Province').val() || '';
                const city = $('#City').val() || '';
                const district = $('#District').val() || '';
                const subDistrict = $('#SubDistrict').val() || '';
                $('#AddressNow').val($('#Address').val());
                $('#RTNow').val($('#RT').val());
                $('#RWNow').val($('#RW').val());
                await getData(baseUrl + '/api/region/province', '#ProvinceNow', province);
                if (session !== copySession) return;
                if (province) await getData(baseUrl + '/api/region/city/' + province, '#CityNow', city);
                if (session !== copySession) return;
                if (city) await getData(baseUrl + '/api/region/district/' + city, '#DistrictNow', district);
                if (session !== copySession) return;
                if (district) await getData(baseUrl + '/api/region/sub_district/' + district, '#SubDistrictNow', subDistrict);
            } finally {
                if (session === copySession) copyingAddress = false;
            }
        } else {
            copyingAddress = false;
            $('#AddressNow').val('');
            $('#RTNow').val('');
            $('#RWNow').val('');
            ['#ProvinceNow', '#CityNow', '#DistrictNow', '#SubDistrictNow'].forEach(function(dom) {
                regionRequestSeq[dom] = (regionRequestSeq[dom] || 0) + 1;
                $(dom).empty().trigger('change.select2');
            });
        }
    });

    // Check button
    $('#btnCheck').click(function() {
        if (!$('#IdentityNo').val() || !$('#Email').val()) {
            Swal.fire({
                title: 'Data belum lengkap',
                text: 'Isi No. Identitas dan Email terlebih dahulu.',
                icon: 'warning',
                confirmButtonText: 'Mengerti'
            });
            return false;
        }

        var url = baseUrl + '/api/member/check';
        var data_post = 'email=' + $('#Email').val() + '&username=' + $('#IdentityNo').val();

        var $btn = $(this);
        $btn.prop('disabled', true);
        $btn.html('<i data-lucide="loader-circle" class="lucide-spin"></i><span>Memeriksa...</span>');
        refreshRegistrationIcons();

        $.ajax({ url: url, type: 'POST', data: data_post })
            .done(function(res) {
                if (res.error == false) {
                    Swal.fire({
                        title: 'Verifikasi Berhasil',
                        html: '<div style="margin:0.5rem 0">' +
                            '<b>No. Identitas:</b> ' + $('#IdentityNo').val() + '<br>' +
                            '<b>Email:</b> ' + $('#Email').val() + '<br><br>' + res.message + '</div>',
                        showConfirmButton: true,
                        confirmButtonText: 'Lanjutkan',
                    }).then(() => {
                        $btn.prop('disabled', false);
                        $btn.html('<i data-lucide="check"></i><span>Format valid</span>');
                        refreshRegistrationIcons();
                        updateProgress(66);
                    });
                } else {
                    formError();
                    Swal.fire({
                        title: 'Verifikasi Gagal',
                        text: res.message,
                        showConfirmButton: true,
                        confirmButtonText: 'Coba Lagi',
                    }).then(() => {
                        $btn.prop('disabled', false);
                        $btn.html('<i data-lucide="search-check"></i><span>Periksa format</span>');
                        refreshRegistrationIcons();
                    });
                }
            })
            .fail(function() {
                Swal.fire({
                    title: 'Kesalahan',
                    text: 'Maaf, terjadi kesalahan. Coba beberapa saat lagi atau hubungi Admin',
                    showConfirmButton: true,
                    confirmButtonText: 'Coba Lagi',
                }).then(() => {
                    $btn.prop('disabled', false);
                    $btn.html('<i data-lucide="search-check"></i><span>Periksa format</span>');
                    refreshRegistrationIcons();
                });
            });

        return false;
    });

    $('#frm_register').on('submit', function(event) {
        event.preventDefault();

        var isMobile = window.innerWidth < 768;
        $('#photo_device').val(isMobile ? 'mobile' : 'desktop');

        if (!$('#check_agree').is(':checked')) {
            formError();
            Swal.fire({
                title: 'Peringatan',
                text: 'Anda harus menyetujui pernyataan terlebih dahulu',
                showConfirmButton: true,
                confirmButtonText: 'OK',
            });
            return false;
        }

        if (isMobile && !$('#PhotoBase64').val()) {
            Swal.fire({
                title: 'Foto Diperlukan',
                text: 'Silakan ambil foto selfie atau unggah foto terlebih dahulu.',
                icon: 'warning',
                confirmButtonText: 'Mengerti',
            });
            return false;
        }

        submitForm();
    });

    function submitForm() {
        var form = $('#frm_register');
        var url = baseUrl + '/api/member/register';
        var data_post = form.serialize();

        $('#btnSubmit').attr('disabled', true);
        $('#btnSubmit').html('<i data-lucide="loader-circle" class="lucide-spin"></i><span>Mohon menunggu...</span>');
        refreshRegistrationIcons();

        $.ajax({ url: url, type: 'POST', data: data_post })
            .done(function(res) {
                if (res.error == false) {
                    updateProgress(100);
                    Swal.fire({
                        title: 'Pendaftaran Berhasil',
                        html: '<div style="margin:0.5rem 0">' +
                            '<b>No. Identitas:</b> ' + $('#IdentityNo').val() + '<br>' +
                            '<b>Email:</b> ' + $('#Email').val() + '<br><br>' +
                            'Silakan cek email Anda untuk verifikasi akun!</div>',
                        showConfirmButton: true,
                        confirmButtonText: 'Selesai',
                    }).then(() => {
                        $('#frm_register')[0].reset();
                        $('#frm_register').find('.form-select').val('').trigger('change');
                        updateProgress(33);
                        $('#btnSubmit').attr('disabled', false);
                        $('#btnSubmit').html('<i data-lucide="user-plus"></i><span>Daftar sebagai anggota</span>');
                        refreshRegistrationIcons();
                    });
                } else {
                    formError();
                    Swal.fire({
                        title: 'Pendaftaran Gagal',
                        text: res.message,
                        showConfirmButton: true,
                        confirmButtonText: 'Coba Lagi',
                    }).then(() => {
                        $('#btnSubmit').attr('disabled', false);
                        $('#btnSubmit').html('<i data-lucide="user-plus"></i><span>Daftar sebagai anggota</span>');
                        refreshRegistrationIcons();
                    });
                }
            })
            .fail(function() {
                Swal.fire({
                    title: 'Kesalahan',
                    text: 'Link verifikasi anggota gagal terkirim. Coba beberapa saat lagi atau hubungi Admin',
                    showConfirmButton: true,
                    confirmButtonText: 'Coba Lagi',
                }).then(() => {
                    $('#btnSubmit').attr('disabled', false);
                    $('#btnSubmit').html('<i data-lucide="user-plus"></i><span>Daftar sebagai anggota</span>');
                    refreshRegistrationIcons();
                });
            });

        return false;
    }

    function formError() {
        $('#frm_register').addClass('shake').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function() {
            $(this).removeClass('shake');
        });
    }

    // Progress tracking functions
    function updateProgress(percentage = 33) {
        $('.progress-bar').css('width', percentage + '%');

        $('.step').removeClass('active');
        if (percentage >= 33) $('.step:eq(0)').addClass('active');
        if (percentage >= 66) $('.step:eq(1)').addClass('active');
        if (percentage >= 100) $('.step:eq(2)').addClass('active');
    }

    // Real-time validation
    $('input[required]:not([type=checkbox]):not([type=hidden])').on('blur', function() {
        if ($(this).val()) {
            if ($(this).attr('type') === 'email') {
                const email = $(this).val();
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                $(this).toggleClass('is-invalid', !regex.test(email)).toggleClass('is-valid', regex.test(email));
            } else {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

    $('input[required][type=checkbox]').change((e) => {
        if (e.target.checked) {
            $(e.target).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(e.target).removeClass('is-valid').addClass('is-invalid');
        }
    });

    $('input[type=tel]').on('input', function() {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });

    /* ============================================================
       Foto anggota: kamera + unggah + crop/compress di browser
       ============================================================ */
    (function () {
        var btnTake = document.getElementById('btnTakePhoto');
        var btnPick = document.getElementById('btnPickPhoto');
        if (!btnTake || !btnPick) {
            return;
        }

        var fileInput = document.getElementById('photoInput');
        var hiddenBase64 = document.getElementById('PhotoBase64');
        var preview = document.getElementById('photoPreview');

        var modal = document.getElementById('photoModal');
        var cameraView = document.getElementById('cameraView');
        var cropView = document.getElementById('cropView');
        var video = document.getElementById('cameraVideo');
        var cropCanvas = document.getElementById('cropCanvas');
        var ctx = cropCanvas.getContext('2d');
        var zoomInput = document.getElementById('zoomRange');
        var btnCapture = document.getElementById('photoCapture');
        var btnUse = document.getElementById('photoUse');
        var btnRetake = document.getElementById('photoRetake');
        var btnCancel = document.getElementById('photoCancel');
        var btnClose = document.getElementById('photoClose');

        var CANVAS = cropCanvas.width;
        var EXPORT = 480;
        var MAX_BYTES = 8 * 1024 * 1024;

        var stream = null;
        var img = null;
        var baseScale = 1;
        var scale = 1;
        var offsetX = 0;
        var offsetY = 0;
        var dragging = false;
        var lastX = 0;
        var lastY = 0;

        function openModal() {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            stopStream();
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        }

        function stopStream() {
            if (stream) {
                stream.getTracks().forEach(function (track) {
                    try { track.stop(); } catch (e) {}
                });
                stream = null;
            }
            if (video.srcObject) {
                video.srcObject = null;
            }
        }

        function showCamera() {
            cameraView.style.display = '';
            cropView.style.display = 'none';
            btnCapture.style.display = '';
            btnUse.style.display = 'none';
            btnRetake.style.display = 'none';
            startCamera();
        }

        function showCrop(fromCamera) {
            cameraView.style.display = 'none';
            cropView.style.display = '';
            btnCapture.style.display = 'none';
            btnUse.style.display = '';
            btnRetake.style.display = fromCamera ? '' : 'none';
        }

        function startCamera() {
            stopStream();
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraUnavailable();
                return;
            }
            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
                .then(function (s) {
                    stream = s;
                    video.srcObject = s;
                    var p = video.play();
                    if (p && p.catch) { p.catch(function () {}); }
                })
                .catch(function () {
                    cameraUnavailable();
                });
        }

        function cameraUnavailable() {
            Swal.fire({
                title: 'Kamera tidak tersedia',
                text: 'Kamera tidak dapat diakses. Silakan gunakan tombol "Pilih File" untuk mengunggah foto.',
                icon: 'info',
                confirmButtonText: 'Mengerti',
            });
            closeModal();
        }

        function loadDataUrl(url, fromCamera) {
            var loader = new Image();
            loader.onload = function () {
                img = loader;
                baseScale = Math.max(CANVAS / img.width, CANVAS / img.height);
                scale = baseScale;
                offsetX = (CANVAS - img.width * scale) / 2;
                offsetY = (CANVAS - img.height * scale) / 2;
                zoomInput.value = 1;
                clamp();
                render();
                showCrop(fromCamera);
            };
            loader.src = url;
        }

        function clamp() {
            if (!img) { return; }
            var w = img.width * scale;
            var h = img.height * scale;
            if (w <= CANVAS) { offsetX = (CANVAS - w) / 2; }
            else { offsetX = Math.min(0, Math.max(CANVAS - w, offsetX)); }
            if (h <= CANVAS) { offsetY = (CANVAS - h) / 2; }
            else { offsetY = Math.min(0, Math.max(CANVAS - h, offsetY)); }
        }

        function render() {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, CANVAS, CANVAS);
            if (img) {
                ctx.imageSmoothingEnabled = true;
                ctx.drawImage(img, offsetX, offsetY, img.width * scale, img.height * scale);
            }
        }

        function capture() {
            if (!stream || !video.videoWidth) {
                return;
            }
            var c = document.createElement('canvas');
            c.width = video.videoWidth;
            c.height = video.videoHeight;
            c.getContext('2d').drawImage(video, 0, 0, c.width, c.height);
            stopStream();
            loadDataUrl(c.toDataURL('image/jpeg', 0.92), true);
        }

        function renderPreview(url) {
            preview.innerHTML = '';
            var im = document.createElement('img');
            im.src = url;
            im.alt = 'Foto anggota';
            preview.appendChild(im);
        }

        function usePhoto() {
            if (!img) {
                return;
            }
            var out = document.createElement('canvas');
            out.width = EXPORT;
            out.height = EXPORT;
            var octx = out.getContext('2d');
            octx.fillStyle = '#ffffff';
            octx.fillRect(0, 0, EXPORT, EXPORT);
            var k = EXPORT / CANVAS;
            octx.drawImage(img, offsetX * k, offsetY * k, img.width * scale * k, img.height * scale * k);
            var dataUrl = out.toDataURL('image/jpeg', 0.85);
            hiddenBase64.value = dataUrl;
            renderPreview(dataUrl);
            closeModal();
        }

        btnTake.addEventListener('click', function () {
            openModal();
            showCamera();
        });

        btnPick.addEventListener('click', function () {
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            var f = fileInput.files && fileInput.files[0];
            if (!f) {
                return;
            }
            if (!/^image\//i.test(f.type)) {
                Swal.fire({ title: 'Format tidak didukung', text: 'Pilih file gambar (JPG/PNG).', icon: 'warning', confirmButtonText: 'Mengerti' });
                fileInput.value = '';
                return;
            }
            if (f.size > MAX_BYTES) {
                Swal.fire({ title: 'Foto terlalu besar', text: 'Ukuran foto maksimal 8MB.', icon: 'warning', confirmButtonText: 'Mengerti' });
                fileInput.value = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                openModal();
                showCrop(false);
                loadDataUrl(e.target.result, false);
            };
            reader.readAsDataURL(f);
            fileInput.value = '';
        });

        btnCapture.addEventListener('click', function () {
            capture();
        });

        btnRetake.addEventListener('click', function () {
            showCamera();
        });

        btnUse.addEventListener('click', function () {
            usePhoto();
        });

        btnCancel.addEventListener('click', closeModal);
        btnClose.addEventListener('click', closeModal);

        modal.addEventListener('mousedown', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        cropCanvas.addEventListener('pointerdown', function (e) {
            if (!img) { return; }
            dragging = true;
            lastX = e.clientX;
            lastY = e.clientY;
            try { cropCanvas.setPointerCapture(e.pointerId); } catch (err) {}
        });

        cropCanvas.addEventListener('pointermove', function (e) {
            if (!dragging || !img) { return; }
            var rect = cropCanvas.getBoundingClientRect();
            var ratio = rect.width ? (CANVAS / rect.width) : 1;
            offsetX += (e.clientX - lastX) * ratio;
            offsetY += (e.clientY - lastY) * ratio;
            lastX = e.clientX;
            lastY = e.clientY;
            clamp();
            render();
        });

        function endDrag() { dragging = false; }
        cropCanvas.addEventListener('pointerup', endDrag);
        cropCanvas.addEventListener('pointercancel', endDrag);
        window.addEventListener('pointerup', endDrag);

        zoomInput.addEventListener('input', function () {
            if (!img) { return; }
            var c = CANVAS / 2;
            var imgX = (c - offsetX) / scale;
            var imgY = (c - offsetY) / scale;
            var zoom = parseFloat(zoomInput.value) || 1;
            scale = baseScale * zoom;
            offsetX = c - imgX * scale;
            offsetY = c - imgY * scale;
            clamp();
            render();
        });
    })();
</script>
<?= $this->endSection() ?>