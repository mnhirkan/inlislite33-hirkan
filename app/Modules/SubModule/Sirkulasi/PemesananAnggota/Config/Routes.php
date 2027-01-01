<?php if (!isset($routes)) {
	$routes = \Config\Services::routes(true);
}
$routes->group('pemesanan-anggota', ['namespace' => 'PemesananAnggota\Controllers'], function ($subroutes) {
	$subroutes->get('', 'PemesananAnggota::index');
	$subroutes->get('index', 'PemesananAnggota::index');
	$subroutes->get('koleksi/(:num)', 'PemesananAnggota::koleksi/$1');
	$subroutes->post('siapkan/(:num)', 'PemesananAnggota::siapkan/$1');
	$subroutes->post('batalkan/(:num)', 'PemesananAnggota::batalkan/$1');
	$subroutes->get('proses/(:num)', 'PemesananAnggota::proses/$1');
});
