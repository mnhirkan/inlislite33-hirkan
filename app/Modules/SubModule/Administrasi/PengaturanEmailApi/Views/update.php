<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style') ?>
<style>
    .card-header-api {
        font-weight: 600;
        font-size: 1.1em;
    }
    .card-header-api i {
        margin-right: 8px;
    }
    .form-text-muted {
        font-size: 0.85em;
        color: #6c757d;
        margin-top: 4px;
    }
    .badge-provider {
        font-size: 0.75em;
        padding: 3px 8px;
        border-radius: 999px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('page') ?>
<div class="container-fluid">
<div class="app-page-title mb-3">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="fas fa-sliders-h icon-gradient bg-strong-bliss"></i>
            </div>
            <div>Pengaturan Email & API
                <div class="page-title-subheading">Konfigurasi SMTP Email, Google Gemini AI, dan integrasi layanan eksternal</div>
            </div>
        </div>
        <div class="page-title-actions">
            <a href="<?= base_url('laporan-ai') ?>" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-magic mr-1"></i> Buka Laporan AI
            </a>
        </div>
    </div>
</div>

    <form action="<?= base_url('pengaturan-email-api/update') ?>" method="post">
        <?= csrf_field() ?>

        <!-- KARTU AI / KECERDASAN BUATAN -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-success shadow-sm mb-4">
                    <div class="card-header card-header-api d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-robot text-success"></i> AI / Kecerdasan Buatan (Laporan Cerdas AI)
                        </div>
                        <span class="badge badge-success badge-provider">Gemini AI Terintegrasi</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Provider AI Aktif</label>
                                    <select name="AiProvider" class="form-control" id="selectAiProvider">
                                        <option value="gemini" <?= ($AiProvider == 'gemini' || empty($AiProvider)) ? 'selected' : '' ?>>Google Gemini (Rekomendasi Resmi)</option>
                                        <option value="openrouter" <?= $AiProvider == 'openrouter' ? 'selected' : '' ?>>OpenRouter</option>
                                        <option value="" <?= $AiProvider == 'none' ? 'selected' : '' ?>>-- Nonaktifkan AI --</option>
                                    </select>
                                    <div class="form-text-muted">Digunakan untuk fitur Laporan Cerdas AI (Natural Language to SQL).</div>
                                </div>
                            </div>

                            <!-- OPENROUTER -->
                            <div class="col-md-4" id="openrouter-fields" style="display:none;">
                                <div class="form-group">
                                    <label class="font-weight-bold">OpenRouter API Key</label>
                                    <input type="password" name="OpenRouterApiKey" class="form-control" value="<?= esc($OpenRouterApiKey) ?>" placeholder="sk-or-v1-...">
                                </div>
                            </div>
                            <div class="col-md-4" id="openrouter-model" style="display:none;">
                                <div class="form-group">
                                    <label class="font-weight-bold">OpenRouter Model</label>
                                    <input type="text" name="OpenRouterModel" class="form-control" value="<?= esc($OpenRouterModel) ?>" placeholder="meta-llama/llama-3.1-8b-instruct">
                                </div>
                            </div>
                        </div>

                        <!-- GOOGLE GEMINI FIELDS -->
                        <div class="row" id="gemini-fields">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="font-weight-bold">Gemini API Key</label>
                                    <div class="input-group">
                                        <input type="password" name="GeminiApiKey" id="inputGeminiApiKey" class="form-control" value="<?= esc($GeminiApiKey) ?>" placeholder="Masukkan API Key Google AI Studio (AIzaSy...)">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="btnToggleApiKeyVisibility" title="Lihat/Sembunyikan Key">
                                                <i class="far fa-eye" id="iconEyeApiKey"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-text-muted">Dapatkan gratis dari <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener">Google AI Studio</a>.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Pilihan Model Gemini</label>
                                    <select class="form-control mb-1" id="selectGeminiPreset">
                                        <option value="gemini-3.5-flash-lite" <?= ($GeminiModel == 'gemini-3.5-flash-lite' || empty($GeminiModel)) ? 'selected' : '' ?>>gemini-3.5-flash-lite (Sangat Cepat ~1s - Direkomendasikan)</option>
                                        <option value="gemini-3.5-flash" <?= $GeminiModel == 'gemini-3.5-flash' ? 'selected' : '' ?>>gemini-3.5-flash (Stabil & Akurat)</option>
                                        <option value="gemini-3.8-flash" <?= $GeminiModel == 'gemini-3.8-flash' ? 'selected' : '' ?>>gemini-3.8-flash (Model Terbaru)</option>
                                        <option value="gemini-flash-latest" <?= $GeminiModel == 'gemini-flash-latest' ? 'selected' : '' ?>>gemini-flash-latest (Auto Update Google)</option>
                                        <option value="custom">Ketik Model Lain Secara Manual...</option>
                                    </select>
                                    <input type="text" name="GeminiModel" id="inputGeminiModel" class="form-control" value="<?= esc($GeminiModel ?: 'gemini-3.5-flash-lite') ?>" placeholder="Nama model Gemini">
                                    <div class="form-text-muted">Jika di masa depan Google merilis model baru, ketik nama modelnya di sini.</div>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex flex-column justify-content-center">
                                <label class="font-weight-bold d-block">&nbsp;</label>
                                <button type="button" class="btn btn-outline-success font-weight-bold w-100" id="btnTestGemini">
                                    <i class="fas fa-vial mr-1"></i> Uji Koneksi Model AI
                                </button>
                                <div class="form-text-muted text-center mt-1">Tes apakah API Key & Model merespon.</div>
                            </div>
                        </div>

                        <!-- LIVE TEST RESULT ALERT -->
                        <div id="testAiAlert" class="mt-2" style="display:none;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU SMTP / EMAIL -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-info shadow-sm mb-4">
                    <div class="card-header card-header-api">
                        <i class="fas fa-envelope text-info"></i> SMTP / Email Notifikasi
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Host</label>
                                    <input type="text" name="SmtpHost" class="form-control" value="<?= esc($SmtpHost) ?>" placeholder="smtp.gmail.com">
                                    <div class="form-text-muted">Contoh: smtp.gmail.com, smtp.mailtrap.io</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>SMTP Port</label>
                                    <input type="text" name="SmtpPort" class="form-control" value="<?= esc($SmtpPort) ?>" placeholder="587">
                                    <div class="form-text-muted">587 (TLS), 465 (SSL), 25</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>SMTP Crypto</label>
                                    <select name="SmtpCrypto" class="form-control">
                                        <option value="tls" <?= $SmtpCrypto == 'tls' ? 'selected' : '' ?>>TLS</option>
                                        <option value="ssl" <?= $SmtpCrypto == 'ssl' ? 'selected' : '' ?>>SSL</option>
                                        <option value="" <?= $SmtpCrypto == '' ? 'selected' : '' ?>>None</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Username / Email</label>
                                    <input type="text" name="SmtpUser" class="form-control" value="<?= esc($SmtpUser) ?>" placeholder="user@gmail.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Password</label>
                                    <div class="input-group">
                                        <input type="password" name="SmtpPass" id="inputSmtpPass" class="form-control" value="<?= esc($SmtpPass) ?>" placeholder="App Password">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" onclick="(function(){var el=document.getElementById('inputSmtpPass');var ic=document.getElementById('iconEyeSmtpPass');if(el.type==='password'){el.type='text';ic.className='far fa-eye-slash';}else{el.type='password';ic.className='far fa-eye';}})()" title="Lihat/Sembunyikan Password">
                                                <i class="far fa-eye" id="iconEyeSmtpPass"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-text-muted">Untuk Gmail gunakan App Password (bukan password biasa)</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Pengirim (From)</label>
                                    <input type="email" name="EmailFrom" class="form-control" value="<?= esc($EmailFrom) ?>" placeholder="noreply@perpustakaan.id">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Pengirim</label>
                                    <input type="text" name="EmailFromName" class="form-control" value="<?= esc($EmailFromName) ?>" placeholder="Perpustakaan Saya">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU API LAINNYA -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-warning shadow-sm mb-4">
                    <div class="card-header card-header-api">
                        <i class="fas fa-plug text-warning"></i> API Eksternal Lainnya
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Google Books API Key</label>
                                    <input type="text" name="GoogleBooksApiKey" class="form-control" value="<?= esc($GoogleBooksApiKey) ?>" placeholder="AIzaSy...">
                                    <div class="form-text-muted">Untuk pencarian katalog buku via Google Books API</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>INLISLite API Key</label>
                                    <input type="text" name="ApiKey" class="form-control" value="<?= esc($ApiKey) ?>" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                                    <div class="form-text-muted">API Key untuk koneksi ke server INLISLite Pusat</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Flask API Base URL</label>
                                    <input type="text" name="FlaskApiBaseUrl" class="form-control" value="<?= esc($FlaskApiBaseUrl) ?>" placeholder="https://api-inlislite.perpusnas.go.id/">
                                    <div class="form-text-muted">URL endpoint API INLISLite Pusat</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>hCaptcha Site Key</label>
                                    <input type="text" name="HCaptchaSiteKey" class="form-control" value="<?= esc($HCaptchaSiteKey) ?>" placeholder="70245e3c-a532-405e-b4d4-...">
                                    <div class="form-text-muted">Dapatkan dari https://dashboard.hcaptcha.com/</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>hCaptcha Secret Key</label>
                                    <input type="password" name="HCaptchaSecretKey" class="form-control" value="<?= esc($HCaptchaSecretKey) ?>" placeholder="ES_...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center mb-5">
                <button type="submit" class="btn btn-lg btn-primary px-5 font-weight-bold shadow">
                    <i class="fas fa-save mr-1"></i> Simpan Konfigurasi
                </button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    function toggleAiFields() {
        var provider = $('#selectAiProvider').val();
        $('#openrouter-fields, #openrouter-model').toggle(provider === 'openrouter');
        $('#gemini-fields').toggle(provider === 'gemini');
    }
    $('#selectAiProvider').on('change', toggleAiFields);
    toggleAiFields();

    // Toggle API Key visibility
    $('#btnToggleApiKeyVisibility').on('click', function() {
        var $input = $('#inputGeminiApiKey');
        var $icon = $('#iconEyeApiKey');
        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Preset dropdown sync
    $('#selectGeminiPreset').on('change', function() {
        var val = $(this).val();
        if (val !== 'custom') {
            $('#inputGeminiModel').val(val);
        } else {
            $('#inputGeminiModel').focus().select();
        }
    });

    // Uji Koneksi Model AI
    $('#btnTestGemini').on('click', function() {
        var apiKey = $('#inputGeminiApiKey').val().trim();
        var model = $('#inputGeminiModel').val().trim() || 'gemini-3.5-flash-lite';

        if (!apiKey) {
            alert('Masukkan Gemini API Key terlebih dahulu untuk diuji.');
            $('#inputGeminiApiKey').focus();
            return;
        }

        var $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menguji...');
        $('#testAiAlert').hide();

        $.ajax({
            url: '<?= base_url('pengaturan-email-api/test-ai') ?>',
            method: 'POST',
            data: {
                provider: 'gemini',
                api_key: apiKey,
                model: model,
                <?= csrf_token() ?>: '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#testAiAlert')
                        .removeClass('alert-danger')
                        .addClass('alert alert-success shadow-sm')
                        .html('<i class="fas fa-check-circle mr-1"></i> ' + res.message)
                        .slideDown();
                } else {
                    $('#testAiAlert')
                        .removeClass('alert-success')
                        .addClass('alert alert-danger shadow-sm')
                        .html('<i class="fas fa-exclamation-triangle mr-1"></i> ' + res.message)
                        .slideDown();
                }
            },
            error: function(xhr) {
                $('#testAiAlert')
                    .removeClass('alert-success')
                    .addClass('alert alert-danger shadow-sm')
                    .html('<i class="fas fa-times-circle mr-1"></i> Gagal menghubungi server INLISLite.')
                    .slideDown();
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-vial mr-1"></i> Uji Koneksi Model AI');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
