<?php

namespace Config;

$routes = service('routes');

// ===== AUTH =====
// login & refresh terbuka (belum ada token); me & logout wajib ber-token.
$routes->group('api/mobile/auth', ['namespace' => 'ApiMobile\Controllers'], function ($routes) {
    $routes->post('login', 'Auth::login');
    $routes->post('refresh', 'Auth::refresh');
});

$routes->group('api/mobile/auth', ['namespace' => 'ApiMobile\Controllers', 'filter' => 'jwt'], function ($routes) {
    $routes->get('me', 'Auth::me');
    $routes->post('logout', 'Auth::logout');
});

// Check-in tamu tanpa akun petugas, dipakai halaman QR ruang (public/guest.php).
$routes->post(
    'api/mobile/guest-book/public-checkin',
    'GuestBook::publicCheckin',
    ['namespace' => 'ApiMobile\Controllers']
);

// ===== SEMUA ENDPOINT LAIN DI JAGA JWT =====
$routes->group('api/mobile', ['namespace' => 'ApiMobile\Controllers', 'filter' => 'jwt'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/history', 'Dashboard::history');
    $routes->get('dashboard/report', 'Dashboard::report');

    // Reference
    $routes->post('reference/global-search', 'Reference::globalSearch');
    $routes->get('reference/global-search', 'Reference::globalSearch');
    $routes->post('reference/catalog-search', 'Reference::catalogSearch');
    $routes->post('reference/member-search', 'Reference::memberSearch');
    $routes->get('reference/(:any)', 'Reference::index/$1');

    // Member - route spesifik sebelum catch-all
    $routes->get('member/number-setting', 'Member::numberSetting');
    $routes->post('member/register', 'Member::register');
    $routes->post('member/ocr-identity', 'Member::ocrIdentity');
    $routes->post('member/(:segment)/photo', 'Member::uploadPhoto/$1');
    $routes->get('member/latest', 'Member::latest');
        $routes->get('member/(:any)/history', 'Member::history/$1');
    // Member status updates & bebas pustaka
    $routes->post('member/bebas-pustaka', 'Member::issueBebasPustaka');
    $routes->post('member/(:segment)/bebas-pustaka', 'Member::issueBebasPustaka/$1');
    $routes->post('member/update-status', 'Member::updateStatus');
    $routes->put('member/update-status', 'Member::updateStatus');
    $routes->post('member/(:segment)/status', 'Member::updateStatus/$1');
    $routes->put('member/(:segment)/status', 'Member::updateStatus/$1');
    $routes->get('member/(:any)', 'Member::lookup/$1');
    $routes->put('member/(:any)', 'Member::update/$1');

    // Borrowing
    $routes->post('borrowing/validate-member', 'Borrowing::validateMember');
    $routes->post('borrowing/search-collections', 'Borrowing::searchCollections');
    $routes->post('borrowing/validate-collection', 'Borrowing::validateCollection');
    $routes->post('borrowing/process', 'Borrowing::process');
    $routes->post('borrowing/renewal', 'Borrowing::renewal');
    $routes->post('borrowing/reset-status', 'Borrowing::resetStatus');
    $routes->get('borrowing/overdue', 'Borrowing::overdueList');
    $routes->post('borrowing/send-reminder-email', 'Borrowing::sendReminderEmail');
    $routes->post('borrowing/send-reminder-bulk', 'Borrowing::sendReminderBulk');
    $routes->post('borrowing/mark-reminded', 'Borrowing::markReminded');
    $routes->post('borrowing/send-receipt-email', 'Borrowing::sendReceiptEmail');

    // Return
    $routes->post('return/check', 'Borrowing::returnCheck');
    $routes->post('return/process', 'Borrowing::returnProcess');
    $routes->get('return/violation-types', 'Borrowing::returnViolationTypes');
    $routes->get('return/fine-types', 'Borrowing::returnFineTypes');

    // Catalog - route spesifik sebelum catch-all
    $routes->post('catalog/isbn-lookup', 'Catalog::isbnLookup');
    $routes->post('catalog/ai-suggest', 'Catalog::aiSuggest');
    $routes->post('catalog/ocr-kdt', 'Catalog::ocrKdt');
    $routes->post('catalog/store', 'Catalog::store');
    $routes->get('catalog/search', 'Catalog::search');
    $routes->get('catalog/latest', 'Catalog::latest');
    $routes->get('catalog/worksheets', 'Catalog::worksheets');
    $routes->post('catalog/(:any)/collection', 'Catalog::addCollection/$1');
    $routes->post('catalog/(:any)/cover', 'Catalog::uploadCover/$1');
    $routes->put('catalog/(:any)', 'Catalog::update/$1');
    $routes->get('catalog/(:any)', 'Catalog::detail/$1');

    // Collection
    $routes->put('collection/(:any)', 'Catalog::collectionUpdate/$1');
    $routes->get('collection/(:any)', 'Catalog::collectionDetail/$1');

    // Pesanan Buku / Booking (3 status)
    $routes->get('booking/summary', 'Booking::summary');
    $routes->get('booking', 'Booking::index');
    $routes->get('booking/(:num)/collections', 'Booking::collections/$1');
    $routes->post('booking/(:num)/siap', 'Booking::siap/$1');
    $routes->post('booking/(:num)/batal', 'Booking::batal/$1');
    $routes->post('booking/(:num)/convert-loan', 'Booking::convertLoan/$1');

    // Baca di Tempat (Read On Spot)
    $routes->get('read-on-spot/today', 'ReadOnSpot::today');
    $routes->post('read-on-spot/record', 'ReadOnSpot::record');
    $routes->post('read-on-spot/(:num)/cancel', 'ReadOnSpot::delete/$1');

    // Stock Opname (sinkron dengan modul web stockopname/stockopnamedetail)
    $routes->get('stockopname/sessions', 'OpnameWeb::sessions');
    $routes->post('stockopname/session', 'OpnameWeb::create');
    $routes->post('stockopname/session/(:num)/scan', 'OpnameWeb::scan/$1');
    $routes->post('stockopname/session/(:num)/sync', 'OpnameWeb::sync/$1');
    $routes->post('stockopname/session/(:num)/finish', 'OpnameWeb::finish/$1');
    $routes->get('stockopname/session/(:num)/items', 'OpnameWeb::items/$1');
    $routes->get('stockopname/session/(:num)/progress', 'OpnameWeb::progress/$1');
    $routes->post('stockopname/detail/(:num)/status', 'OpnameWeb::updateDetailStatus/$1');

    // Stock Opname (sesi + sinkronisasi)
    $routes->get('opname/sessions', 'Opname::sessions');
    $routes->post('opname/session', 'Opname::create');
    $routes->post('opname/session/(:num)/sync', 'Opname::sync/$1');
    $routes->post('opname/session/(:num)/finish', 'Opname::finish/$1');

    // Notification Center petugas
    $routes->get('notifications', 'Notification::index');
    $routes->post('notifications/read-all', 'Notification::readAll');
    $routes->post('notifications/(:num)/read', 'Notification::read/$1');

    // Guest book (dilayani petugas)
    $routes->post('guest-book/checkin', 'GuestBook::checkin');
    $routes->post('guest-book/checkout', 'GuestBook::checkout');
    $routes->get('guest-book/today', 'GuestBook::today');
    $routes->get('guest-book/rooms', 'GuestBook::rooms');
});
