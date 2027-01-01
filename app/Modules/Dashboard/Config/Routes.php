<?php if (!isset($routes)) {
	$routes = \Config\Services::routes(true);
}
$routes->group('dashboard', ['namespace' => 'Dashboard\Controllers'], function ($subroutes) {
	$subroutes->add('', 'Dashboard::index');
	$subroutes->add('index', 'Dashboard::index');
	$subroutes->post('kirimlaporan', 'Dashboard::kirimlaporan');
});

// Area mandiri anggota (7 menu utama)
$routes->group('member', ['namespace' => 'Dashboard\Controllers'], function ($subroutes) {
	$subroutes->add('', 'Dashboard::index');
	$subroutes->add('dashboard', 'Dashboard::index');
	$subroutes->add('riwayat', 'MemberArea::riwayat');
	$subroutes->add('pelanggaran', 'MemberArea::pelanggaran');
	$subroutes->add('wishlist', 'MemberArea::wishlist');
	$subroutes->add('partisipasi', 'MemberArea::partisipasi');
	$subroutes->post('partisipasi/usulan', 'MemberArea::simpanUsulan');
	$subroutes->post('partisipasi/sumbang', 'MemberArea::simpanSumbangan');
	$subroutes->add('pencarian', 'MemberArea::pencarian');
	$subroutes->get('quick-search', 'MemberArea::quickSearch');
	$subroutes->add('reservasi', 'MemberArea::reservasi');
	$subroutes->post('pesan-buku', 'MemberArea::pesanBuku');
	$subroutes->post('reservasi/batal/(:num)', 'MemberArea::batalPesanan/$1');
	$subroutes->add('notifikasi', 'MemberArea::notifikasi');
	$subroutes->post('notifikasi/baca', 'MemberArea::notifikasiBaca');
	$subroutes->get('buku/(:num)', 'MemberArea::bukuDetail/$1');
});
