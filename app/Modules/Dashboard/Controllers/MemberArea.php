<?php

namespace Dashboard\Controllers;

/**
 * Area mandiri anggota:
 *  - /member/riwayat        (Peminjaman Aktif + Riwayat Peminjaman + Reservasi)
 *  - /member/pelanggaran    (Denda & Pelanggaran)
 *  - /member/wishlist       (Koleksi tersimpan / bookmark)
 *  - /member/partisipasi    (Usulan Koleksi + Sumbang Buku)
 */
class MemberArea extends \Base\Controllers\BaseController
{
	public function __construct()
	{
		helper('app');
		helper('anggota');
		helper('member_qr');
		helper('pemesanan');
	}

	/**
	 * Pastikan hanya anggota yang login yang bisa masuk.
	 */
	private function guard()
	{
		if (! user()) {
			return redirect()->to(site_url('login'));
		}
		if (! is_member('anggota')) {
			return redirect()->to(site_url('dashboard'));
		}
		return null;
	}

	/**
	 * Data dasar untuk seluruh halaman area anggota.
	 */
	private function context(string $title): array
	{
		$currentUser = user();
		$member_no   = $currentUser->username;
		$member      = get_member($member_no);
		$jenis       = $member ? get_member_type($member->JenisAnggota_id) : null;

		$aktif       = $member ? get_peminjaman_aktif($member->ID) : [];
		$riwayat     = $member ? get_peminjaman_riwayat($member->ID) : [];
		$pelanggaran = $member ? get_pelanggaran($member->ID) : [];
		$reservasi   = $member ? get_reservasi($member->MemberNo) : [];
		$usulan      = $member ? get_usulan($member->ID) : [];
		$sumbangan   = $member ? get_sumbangan($member->ID) : [];
		$notifikasi  = $member ? pemesanan_notifications($member->MemberNo, false, 30) : [];
		$notif_badge = $member ? pemesanan_notif_unread($member->MemberNo) : 0;

		$max_pinjam = (int) ($jenis->MaxPinjamKoleksi ?? 0);
		$total_denda = 0.0;
		$total_dibayar = 0.0;
		foreach ($pelanggaran as $row) {
			$denda = (float) ($row->JumlahDenda ?? 0);
			$total_denda += $denda;
			if (in_array((string) ($row->Paid ?? ''), ['1', "\x01"], true)) {
				$total_dibayar += $denda;
			}
		}

		$status_keanggotaan = 'Aktif';
		if ($member && ! empty($member->EndDate) && strtotime($member->EndDate) < strtotime(date('Y-m-d'))) {
			$status_keanggotaan = 'Kedaluwarsa';
		}

		$anggota = (object) [
			'nama_lengkap' => $member->Fullname ?? trim(($currentUser->first_name ?? '') . ' ' . ($currentUser->last_name ?? '')),
			'no_anggota'   => $member->MemberNo ?? $member_no,
			'tipe_anggota' => $jenis->jenisanggota ?? '-',
			'tgl_daftar'   => $member->RegisterDate ?? null,
			'tgl_expired'  => $member->EndDate ?? null,
			'maks_pinjam'  => $max_pinjam,
			'status'       => $status_keanggotaan,
		];

		// Sampul & pengarang untuk daftar peminjaman aktif
		$koleksi_ids = [];
		foreach ($aktif as $row) {
			if (! empty($row->Collection_id)) {
				$koleksi_ids[] = $row->Collection_id;
			}
		}

		$meta_map = [];
		if ($koleksi_ids) {
			$koleksiModel = new \Peminjaman\Models\CollectionModel();
			$meta_rows = $koleksiModel
				->select('collections.ID AS collection_id, catalogs.Author AS author, catalogs.CoverURL AS cover')
				->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'left')
				->whereIn('collections.ID', array_unique($koleksi_ids))
				->findAll();
			foreach ($meta_rows as $meta) {
				$meta_map[$meta->collection_id] = $meta;
			}
		}

		$daftar_peminjaman_aktif = [];
		foreach ($aktif as $row) {
			$meta       = $meta_map[$row->Collection_id] ?? null;
			$cover_file = trim((string) ($meta->cover ?? ''));
			$pengarang  = trim((string) ($meta->author ?? ''));

			$daftar_peminjaman_aktif[] = (object) [
				'peminjaman_id' => $row->ID,
				'judul_buku'    => $row->title ?? '-',
				'pengarang'     => $pengarang !== '' ? $pengarang : ($row->publisher ?? '-'),
				'cover'         => $cover_file,
				'cover_url'     => $cover_file !== '' ? base_url('uploads/katalog/' . $cover_file) : base_url('assets/img/default-cover.webp'),
				'tgl_kembali'   => $row->DueDate ?? null,
				'barcode_no'    => $row->barcode_no ?? '-',
			];
		}

		$db          = db_connect();
		$row_logo    = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
		$row_nama    = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow();
		$row_alamat  = $db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow();

		return [
			'title'                    => $title,
			'user'                     => $currentUser,
			'member'                   => $member,
			'member_id'                => (int) ($member->ID ?? 0),
			'member_no'                => (string) ($member->MemberNo ?? $member_no),
			'anggota'                  => $anggota,
			'jenis_anggota'            => $jenis,
			'logo'                     => $row_logo->Value ?? '',
			'nama_perpustakaan'        => $row_nama->Value ?? 'Perpustakaan',
			'alamat_perpustakaan'      => $row_alamat->Value ?? '',
			'peminjaman_aktif'         => count($aktif),
			'sisa_kuota'               => max(0, $max_pinjam - count($aktif)),
			'total_riwayat'            => count($riwayat),
			'total_denda'              => $total_denda,
			'total_dibayar'            => $total_dibayar,
			'total_pelanggaran'        => count($pelanggaran),
			'pelanggaran_badge'        => count($pelanggaran),
			'daftar_peminjaman_aktif'  => $daftar_peminjaman_aktif,
			'riwayat_rows'             => $riwayat,
			'reservasi_rows'           => $reservasi,
			'pelanggaran_rows'         => $pelanggaran,
			'usulan_rows'              => $usulan,
			'sumbangan_rows'           => $sumbangan,
			'notifikasi_rows'          => $notifikasi,
			'notif_badge'              => $notif_badge,
		];
	}

	private function render(string $view, array $data = [])
	{
		$data = array_merge($this->data, $data);
		echo view('Dashboard\\Views\\' . $view, $data);
	}

	// ----------------------------------------------------------------
	// RIWAYAT (gabungan: dipinjam, riwayat, reservasi)
	// ----------------------------------------------------------------
	public function riwayat()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_riwayat', $this->context('Riwayat'));
	}

	// ----------------------------------------------------------------
	// PELANGGARAN
	// ----------------------------------------------------------------
	public function pelanggaran()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_pelanggaran', $this->context('Pelanggaran'));
	}

	// ----------------------------------------------------------------
	// WISHLIST (disimpan di browser)
	// ----------------------------------------------------------------
	public function wishlist()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_wishlist', $this->context('Wishlist'));
	}

	// ----------------------------------------------------------------
	// PARTISIPASI ANGGOTA (usulan koleksi + sumbangan)
	// ----------------------------------------------------------------
	public function partisipasi()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_partisipasi', $this->context('Partisipasi Anggota'));
	}

	public function simpanUsulan()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$judul    = trim((string) $this->request->getPost('judul'));
		$pengarang = trim((string) $this->request->getPost('pengarang'));
		$penerbit = trim((string) $this->request->getPost('penerbit'));
		$alasan   = trim((string) $this->request->getPost('alasan'));

		if ($judul === '' || mb_strlen($judul) < 3) {
			set_message('toastr_msg', 'Judul buku wajib diisi (minimal 3 karakter)');
			set_message('toastr_type', 'error');
			return redirect()->to(site_url('member/partisipasi'));
		}

		$db = db_connect('data');
		$db->table('requestcatalog')->insert([
			'Type'        => 'Buku',
			'Title'       => mb_substr($judul, 0, 255),
			'Author'      => mb_substr($pengarang, 0, 255),
			'Publisher'   => mb_substr($penerbit, 0, 50),
			'Comments'    => mb_substr($alasan, 0, 65000),
			'MemberID'    => (int) $this->member_id(),
			'DateRequest' => date('Y-m-d H:i:s'),
			'Status'      => 'Menunggu',
			'CreateDate'  => date('Y-m-d H:i:s'),
			'active'      => 1,
		]);

		set_message('toastr_msg', 'Usulan koleksi berhasil dikirim dan sedang menunggu persetujuan');
		set_message('toastr_type', 'success');
		return redirect()->to(site_url('member/partisipasi'));
	}

	// ----------------------------------------------------------------
	// PENCARIAN BUKU (halaman lengkap — cara kerja mirip pencarian cepat)
	// ----------------------------------------------------------------
	public function pencarian()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_pencarian', $this->context('Pencarian Buku'));
	}

	public function simpanSumbangan()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$jumlah    = (int) $this->request->getPost('jumlah');
		$keterangan = mb_substr(trim((string) $this->request->getPost('keterangan')), 0, 45);

		if ($jumlah < 1) {
			set_message('toastr_msg', 'Jumlah buku minimal 1');
			set_message('toastr_type', 'error');
			return redirect()->to(site_url('member/partisipasi'));
		}

		$db = db_connect('data');
		$db->table('sumbangan')->insert([
			'Member_id'    => (int) $this->member_id(),
			'Jumlah'       => $jumlah,
			'Keterangan'   => $keterangan,
			'CreateBy'     => (int) user_id(),
			'CreateDate'   => date('Y-m-d H:i:s'),
			'CreateTerminal' => $this->request->getIPAddress(),
			'active'       => 1,
		]);

		set_message('toastr_msg', 'Terima kasih, niat sumbangan buku Anda telah tercatat');
		set_message('toastr_type', 'success');
		return redirect()->to(site_url('member/partisipasi'));
	}

	// ----------------------------------------------------------------
	// PENCARIAN CEPAT (Quick Search Dropdown di header)
	// Mengembalikan maksimal 5 katalog + status ketersediaan sebagai JSON.
	// ----------------------------------------------------------------
	public function quickSearch()
	{
		$q = trim((string) $this->request->getGet('q'));
		if (mb_strlen($q) < 3) {
			return $this->response->setJSON(['query' => $q, 'total' => 0, 'results' => []]);
		}
		$q     = mb_substr($q, 0, 80);
		$db    = db_connect('data');
		$limit = min(30, max(1, (int) ($this->request->getGet('limit') ?: 4)));
		$rows  = [];

		$term = $this->fulltextTerm($q);
		if ($term !== '') {
			try {
				$rows = $db->query(
					"SELECT ID, Title, Author, Publisher, PublishYear, CoverURL
					 FROM catalogs
					 WHERE MATCH(Title, Author, Subject, Publisher) AGAINST (? IN BOOLEAN MODE)
					 ORDER BY CreateDate DESC
					 LIMIT " . $limit,
					[$term]
				)->getResultArray();
			} catch (\Throwable $e) {
				$rows = [];
			}
		}

		if (empty($rows)) {
			$rows = $db->table('catalogs')
				->select('ID, Title, Author, Publisher, PublishYear, CoverURL')
				->groupStart()
					->like('Title', $q)
					->orLike('Author', $q)
					->orLike('Publisher', $q)
				->groupEnd()
				->orderBy('CreateDate', 'DESC')
				->limit($limit)
				->get()->getResultArray();
		}

		$avail = [];
		$ids   = array_map('intval', array_column($rows, 'ID'));
		if ($ids) {
			$availRows = $db->table('collections')
				->select('Catalog_id, COUNT(*) AS tersedia', false)
				->whereIn('Catalog_id', $ids)
				->where('Status_id', 1)
				->where('active', 1)
				->groupBy('Catalog_id')
				->get()->getResultArray();
			foreach ($availRows as $row) {
				$avail[(int) $row['Catalog_id']] = (int) $row['tersedia'];
			}
		}

		$results = [];
		foreach ($rows as $row) {
			$id        = (int) ($row['ID'] ?? 0);
			$cover     = trim((string) ($row['CoverURL'] ?? ''));
			$results[] = [
				'id'         => $id,
				'title'      => (string) ($row['Title'] ?? 'Tanpa Judul'),
				'author'     => trim((string) ($row['Author'] ?? '')),
				'publisher'  => trim((string) ($row['Publisher'] ?? '')),
				'year'       => trim((string) ($row['PublishYear'] ?? '')),
				'cover_url'  => $cover !== '' ? base_url('uploads/katalog/' . $cover) : '',
				'detail_url' => site_url('member/buku/' . $id),
				'available'  => (int) ($avail[$id] ?? 0),
			];
		}

		return $this->response->setJSON([
			'query'   => $q,
			'total'   => count($results),
			'results' => $results,
		]);
	}

	// ----------------------------------------------------------------
	// DETAIL BUKU (dibuka dari hasil pencarian cepat — tetap di area member)
	// ----------------------------------------------------------------
	public function bukuDetail($id = null)
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$id   = (int) $id;
		$db   = db_connect('data');
		$katalogModel = new \Katalog\Models\KatalogModel();

		$catalog = $katalogModel->asArray()->find($id);
		if (! $catalog) {
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		}

		$EksemplarModel = new \Eksemplar\Models\EksemplarModel();

		$roweksemplar = $EksemplarModel
			->select('collections.NomorBarcode, collections.CallNumber, collectionrules.Name as RuleName, locations.Name as LocationName, collectionstatus.Name as StatusName')
			->join('collectionrules', 'collectionrules.id = collections.Rule_id', 'left')
			->join('locations', 'locations.id = collections.Location_id', 'left')
			->join('collectionstatus', 'collectionstatus.id = collections.Status_id', 'left')
			->where('collections.catalog_id', $id)
			->where('collections.ISDRM', 0)
			->findAll();

		$roweksemplar_drm = $EksemplarModel
			->select('collections.ID as CollectionID, collections.NomorBarcode, collections.CallNumber, collections.Status_id, collectionrules.Name as RuleName, locations.Name as LocationName, collectionstatus.Name as StatusName')
			->join('collectionrules', 'collectionrules.id = collections.Rule_id', 'left')
			->join('locations', 'locations.id = collections.Location_id', 'left')
			->join('collectionstatus', 'collectionstatus.id = collections.Status_id', 'left')
			->where('collections.catalog_id', $id)
			->where('collections.ISDRM', 1)
			->findAll();

		$member_active_loan_collections = [];
		try {
			$member = get_member(user()->username);
			if ($member && ! empty($roweksemplar_drm)) {
				$collection_ids = array_column((array) $roweksemplar_drm, 'CollectionID');
				$active_loans = $db->table('collectionloanitems')
					->whereIn('Collection_id', $collection_ids)
					->where('member_id', $member->ID)
					->where('LoanStatus', 'Loan')
					->where('DueDate >=', date('Y-m-d H:i:s'))
					->get()
					->getResult();
				$member_active_loan_collections = array_column($active_loans, 'Collection_id');
			}
		} catch (\Throwable $e) {
		}

		$member_pesanan = null;
		try {
			$memberRow = get_member(user()->username);
			if ($memberRow) {
				$member_pesanan = $db->table('bookinglogs')
					->where('memberId', $memberRow->MemberNo)
					->where('catalogId', $id)
					->whereIn('bookingStatus', ['Proses', 'Siap diambil'])
					->orderBy('ID', 'DESC')
					->get(1)->getRow();
			}
		} catch (\Throwable $e) {
		}

		$data                            = $this->context('Detail Buku');
		$data['catalog']                 = $catalog;
		$data['roweksemplar']            = $roweksemplar;
		$data['roweksemplar_drm']        = $roweksemplar_drm;
		$data['member_active_loan_collections'] = $member_active_loan_collections;
		$data['member_pesanan'] = $member_pesanan;

		$this->render('member_buku_detail', $data);
	}

	// ----------------------------------------------------------------
	// PEMESANAN BUKU (Pesan Buku) & NOTIFIKASI
	// ----------------------------------------------------------------
	public function reservasi()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}
		$this->render('member_reservasi', $this->context('Pesanan Saya'));
	}

	public function pesanBuku()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$catalogId = (int) $this->request->getPost('catalog_id');
		$pickup    = (string) ($this->request->getPost('pickup_type') ?: 'ambil_sendiri');
		$member    = get_member(user()->username);

		if (! $member) {
			set_message('toastr_msg', 'Data anggota tidak ditemukan.');
			set_message('toastr_type', 'error');
			return redirect()->to(site_url('member/reservasi'));
		}

		$hasil = pemesanan_create($member->MemberNo, $catalogId, $pickup);

		set_message('toastr_msg', $hasil['message'] ?? 'Terjadi kesalahan.');
		set_message('toastr_type', ! empty($hasil['success']) ? 'success' : 'error');

		return redirect()->to(site_url('member/reservasi'));
	}

	public function batalPesanan($id = 0)
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$member = get_member(user()->username);
		$hasil  = $member
			? pemesanan_batal_oleh_member((int) $id, $member->MemberNo)
			: ['success' => false, 'message' => 'Data anggota tidak ditemukan.'];

		set_message('toastr_msg', $hasil['message'] ?? 'Terjadi kesalahan.');
		set_message('toastr_type', ! empty($hasil['success']) ? 'success' : 'error');

		return redirect()->to(site_url('member/reservasi'));
	}

	public function notifikasi()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$member = get_member(user()->username);
		if ($member) {
			pemesanan_notif_read_all($member->MemberNo);
		}

		$this->render('member_notifikasi', $this->context('Notifikasi'));
	}

	public function notifikasiBaca()
	{
		if ($guard = $this->guard()) {
			return $guard;
		}

		$member = get_member(user()->username);
		if ($member) {
			pemesanan_notif_read_all($member->MemberNo);
		}

		return $this->response->setJSON(['success' => true]);
	}


	/**
	 * Ubah kata kunci menjadi term FULLTEXT Boolean Mode (+kata*).
	 * Input sudah dibatasi 80 karakter; operator Boolean dibuang.
	 */
	private function fulltextTerm(string $q): string
	{
		$q     = preg_replace('/[+\-<>()~*"@\'\\\\]/', ' ', $q);
		$words = preg_split('/\s+/', trim((string) $q), -1, PREG_SPLIT_NO_EMPTY);
		$terms = [];
		foreach ($words as $word) {
			if (mb_strlen($word) < 2) {
				continue;
			}
			$terms[] = '+' . $word . '*';
		}
		return implode(' ', $terms);
	}

	private function member_id(): int
	{
		$member = get_member(user()->username);
		return (int) ($member->ID ?? 0);
	}
}
