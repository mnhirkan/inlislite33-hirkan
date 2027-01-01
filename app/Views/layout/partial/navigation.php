<?php
$menuData = [];
$uriService = service('uri');
$segment1 = $uriService->getSegment(1);
$segment2 = '';

if ($uriService->getTotalSegments() >= 2) {
	$segment2 = $uriService->getSegment(2);
}

$menuData[] = get_menu_item("Navigasi", "", false, "", "heading");
$menuData[] = get_menu_item("Dashboard", "dashboard", in_array($segment1, ['', 'dashboard']), "pe-7s-home");
$laporan = [
	"title" => "Laporan",
	"icon" => "pe-7s-graph2",
	"url" => "#",
	"active" => in_array($segment1, ['laporan-anggota']),
	"subMenu" => [
		get_menu_item("Laporan Anggota", "laporan-anggota", in_array($segment1, ['laporan-anggota']), "pe-7s-angle-right-circle"),
	],
];
$menuData[] = $laporan;

// $menuData[] = get_menu_item("Koleksi", "", false, "", "heading");
$koleksi = [
	"title" => "Katalog",
	"icon" => "pe-7s-notebook",
	"url" => "#",
	"active" => in_array($segment1, ['katalog']),
	"subMenu" => [
		get_menu_item("Daftar Katalog", "katalog/index", in_array($segment1, ['katalog'])),
		get_menu_item("Karantina Katalog", "katalog/karantina", in_array($segment1, ['katalog']) && in_array($segment2, ['karantina'])),
	],
];

$menuData[] = $koleksi;

$eksemplar = [
	"title" => "Eksemplar",
	"icon" => "pe-7s-albums",
	"url" => "#",
	"active" => in_array($segment1, ['eksemplar']),
	"subMenu" => [
		get_menu_item("Daftar Eksemplar", "eksemplar/index", in_array($segment1, ['eksemplar'])),
		get_menu_item("Karantina Eksemplar", "eksemplar/karantina", in_array($segment1, ['eksemplar']) && in_array($segment2, ['karantina'])),
		get_menu_item("Keranjang Eksemplar", "eksemplar/keranjang", in_array($segment2, ['keranjang'])),
	],
];

$menuData[] = $eksemplar;

$menuData[] = get_menu_item("Artikel", "artikel", in_array($segment1, ['', 'artikel']), "pe-7s-news-paper");

$menuData[] = [
	"title" => "Sirkulasi",
	"icon" => "pe-7s-refresh-2",
	"url" => "#",
	"active" => in_array($segment1, ['sirkulasi-peminjaman', 'sirkulasi-pengembalian', 'sirkulasi-perpanjangan', 'sirkulasi-pelanggaran']),
	"subMenu" => [
		get_menu_item("Peminjaman", "sirkulasi-peminjaman", in_array($segment1, ['sirkulasi-peminjaman'])),
		get_menu_item("Pengembalian", "sirkulasi-pengembalian", in_array($segment1, ['sirkulasi-pengembalian'])),
		get_menu_item("Perpanjangan", "sirkulasi-perpanjangan", in_array($segment1, ['sirkulasi-perpanjangan'])),
		get_menu_item("Pelanggaran", "sirkulasi-pelanggaran", in_array($segment1, ['sirkulasi-pelanggaran'])),
	],
];

$menuData[] = [
	"title" => "Keanggotaan",
	"icon" => "pe-7s-users",
	"url" => "#",
	"active" => in_array($segment1, ['anggota']),
	"subMenu" => [
		get_menu_item("Daftar Anggota", "anggota/index", in_array($segment1, ['anggota'])),
		get_menu_item("Keranjang Anggota", "anggota/keranjang", in_array($segment2, ['keranjang'])),
		get_menu_item("Sumbangan", "sumbangan", in_array($segment1, ['sumbangan']), "pe-7s-wallet"),
	],
];

$menuData[] = get_menu_item("Buku Tamu", "bukutamu", in_array($segment1, ['bukutamu']), "pe-7s-note");
$menuData[] = get_menu_item("Baca Ditempat", "baca-ditempat", in_array($segment1, ['baca-ditempat']), "pe-7s-study");
$menuData[] = get_menu_item("Survei Pemustaka", "surveipemustaka", in_array($segment1, ['surveipemustaka']), "pe-7s-graph2");

$menuData[] = [
	"title" => "PENGATURAN",
	"icon" => "pe-7s-config",
	"url" => "#",
	"active" => in_array($segment1, ['master-kategori-koleksi', 'master-sumber-koleksi', 'master-tag', 'master-referensi', 'master-kata-sandang', 'master-jenis-bahan-pustaka', 'master-format-kartu', 'master-detail-katalog', 'master-penyedia-katalog', 'master-form-entri', 'kartuanggota', 'master-redaksi-keanggotaan', 'master-jenis-anggota', 'jenis-identitas', 'jenis-pekerjaan', 'jenis-pendidikan', 'master-jenis-akses', 'master-jenis-bahan', 'jenis-denda', 'jenis-pelanggaran', 'peraturan-peminjaman-hari', 'peraturan-peminjaman-tanggal', 'master-nama-perpustakaan']),
	"subMenu" => [
		get_menu_item("Kategori Koleksi", "master-kategori-koleksi", in_array($segment1, ['master-kategori-koleksi'])),
		get_menu_item("Sumber Koleksi", "master-sumber-koleksi", in_array($segment1, ['master-sumber-koleksi'])),
		get_menu_item("Tag", "master-tag", in_array($segment1, ['master-tag'])),
		get_menu_item("Referensi", "master-referensi", in_array($segment1, ['master-referensi'])),
		get_menu_item("Kata Sandang", "master-kata-sandang", in_array($segment1, ['master-kata-sandang'])),
		get_menu_item("Jenis Bahan Pustaka", "master-jenis-bahan-pustaka", in_array($segment1, ['master-jenis-bahan-pustaka'])),
		get_menu_item("Format Kartu", "master-format-kartu", in_array($segment1, ['master-format-kartu'])),
		get_menu_item("Pengaturan Detail Katalog", "master-detail-katalog", in_array($segment1, ['master-detail-katalog'])),
		get_menu_item("Penyedia Katalog", "master-penyedia-katalog", in_array($segment1, ['master-penyedia-katalog'])),
		get_menu_item("Form Entri", "master-form-entri", in_array($segment1, ['master-form-entri'])),
		get_menu_item("Kartu Anggota", "kartuanggota", in_array($segment1, ['kartuanggota'])),
		get_menu_item("Redaksi Keanggotaan", "master-redaksi-keanggotaan", in_array($segment1, ['master-redaksi-keanggotaan'])),
		get_menu_item("Jenis Anggota", "master-jenis-anggota", in_array($segment1, ['master-jenis-anggota'])),
		get_menu_item("Jenis Identitas", "jenis-identitas", in_array($segment1, ['jenis-identitas'])),
		get_menu_item("Pekerjaan", "jenis-pekerjaan", in_array($segment1, ['jenis-pekerjaan'])),
		get_menu_item("Pendidikan", "jenis-pendidikan", in_array($segment1, ['jenis-pendidikan'])),
		get_menu_item("Jenis Akses", "master-jenis-akses", in_array($segment1, ['master-jenis-akses'])),
		get_menu_item("Jenis Bahan", "master-jenis-bahan", in_array($segment1, ['master-jenis-bahan'])),
		get_menu_item("Jenis Denda", "jenis-denda", in_array($segment1, ['jenis-denda'])),
		get_menu_item("Jenis Pelanggaran", "jenis-pelanggaran", in_array($segment1, ['jenis-pelanggaran'])),
		get_menu_item("Peminjaman Hari", "peraturan-peminjaman-hari", in_array($segment1, ['peraturan-peminjaman-hari'])),
		get_menu_item("Peminjaman Tanggal", "peraturan-peminjaman-tanggal", in_array($segment1, ['peraturan-peminjaman-tanggal'])),
		get_menu_item("Nama Perpustakaan", "master-nama-perpustakaan", in_array($segment1, ['master-nama-perpustakaan'])),
	],
];
$menuData[] = [
	"title" => "Otorisasi",
	"icon" => "pe-7s-users",
	"url" => "#",
	"active" => in_array($segment1, ['user', 'group', 'permission']),
	"subMenu" => [
		get_menu_item("User", "user", in_array($segment1, ['user'])),
		get_menu_item("Group", "group", in_array($segment1, ['group'])),
		get_menu_item("Permission", "permission", in_array($segment1, ['permission'])),
	],
];
$menuData[] = [
	"title" => "Sistem",
	"icon" => "pe-7s-config",
	"url" => "#",
	"active" => in_array($segment1, ['parameter', 'menu', 'reference', 'master-mitra-perpustakaan']),
	"subMenu" => [
		get_menu_item("Paremeter", "parameter", in_array($segment1, ['parameter'])),
		get_menu_item("Menu", "menu", in_array($segment1, ['menu'])),
		get_menu_item("Referensi", "reference", in_array($segment1, ['reference'])),
		get_menu_item("Mitra Perpustakaan", "master-mitra-perpustakaan", in_array($segment1, ['master-mitra-perpustakaan'])),
	],
];
