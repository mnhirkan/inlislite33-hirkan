<?php

// =======================================================================
// MODUL ANGGOTA (Keanggotaan)
// =======================================================================

$routes->group('anggota', ['namespace' => 'Anggota\Controllers'], function ($subroutes) {

    // === AnggotaController (CRUD utama) ===
    $subroutes->add('',                       'AnggotaController::index');
    $subroutes->add('index',                  'AnggotaController::index');
    $subroutes->add('keranjang',              'AnggotaController::keranjang');
    $subroutes->add('detail/(:any)',          'AnggotaController::detail/$1');
    $subroutes->add('create',                 'AnggotaController::create');
    $subroutes->add('edit',                   'AnggotaController::edit');
    $subroutes->add('edit/(:any)',            'AnggotaController::edit/$1');
    $subroutes->add('edit/(:any)/(:any)',     'AnggotaController::edit/$1/$2');
    $subroutes->add('delete/(:any)',          'AnggotaController::delete/$1');
    $subroutes->add('apply_status/(:any)',    'AnggotaController::apply_status/$1');
    $subroutes->add('get_defaults/(:num)',    'AnggotaController::getDefaults/$1');
    $subroutes->add('proses_keranjang',       'AnggotaController::proses_keranjang');
    $subroutes->add('pulihkan_keranjang',     'AnggotaController::pulihkan_keranjang');
    $subroutes->add('hapus_permanen',         'AnggotaController::hapus_permanen');
    $subroutes->add('profile',                'AnggotaController::profile');
    $subroutes->add('camera',                 'AnggotaController::camera');
    $subroutes->add('do_upload',              'AnggotaController::do_upload');

    // === AnggotaOnlineController ===
    $subroutes->add('online',                 'AnggotaOnlineController::online');
    $subroutes->add('aktifkan_online',        'AnggotaOnlineController::aktifkan_online');
    $subroutes->add('edit_self',              'AnggotaOnlineController::editSelf');
    $subroutes->add('change_password',        'AnggotaOnlineController::changePassword');
    $subroutes->add('submit_request',         'AnggotaOnlineController::submitRequest');
    $subroutes->add('extend/(:any)',          'AnggotaOnlineController::extend/$1');
    $subroutes->add('extend_loan/(:any)',     'AnggotaOnlineController::extendLoan/$1');

    // === AnggotaImportController ===
    $subroutes->add('import_view',            'AnggotaImportController::import_view');
    $subroutes->add('download-template',        'AnggotaImportController::downloadTemplate');
    $subroutes->add('download-template',        'AnggotaImportController::downloadTemplate');
    $subroutes->add('download-template',        'AnggotaImportController::downloadTemplate');
    $subroutes->add('import',                 'AnggotaImportController::import');

    // === AnggotaPrintController ===
    $subroutes->add('printanggota/(:any)',    'AnggotaPrintController::printanggota/$1');
    $subroutes->add('printkartubelakang/(:any)', 'AnggotaPrintController::printkartubelakang/$1');
    $subroutes->add('multipleprint',          'AnggotaPrintController::multipleprint');
    $subroutes->add('bebaspustaka/(:any)',    'AnggotaPrintController::bebaspustaka/$1');

    $subroutes->add('bebas-pustaka',                   'AnggotaPrintController::bebasPustakaService');
    $subroutes->add('bebas-pustaka/check/(:any)',      'AnggotaPrintController::bebasPustakaCheck/$1');
    $subroutes->add('bebas-pustaka/non-member',        'AnggotaPrintController::bebaspustakaNonMember');
    $subroutes->add('bebas-pustaka/settings',          'AnggotaPrintController::bebasPustakaSettings');
    $subroutes->post('bebas-pustaka/settings/save',    'AnggotaPrintController::bebasPustakaSettingsSave');
    $subroutes->post('bebas-pustaka/settings/delete-kop', 'AnggotaPrintController::bebasPustakaDeleteKop');
    $subroutes->add('bebas-pustaka/log',               'AnggotaPrintController::bebasPustakaLog');
    $subroutes->add('bebas-pustaka/reprint/(:num)',    'AnggotaPrintController::bebasPustakaReprint/$1');
    $subroutes->post('bebas-pustaka/cancel/(:num)',    'AnggotaPrintController::bebasPustakaCancel/$1');
    $subroutes->add('bebas-pustaka/verify/(:any)',     'AnggotaPrintController::bebasPustakaVerify/$1');
    $subroutes->add('uploadBackground',           'AnggotaPrintController::uploadBackground');
    $subroutes->post('sendEmail',                 'AnggotaPrintController::sendEmail');
    $subroutes->post('sendWhatsApp',              'AnggotaPrintController::sendWhatsApp');
});

// -----------------------------------------------------------------------
// KERANJANG (alias)
// -----------------------------------------------------------------------
$routes->group('keranjang-anggota', ['namespace' => 'Anggota\Controllers'], function ($subroutes) {
    $subroutes->add('', 'AnggotaController::keranjang');
});

// -----------------------------------------------------------------------
// API ANGGOTA
// -----------------------------------------------------------------------
$routes->group('api/anggota', ['namespace' => 'Anggota\Controllers\Api'], function ($subroutes) {
    $subroutes->add('',                   'Anggota::index');
    $subroutes->add('detail/(:any)',      'Anggota::detail/$1');
    $subroutes->add('create',             'Anggota::create');
    $subroutes->add('edit/(:any)',        'Anggota::edit/$1');
    $subroutes->add('delete/(:any)',      'Anggota::delete/$1');
    $subroutes->add('hapusall',           'Anggota::hapusall');
    $subroutes->add('cities',             'Anggota::cities');
    $subroutes->add('get_date',           'Anggota::get_date');
    $subroutes->add('datatable',          'Anggota::datatable');
    $subroutes->add('datatable/(:any)',   'Anggota::datatable/$1');
    $subroutes->add('switch/(:any)',      'Anggota::switch/$1');
    $subroutes->add('upload_file',        'Anggota::upload_file');
    $subroutes->add('capture_file',       'Anggota::capture_file');
});