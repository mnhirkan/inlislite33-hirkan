<?php helper('app'); ?>
<?= $this->extend('App\Views\layout\blank' ); ?>
<?= $this->section('style'); ?>
<style>

    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

    /* ═══ Tokens (finexy admin-finexy authlogin.css → Jendela orange) ═══ */
    :root {
        --login-blue: #1565c0;
        --login-blue-dark: #c04a20;
        --login-ink: #172b43;
        --login-muted: #66758c;
        --login-border: #f0dccf;
        --login-surface: #fff;
    }

    body { margin: 0; background: #fdf6f2; font-family: 'Inter', sans-serif; }
    body > .app-container { min-height: 100vh; }

    .finexy-login,
    .finexy-login * { box-sizing: border-box; }

    .finexy-login {
        display: grid;
        grid-template-columns: minmax(360px, 42%) minmax(0, 1fr);
        min-height: 100vh;
        color: var(--login-ink);
        background: #fdf6f2;
    }

    .finexy-login__intro {
        position: relative;
        display: flex;
        min-height: 100vh;
        padding: clamp(28px, 5vw, 68px);
        flex-direction: column;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(145deg, #8a2f10 0%, #c94f22 58%, #1565c0 100%);
    }

    .finexy-login__intro::before,
    .finexy-login__intro::after {
        position: absolute;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        content: "";
    }

    .finexy-login__intro::before { width: 420px; height: 420px; right: -230px; top: -170px; }
    .finexy-login__intro::after { width: 280px; height: 280px; left: -170px; bottom: 8%; }

    .finexy-login__home {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 9px;
        min-height: 42px;
        padding: 8px 12px;
        color: rgba(255,255,255,.9);
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none;
    }

    .finexy-login__home:hover { color: #fff; background: rgba(255,255,255,.1); }
    .finexy-login__home i { font-size: 17px; }

    .finexy-login__intro-content {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 520px;
        margin: auto 0;
        padding: 56px 0;
    }

    .finexy-login__eyebrow {
        display: inline-flex;
        margin-bottom: 18px;
        padding: 7px 11px;
        color: #fce3d6;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 999px;
        background: rgba(255,255,255,.08);
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .finexy-login__intro h1 {
        max-width: 500px;
        margin: 0;
        color: #fff;
        font-size: clamp(2rem, 4vw, 3.25rem);
        font-weight: 720;
        letter-spacing: -.035em;
        line-height: 1.08;
    }

    .finexy-login__features {
        display: grid;
        gap: 12px;
        margin: 34px 0 0;
        padding: 0;
        list-style: none;
    }

    .finexy-login__features li { display: flex; align-items: center; gap: 11px; color: #eef7ff; font-size: .85rem; font-weight: 600; }
    .finexy-login__features i { width: 18px; font-size: 18px; color: #ffc2a1; text-align: center; }
    .finexy-login__intro-footer { position: relative; z-index: 1; margin: 0; color: rgba(255,255,255,.65); font-size: .72rem; }

    .finexy-login__access {
        display: flex;
        min-width: 0;
        min-height: 100vh;
        padding: 44px clamp(24px, 6vw, 88px);
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .finexy-login__card { width: 100%; max-width: 440px; }
    .finexy-login__brand { display: flex; align-items: center; gap: 13px; margin-bottom: 38px; }
    .finexy-login__brand img { flex: 0 0 60px; width: 60px; height: 60px; padding: 6px; object-fit: contain; background: #fff; border: 1px solid var(--login-border); border-radius: 15px; box-shadow: 0 5px 18px rgba(23,36,59,.06); }
    .finexy-login__brand div { display: flex; min-width: 0; flex-direction: column; }
    .finexy-login__brand span { color: var(--login-ink); font-size: 1rem; font-weight: 750; line-height: 1.35; }
    .finexy-login__brand small { margin-top: 3px; overflow: hidden; color: var(--login-muted); font-size: .75rem; text-overflow: ellipsis; white-space: nowrap; }

    .finexy-login__heading h2 { margin: 0; color: var(--login-ink); font-size: clamp(1.55rem, 3vw, 2rem); font-weight: 720; letter-spacing: -.025em; line-height: 1.25; }
    .finexy-login__heading p { margin: 8px 0 0; color: var(--login-muted); font-size: .86rem; line-height: 1.6; }
    .finexy-login__message { margin-top: 20px; }
    .finexy-login__message:empty { display: none; }

    .finexy-login__message .alert { margin: 0; padding: 12px 14px; border: 1px solid transparent; border-radius: 10px; font-size: .8rem; line-height: 1.5; }
    .finexy-login__message .alert-danger { color: #9b2424; border-color: #f2cccc; background: #fff2f2; }
    .finexy-login__message .alert-success { color: #27673c; border-color: #c8e4d2; background: #effaf3; }
    .finexy-login__message .alert-info { color: #235c8d; border-color: #cbdff1; background: #f0f7fd; }

    .finexy-login form { margin-top: 26px; }
    .finexy-login__field { margin-bottom: 18px; }
    .finexy-login__field > label,
    .finexy-login__label-row label { display: block; margin: 0 0 7px; color: #34435a; font-size: .78rem; font-weight: 680; }
    .finexy-login__label-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .finexy-login__label-row a { color: var(--login-blue-dark); font-size: .75rem; font-weight: 700; text-decoration: none; }
    .finexy-login__label-row a:hover { text-decoration: underline; text-underline-offset: 3px; }

    .finexy-login__control { position: relative; }
    .finexy-login__control > i { position: absolute; top: 50%; left: 14px; font-size: 19px; color: #8492a6; transform: translateY(-50%); pointer-events: none; }
    .finexy-login__control input {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 10px 14px 10px 44px;
        color: var(--login-ink);
        border: 1px solid #e6c6b6;
        border-radius: 11px;
        outline: none;
        background: var(--login-surface);
        font: inherit;
        font-size: 16px;
        transition: border-color .18s ease, box-shadow .18s ease;
    }
    .finexy-login__control--password input { padding-right: 48px; }
    .finexy-login__control input::placeholder { color: #919eb0; }
    .finexy-login__control input:hover { border-color: #e5a684; }
    .finexy-login__control input:focus { border-color: var(--login-blue); box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.15); }
    .finexy-login__control:focus-within > i { color: var(--login-blue); }

    .finexy-login__password-toggle {
        position: absolute;
        top: 50%;
        right: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        padding: 0;
        color: #68778c;
        border: 0;
        border-radius: 8px;
        background: transparent;
        transform: translateY(-50%);
    }
    .finexy-login__password-toggle:hover { color: var(--login-blue-dark); background: #e3f2fd; }
    .finexy-login__password-toggle i { font-size: 18px; }

    .finexy-login__captcha { max-width: 100%; margin: 4px 0 20px; overflow: hidden; }

    .finexy-login__submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 48px;
        margin-top: 4px;
        padding: 11px 18px;
        color: #fff;
        border: 1px solid var(--login-blue);
        border-radius: 11px;
        background: var(--login-blue);
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }
    .finexy-login__submit:hover:not(:disabled) { border-color: var(--login-blue-dark); background: var(--login-blue-dark); transform: translateY(-1px); }
    .finexy-login__submit:disabled { cursor: not-allowed; opacity: .55; }
    .finexy-login__submit i { font-size: 18px; }
    .finexy-login__submit.loading { pointer-events: none; opacity: .75; }

    .finexy-login__card-footer { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 24px; padding-top: 20px; color: var(--login-muted); border-top: 1px solid var(--login-border); font-size: .78rem; text-align: center; }
    .finexy-login__card-footer a { color: var(--login-blue-dark); font-weight: 700; text-decoration: none; }
    .finexy-login__card-footer a:hover { text-decoration: underline; text-underline-offset: 3px; }
    .finexy-login__copyright { margin: 28px 0 0; color: #7b899b; font-size: .69rem; text-align: center; }

    .finexy-login__badges {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-top: 22px;
        text-align: center;
    }
    .finexy-login__badges div { display: flex; flex-direction: column; gap: 5px; color: var(--login-muted); font-size: .68rem; }
    .finexy-login__badges i { font-size: 15px; color: var(--login-blue); }
    .finexy-login__badges div:first-child i { color: #27673c; }
    .finexy-login__badges div:last-child i { color: #235c8d; }
    .finexy-login__badges small { font-size: .68rem; }

    .finexy-login a:focus-visible,
    .finexy-login button:focus-visible { outline: 3px solid rgba(21, 101, 192, 0.30); outline-offset: 3px; }

    /* Remember me */
    .remember-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #34435a;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        user-select: none;
        position: relative;
        margin: 0;
    }
    .remember-label input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }
    .remember-label .checkmark {
        width: 18px;
        height: 18px;
        border: 1px solid #e8b195;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .remember-label:hover input ~ .checkmark {
        border-color: var(--login-blue);
    }
    .remember-label input:checked ~ .checkmark {
        background: var(--login-blue);
        border-color: var(--login-blue);
    }
    .remember-label input:checked ~ .checkmark::after {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 10px;
        color: #fff;
    }
    .remember-label input:focus-visible ~ .checkmark {
        outline: 3px solid rgba(21, 101, 192, 0.30);
        outline-offset: 2px;
    }

    @media (max-width: 900px) {
        .finexy-login { grid-template-columns: 1fr; }
        .finexy-login__intro { display: none; }
        .finexy-login__access { min-height: 100svh; padding: 42px 22px calc(42px + env(safe-area-inset-bottom)); }
    }

    @media (max-width: 480px) {
        .finexy-login__access { justify-content: flex-start; padding: 24px 18px calc(30px + env(safe-area-inset-bottom)); }
        .finexy-login__brand { margin-bottom: 30px; }
        .finexy-login__brand img { flex-basis: 54px; width: 54px; height: 54px; border-radius: 13px; }
        .finexy-login__heading h2 { font-size: 1.55rem; }
        .finexy-login__card-footer { flex-direction: column; gap: 4px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .finexy-login *, .finexy-login *::before, .finexy-login *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
    }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<main class="finexy-login">
    <section class="finexy-login__intro" aria-labelledby="login-intro-title">
        <a class="finexy-login__home" href="<?= base_url() ?>">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke beranda</span>
        </a>
        <div class="finexy-login__intro-content">
            <span class="finexy-login__eyebrow">Sistem perpustakaan</span>
            <h1 id="login-intro-title">Kelola layanan perpustakaan dalam satu ruang kerja.</h1>
            <ul class="finexy-login__features" aria-label="Layanan utama">
                <li><i class="fas fa-book-copy" aria-hidden="true"></i><span>Katalog dan eksemplar</span></li>
                <li><i class="fas fa-qrcode" aria-hidden="true"></i><span>Sirkulasi perpustakaan</span></li>
                <li><i class="fas fa-chart-column" aria-hidden="true"></i><span>Laporan dan statistik</span></li>
            </ul>
        </div>
        <p class="finexy-login__intro-footer">INLISLite · Perpustakaan Nasional RI</p>
    </section>

    <section class="finexy-login__access" aria-labelledby="login-title">
        <div class="finexy-login__card">
            <header class="finexy-login__brand">
                <img src="<?= !empty($logo) ? base_url('uploads/branch/' . esc($logo, 'attr')) : base_url('assets/img/default-perpus.png') ?>"
                     alt="Logo perpustakaan" width="60" height="60">
                <div>
                    <span>Login INLISLite</span>
                    <small><?= get_parameter('site-description', 'Login INLISLite') ?></small>
                </div>
            </header>

            <div class="finexy-login__heading">
                <h2 id="login-title">Masuk ke akun Anda</h2>
                <p>Gunakan akun petugas atau anggota yang telah terdaftar.</p>
            </div>

            <form action="<?= base_url('login') ?>" method="post" id="loginForm">
                <?= csrf_field() ?>

                <div class="finexy-login__message" id="infoMessage" aria-live="polite">
                    <?= view('Myth\Auth\Views\_message_block') ?>
                </div>

                <div class="finexy-login__field">
                    <label for="login">Username</label>
                    <div class="finexy-login__control">
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <input type="text" name="login" id="login" value=""
                               placeholder="Masukkan username Anda" autocomplete="username"
                               autocapitalize="none" spellcheck="false" required autofocus>
                    </div>
                </div>

                <div class="finexy-login__field">
                    <div class="finexy-login__label-row">
                        <label for="password">Password</label>
                        <a href="<?= base_url('member/forgot') ?>">Lupa Kata Sandi?</a>
                    </div>
                    <div class="finexy-login__control finexy-login__control--password">
                        <i class="fas fa-lock" aria-hidden="true"></i>
                        <input type="password" name="password" id="password"
                               placeholder="Masukkan password Anda"
                               autocomplete="current-password" required>
                        <button type="button"
                                class="finexy-login__password-toggle"
                                onclick="togglePassword()"
                                aria-label="Tampilkan kata sandi"
                                aria-controls="password" aria-pressed="false">
                            <i class="fas fa-eye" id="toggleIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="finexy-login__field">
                    <label class="remember-label" for="remember">
                        <input type="checkbox" name="remember" id="remember" value="1">
                        <span class="checkmark"></span>
                        Tetap Login
                    </label>
                </div>

                <div class="finexy-login__field finexy-login__captcha">
                    <label for="math_captcha">Keamanan: Berapa <strong><?= esc($math_captcha_question) ?></strong>?</label>
                    <div class="finexy-login__control">
                        <i class="fas fa-calculator" aria-hidden="true"></i>
                        <input type="text" name="math_captcha" id="math_captcha" placeholder="Jawaban" required autocomplete="off">
                    </div>
                </div>

                <button type="submit" class="finexy-login__submit" id="loginBtn">
                    <i class="fas fa-right-to-bracket" aria-hidden="true"></i>
                    <span>Masuk ke Sistem</span>
                </button>

                <div class="finexy-login__badges">
                    <div><i class="fas fa-shield-alt" aria-hidden="true"></i><small>Aman</small></div>
                    <div><i class="fas fa-clock" aria-hidden="true"></i><small>24/7</small></div>
                    <div><i class="fas fa-mobile-alt" aria-hidden="true"></i><small>Responsive</small></div>
                </div>
            </form>

            <footer class="finexy-login__card-footer">
                <span>Belum menjadi anggota?</span>
                <a href="<?= base_url('home/pendaftaran_online') ?>">Daftar anggota online</a>
            </footer>
        </div>
        <p class="finexy-login__copyright"><?= ( date('Y') . ' Copyright &copy; Perpustakaan Nasional RI') ?></p>
    </section>
</main>

<script>
// Toggle password visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    const toggleBtn = toggleIcon.closest('button');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'fas fa-eye-slash';
        if (toggleBtn) toggleBtn.setAttribute('aria-pressed', 'true');
    } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'fas fa-eye';
        if (toggleBtn) toggleBtn.setAttribute('aria-pressed', 'false');
    }
}

// Form submission with loading state
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const loginBtn = document.getElementById('loginBtn');
    loginBtn.classList.add('loading');
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Memproses...</span>';
    loginBtn.disabled = true;
});

// Enhanced security: Clear form on page unload
window.addEventListener('beforeunload', function() {
    document.getElementById('password').value = '';
});

// Auto-focus on first empty field
window.addEventListener('load', function() {
    const loginField = document.getElementById('login');
    const passwordField = document.getElementById('password');

    if (!loginField.value) {
        loginField.focus();
    } else if (!passwordField.value) {
        passwordField.focus();
    }
});
</script>
<?= $this->endSection('page'); ?>