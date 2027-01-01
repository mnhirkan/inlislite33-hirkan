<?php

namespace Config;

$routes = service('routes');

// ===== HOME ROUTES =====
$routes->get('/', 'Home::index', ['namespace' => 'Home\Controllers']);
$routes->add('/home/pendaftaran_online', 'Home::pendaftaran_online', ['namespace' => 'Home\Controllers']);

// ===== PRIVACY POLICY =====
$routes->get('privacy-policy', function () {
    return view('Home\Views\privacy_policy');
});

// ==================== ADMIN QR BUKU TAMU ====================

$routes->get('admin-qr', function () {
    include FCPATH . 'admin-qr.php';
});

// ===== PEMBERSIH CACHE (dilindungi env CACHE_PURGE_KEY) =====
$routes->get('cache/purge', 'Cache::purge', ['namespace' => 'App\Controllers']);

// Endpoint mobile API (api/mobile/*) didefinisikan di satu tempat saja:
// app/Modules/ApiMobile/Config/Routes.php

