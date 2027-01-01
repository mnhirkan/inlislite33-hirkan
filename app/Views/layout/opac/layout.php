<?php
$db = db_connect();
$row = fn($name) => ($r = $db->table('settingparameters')->where('Name', $name)->get()->getRow()) ? $r->Value : null;
$nama_perpustakaan = $row('NamaPerpustakaan') ?: "Perpustakaan Mitra";
$alamat = $row('NamaLokasiPerpustakaan') ?: "Jl.Perpustakaan Mitra";
$tentang_kami = $row('TentangKami') ?: "Perpustakaan Mitra";
$logo = $row('Logo');
$phone = $row('Phone');
$email = $row('EmailPerpustakaan');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'OPAC - ' . $nama_perpustakaan; ?></title>

    <link rel="icon" href="<?= !empty($logo) ? base_url('uploads/branch/' . $logo) : base_url('assets/img/logo-inlislite-icon.webp') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css') ?>/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-50: #eff6ff;
            --brand-100: #dbeafe;
            --brand-500: #2563eb;
            --brand-600: #1565c0;
            --brand-700: #1d4ed8;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--slate-50);
            color: var(--slate-800);
            -webkit-font-smoothing: antialiased;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--slate-100); }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* --- Global Utility --- */
        .text-brand {
            color: var(--brand-600);
        }

        .bg-brand {
            background-color: var(--brand-600) !important;
            color: white;
        }

        .btn-brand {
            background-color: var(--brand-600) !important;
            color: white !important;
            border: none;
        }

        .btn-brand:hover {
            background-color: #142c60 !important;
            color: white !important;
        }

        .rounded-xl {
            border-radius: .5rem !important;
        }

        .rounded-2xl {
            border-radius: .75rem !important;
        }

        .shadow-soft {
            box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* --- Navbar --- */
        .navbar-custom {
            background-color: var(--brand-600) !important;
            border-bottom: 1px solid #142c60;
            padding: 10px 0;
        }

        /* Brand area */
        .navbar-brand {
            max-width: 320px;
            flex-shrink: 1;
            min-width: 0;
        }

        .navbar-brand img {
            width: auto;
            height: 48px;
            max-width: 48px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .navbar-brand .brand-text {
            min-width: 0;
        }

        .navbar-brand h1 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            color: #ffffff;
            white-space: normal;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .navbar-brand p {
            font-size: 0.65rem;
            margin: 0;
            font-weight: 500;
            text-transform: uppercase;
            color: #cbd5e1;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .nav-link {
            color: rgba(255, 255, 255, .85);
            font-weight: 500;
            font-size: .95rem;
            margin: 0 6px;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffffff;
        }

        .dropdown-menu {
            border: 1px solid var(--slate-200);
            border-radius: .5rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
        }

        @media (max-width: 1200px) {
            .navbar-brand { max-width: 260px; }
            .navbar-brand h1 { font-size: 0.875rem; }
            .nav-link { font-size: 0.9rem; margin: 0 4px; }
        }

        @media (max-width: 992px) {
            .navbar-brand { max-width: 200px; }
            .navbar-brand h1 { font-size: 0.8rem; }
            .nav-link { font-size: 0.9rem; margin: 0 2px; }
        }

        /* --- Cards --- */
        .card {
            border: 1px solid var(--slate-200) !important;
            border-radius: .5rem !important;
            overflow: hidden;
        }

        /* --- Footer --- */
        .footer-custom {
            background-color: var(--slate-900) !important;
            color: #cbd5e1;
            padding: 48px 0 24px;
            margin-top: 64px;
        }

        .footer-title {
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 16px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        .footer-contact li {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .footer-contact i {
            color: #94a3b8;
            margin-top: 4px;
        }

        /* --- Pagination --- */
        .pagination .page-link {
            color: var(--brand-600);
            border: 1px solid var(--slate-200);
            background-color: #ffffff;
            font-size: 0.9rem;
            min-width: 40px;
            text-align: center;
        }

        .pagination .page-link:hover {
            background-color: var(--brand-50);
            border-color: var(--brand-100);
            color: var(--brand-600);
        }

        .pagination .page-item.active .page-link {
            background: var(--brand-600) !important;
            border-color: var(--brand-600) !important;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #cbd5e1;
            background-color: var(--slate-50);
            border-color: var(--slate-200);
        }

        /* --- SweetAlert2 --- */
        .swal2-icon.swal2-warning {
            border-color: #f8bb86 !important;
            color: #f8bb86 !important;
        }

        /* --- Badges --- */
        .badge {
            font-weight: 600 !important;
            padding: 4px 10px !important;
            border-radius: 4px !important;
        }
        .badge.bg-primary { background-color: var(--brand-600) !important; }
        .badge.bg-success { background-color: #15803d !important; }
        .badge.bg-warning { background-color: #b45309 !important; color: #fff !important; }
        .badge.bg-danger { background-color: #b91c1c !important; }

        /* --- Buttons --- */
        .btn-primary {
            background-color: var(--brand-600) !important;
            border: none !important;
        }
        .btn-success {
            background-color: #15803d !important;
            border: none !important;
            color: #fff !important;
        }
        .btn-info {
            background-color: #0369a1 !important;
            border: none !important;
            color: #fff !important;
        }
        .btn-warning {
            background-color: #b45309 !important;
            border: none !important;
            color: #fff !important;
        }
        .btn-danger {
            background-color: #b91c1c !important;
            border: none !important;
        }
        .btn {
            border-radius: .375rem !important;
        }

        /* --- Alerts --- */
        .alert {
            border-radius: .5rem !important;
            border-left: 4px solid !important;
        }
        .alert-primary { background: var(--brand-50) !important; border-left-color: var(--brand-600) !important; }
        .alert-success { background: #f0fdf4 !important; border-left-color: #15803d !important; }
        .alert-warning { background: #fffbeb !important; border-left-color: #b45309 !important; }
        .alert-danger { background: #fef2f2 !important; border-left-color: #b91c1c !important; }

        /* --- Table --- */
        .table thead th {
            background: var(--slate-100) !important;
            color: var(--slate-800) !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            font-size: .8rem !important;
            letter-spacing: .3px;
            border-bottom: 2px solid var(--slate-200) !important;
        }
        .table tbody tr:hover {
            background: var(--slate-50) !important;
        }

        /* --- Form controls --- */
        .form-control, .form-select {
            border-radius: .375rem !important;
            border: 1px solid var(--slate-200) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-500) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
        }
    </style>

    <?= $this->renderSection('style') ?>

    <!-- Theme: Finexy-Jendela (oranye) -->
    <?php /* cache-busting: server mengirim max-age=604800 (7 hari) */ ?>
    <?php $__cssv = function (string $f): string { $p = FCPATH . 'assets/css/' . $f; return is_file($p) ? (string) filemtime($p) : '1'; }; ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/finexy-jendela.css') . '?v=' . $__cssv('finexy-jendela.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/lucide-icons.css') ?>">
    <!-- Theme: Finexy pages (OPAC / Browse / Statistik / Buku Tamu / Pendaftaran) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/finexy-pages.css') . '?v=' . $__cssv('finexy-pages.css') ?>">
</head>

<body>

    <?php
    $_uri = service('uri')->getSegments();
    $seg1 = $_uri[0] ?? '';
    $seg2 = $_uri[1] ?? '';
    $isHome  = $seg1 === '' || $seg1 === 'home';
    $isOpac  = $seg1 === 'opac' && !in_array($seg2, ['browse', 'statistics', 'statistics_anggota', 'detail', 'recommendations']);
    $isBrowse = $seg2 === 'browse';
    $isBt    = $seg1 === 'buku-tamu';
    $isKeanggotaan = $seg2 === 'pendaftaran-online' || $seg2 === 'pendaftaran_online';
    $isStat  = in_array($seg2, ['statistics', 'statistics_anggota', 'statistics_kunjungan', 'statistics_web_visitor']);
    ?>

    <!-- --- Header (Finexy) --- -->
    <header class="main-header">
        <div class="container header-inner">
            <a href="<?= base_url('home') ?>" class="logo-section" title="<?= esc($nama_perpustakaan) ?>">
                <div class="logo-icon-wrap">
                    <img src="<?= !empty($logo) ? base_url('uploads/branch/' . $logo) : base_url('assets/img/default-perpus.png') ?>" alt="Logo">
                </div>
                <div class="logo-text"><h1><?= esc($nama_perpustakaan) ?></h1><p>INLISLite 3.3</p></div>
            </a>

            <nav class="desktop-nav">
                <ul class="nav-links">
                    <li><a href="<?= base_url('home') ?>" class="<?= $isHome ? 'active' : '' ?>"><i class="fa-solid fa-house"></i>Beranda</a></li>
                    <li><a href="<?= base_url('opac') ?>" class="<?= $isOpac ? 'active' : '' ?>"><i class="fa-solid fa-magnifying-glass"></i>OPAC</a></li>
                    <li><a href="<?= base_url('home/pendaftaran-online') ?>" class="<?= $isKeanggotaan ? 'active' : '' ?>"><i class="fa-solid fa-user-plus"></i>Pendaftaran Online</a></li>
                    <li><a href="<?= base_url('buku-tamu') ?>" class="<?= $isBt ? 'active' : '' ?>"><i class="fa-solid fa-book-open"></i>Buku Tamu</a></li>
                    <li><a href="<?= base_url('opac/statistics') ?>" class="<?= $isStat ? 'active' : '' ?>"><i class="fa-solid fa-chart-simple"></i>Statistik</a></li>
                    <?php if (session()->get('logged_in')): ?>
                        <li><a href="<?= base_url('member') ?>" target="_blank" class="nav-login"><i class="fa-solid fa-gauge-high"></i>Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?= base_url('login') ?>" target="_blank" class="nav-login"><i class="fa-solid fa-right-to-bracket"></i>Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>


    <!-- --- Main Content --- -->
    <main style="min-height: 80vh;">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- --- Footer (Finexy) --- -->
    <footer class="footer-custom main-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h4>Tentang Kami</h4>
                        <p><?= esc($tentang_kami) ?></p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h4>Layanan</h4>
                        <ul>
                            <?php if (env('Is_keanggotaan_online') == 1): ?><li><a href="<?= base_url('home/pendaftaran-online') ?>">Pendaftaran Online</a></li><?php endif; ?>
                            <li><a href="<?= base_url('peminjaman-mandiri') ?>">Peminjaman Mandiri</a></li>
                            <li><a href="<?= base_url('pengembalian-mandiri') ?>">Pengembalian Mandiri</a></li>
                            <li><a href="<?= base_url('baca-ditempat') ?>">Baca di Tempat</a></li>
                            <li><a href="<?= base_url('opac') ?>">OPAC</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section footer-contact">
                        <h4>Kontak</h4>
                        <p><i class="fa-solid fa-location-dot"></i> <?= esc($alamat) ?></p>
                        <p><i class="fa-solid fa-phone"></i> <?= esc($phone)  ?></p>
                        <p><i class="fa-solid fa-envelope"></i> <?= esc($email)  ?></p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= esc($nama_perpustakaan) ?>. All rights reserved.</p>
                <a href="https://www.perpusnas.go.id/" class="footer-license-credit" target="_blank" rel="noopener noreferrer">INLISLite — Perpustakaan Nasional Republik Indonesia</a>
                <p style="margin-top:8px;">Modifikasi oleh: <a href="https://wa.me/6287855887556" target="_blank" rel="noopener noreferrer" style="color:#4ade80;font-weight:600;text-decoration:none;">Hirkan Librarian 087855887556</a></p>
            </div>
        </div>
    </footer>

    <!-- ─── Bottom Navigation Bar (Mobile ≤768px) ─── -->
    <?php
        $__bnPath = trim((string) uri_string(), '/');
        $__bnParts = $__bnPath === '' ? [] : explode('/', $__bnPath);
        $__bn1 = $__bnParts[0] ?? 'home';
        $__bn2 = $__bnParts[1] ?? null;
        $__bnAuthed = function_exists('auth') && auth()->check();
    ?>
    <?php $__bnHide = ($__bn1 === 'home' && $__bn2 === 'pendaftaran-online'); ?>
    <nav class="bottom-nav<?= $__bnHide ? ' bottom-nav-hide-mobile' : '' ?>" aria-label="Navigasi utama (ponsel)">
        <a class="bn-item<?= $__bn1 === 'home' ? ' active' : '' ?>" href="<?= base_url('home') ?>">
            <span class="bn-icon"><i class="fa-solid fa-house"></i></span>
            <span>Beranda</span>
        </a>
        <a class="bn-item<?= ($__bn1 === 'opac' && $__bn2 !== 'statistics') ? ' active' : '' ?>" href="<?= base_url('opac') ?>">
            <span class="bn-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
            <span>OPAC</span>
        </a>
        <a class="bn-item<?= $__bn1 === 'buku-tamu' ? ' active' : '' ?>" href="<?= base_url('buku-tamu') ?>">
            <span class="bn-icon"><i class="fa-solid fa-book-open"></i></span>
            <span>Buku Tamu</span>
        </a>
        <a class="bn-item<?= ($__bn1 === 'opac' && $__bn2 === 'statistics') ? ' active' : '' ?>" href="<?= base_url('opac/statistics') ?>">
            <span class="bn-icon"><i class="fa-solid fa-chart-column"></i></span>
            <span>Statistik</span>
        </a>
        <?php if (!$__bnAuthed): ?>
            <a class="bn-item" href="<?= base_url('login') ?>">
                <span class="bn-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </nav>


   <script src="<?= base_url('assets/js'); ?>/bootstrap.min.js"></script>
    <script src="<?= base_url('assets/js'); ?>/jquery-3.7.1.min.js"></script>
    <script src="<?= base_url('assets/js'); ?>/sweetalert2@8.js"></script>
    <script src="<?= base_url('assets/js/lucide.min.js'); ?>"></script>
    <script src="<?= base_url('assets/js/lucide-init.js'); ?>"></script>

    <?= $this->renderSection('script') ?>

    <script>
    window.addEventListener('load', function () {
        try {
            navigator.sendBeacon('<?= base_url('home/web_visitor_hit') ?>');
        } catch (e) {
            try {
                fetch('<?= base_url('home/web_visitor_hit') ?>', { method: 'POST', keepalive: true }).catch(function () {});
            } catch (e2) {}
        }
    });
    </script>
</body>

</html>
