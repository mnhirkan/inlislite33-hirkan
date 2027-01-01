<?php if (!isset($routes)) {
	$routes = \Config\Services::routes(true);
}
$routes->group('laporan-sirkulasi', ['namespace' => 'LaporanSirkulasi\Controllers'], function ($subroutes) {
	$subroutes->add('', 'LaporanSirkulasi::index');
	$subroutes->add('index', 'LaporanSirkulasi::index');
	$subroutes->add('export', 'LaporanSirkulasi::export');
	$subroutes->add('export_pdf', 'LaporanSirkulasi::exportPdf');
	$subroutes->add('preview', 'LaporanSirkulasi::preview');

	// Report APIs
	$subroutes->add('api/buku-sering-dipinjam', 'LaporanSirkulasi::apiBukuSeringDipinjam');
	$subroutes->add('api/anggota-aktif-berkunjung', 'LaporanSirkulasi::apiAnggotaAktifBerkunjung');
	$subroutes->add('api/anggota-aktif-pinjam', 'LaporanSirkulasi::apiAnggotaAktifPinjam');
	$subroutes->add('api/petugas-list', 'LaporanSirkulasi::apiPetugasList');
	$subroutes->add('export-buku', 'LaporanSirkulasi::exportBukuSeringDipinjam');
	$subroutes->add('export-buku-pdf', 'LaporanSirkulasi::exportBukuSeringDipinjamPdf');
	$subroutes->add('export-anggota-berkunjung', 'LaporanSirkulasi::exportAnggotaBerkunjung');
	$subroutes->add('export-anggota-berkunjung-pdf', 'LaporanSirkulasi::exportAnggotaBerkunjungPdf');
	$subroutes->add('export-anggota-pinjam', 'LaporanSirkulasi::exportAnggotaPinjam');
	$subroutes->add('export-anggota-pinjam-pdf', 'LaporanSirkulasi::exportAnggotaPinjamPdf');
});

$routes->group('api/laporan-sirkulasi', ['namespace' => 'LaporanSirkulasi\Controllers\Api'], function ($subroutes) {//crud
	$subroutes->add('', 'LaporanSirkulasi::index');
	$subroutes->add('index', 'LaporanSirkulasi::index');

	//custom
	$subroutes->add('visitor_datatable', 'LaporanSirkulasi::visitor_datatable');
	$subroutes->add('visitor_datatable/(:any)/(:any)', 'LaporanSirkulasi::visitor_datatable/$1/$2');
	$subroutes->add('member_datatable', 'LaporanSirkulasi::member_datatable');
	$subroutes->add('member_datatable/(:any)', 'LaporanSirkulasi::member_datatable/$1');
});
