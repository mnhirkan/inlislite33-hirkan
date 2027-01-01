<?php

namespace Dashboard\Controllers;

class Dashboard extends \Base\Controllers\BaseController
{
	public $auth;
	public $authorize;
	public $userModel;
	public $anggotaModel;
	public $memberguestModel;
	public $katalogModel;
	public $koleksiModel;
	public $peminjamanModel;
	public $settingModel;

	function __construct()
	{
		helper('app');
        helper('anggota');
		$this->userModel = new \Auth\Models\UserModel();
		$this->anggotaModel= new \Member\Models\MemberModel();
		$this->memberguestModel = new \BukuTamu\Models\MemberGuestModel();
		$this->katalogModel = new \Katalog\Models\KatalogModel();
		$this->koleksiModel = new \Peminjaman\Models\CollectionModel();
		$this->settingModel = new \PenomoranKoleksi\Models\PenomoranKoleksiModel();
		$this->peminjamanModel=new \Peminjaman\Models\CollectionLoanItemModel();
	}

	private function getSettingValue($name, $default = null)
	{
		$setting = $this->settingModel->where('Name', $name)->first();
		return $setting ? $setting->Value : $default;
	}

	public function index()
{
    if(is_member('anggota')){
        $currentUser = user();
        if (!$currentUser) {
            return redirect()->to(base_url('auth/login'));
        }

        // URL kanonik area anggota
        if (uri_string() !== 'member') {
            return redirect()->to(base_url('member'));
        }

        $member_no = $currentUser->username;
        $member    = get_member($member_no);
        $jenis     = $member ? get_member_type($member->JenisAnggota_id) : null;

        $pinjam_aktif = $member ? get_peminjaman_aktif($member->ID) : [];
        $riwayat      = $member ? get_peminjaman($member->ID) : [];
        $pelanggaran  = $member ? get_pelanggaran($member->ID) : [];

        $max_pinjam     = (int) ($jenis->MaxPinjamKoleksi ?? 0);
        $total_dipinjam = count($pinjam_aktif);
        $sisa_kuota     = max(0, $max_pinjam - $total_dipinjam);

        $total_denda = 0;
        foreach ($pelanggaran as $row) {
            $total_denda += (float) ($row->JumlahDenda ?? 0);
        }

        $total_riwayat = count($riwayat);

        $status_keanggotaan = 'Aktif';
        if ($member && !empty($member->EndDate) && strtotime($member->EndDate) < strtotime(date('Y-m-d'))) {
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
        foreach ($pinjam_aktif as $row) {
            if (!empty($row->Collection_id)) {
                $koleksi_ids[] = $row->Collection_id;
            }
        }

        $meta_map = [];
        if ($koleksi_ids) {
            $meta_koleksi = $this->koleksiModel
                ->select('collections.ID AS collection_id, catalogs.Author AS author, catalogs.CoverURL AS cover')
                ->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'left')
                ->whereIn('collections.ID', array_unique($koleksi_ids))
                ->findAll();

            foreach ($meta_koleksi as $meta) {
                $meta_map[$meta->collection_id] = $meta;
            }
        }

        $daftar_peminjaman_aktif = [];
        foreach ($pinjam_aktif as $row) {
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

        // QR kartu anggota (data URI, dipakai bila endpoint /anggota/qr belum tersedia)
        helper('member_qr');
        $qr_src = member_qrcode_datauri($anggota->no_anggota);

        // Branding perpustakaan (dibutuhkan layout & kartu anggota)
        $db          = db_connect();
        $row_logo    = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        $row_nama    = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow();
        $row_alamat  = $db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow();

        $this->data['title']                   = 'Dashboard';
        $this->data['user']                    = $currentUser;
        $this->data['anggota']                 = $anggota;
        $this->data['peminjaman_aktif']        = $total_dipinjam;
        $this->data['sisa_kuota']              = $sisa_kuota;
        $this->data['total_denda']             = $total_denda;
        $this->data['total_riwayat']           = $total_riwayat;
        $this->data['daftar_peminjaman_aktif'] = $daftar_peminjaman_aktif;
        $this->data['qr_src']                  = $qr_src;
        $this->data['logo']                    = $row_logo->Value ?? '';
        $this->data['nama_perpustakaan']       = $row_nama->Value ?? 'Perpustakaan';
        $this->data['alamat_perpustakaan']     = $row_alamat->Value ?? '';

        // Variabel pendukung (view cadangan & ringkasan)
        $this->data['member']             = $member;
        $this->data['jenis_anggota']      = $jenis;
        $this->data['peminjaman_rows']    = $pinjam_aktif;
        $this->data['total_dipinjam']     = $total_dipinjam;
        $this->data['max_pinjam']         = $max_pinjam;
        $this->data['peringatan_hari']    = (int) ($jenis->WarningLoanDueDay ?? 3);
        $this->data['status_keanggotaan'] = $status_keanggotaan;
        $this->data['total_peminjaman']   = $total_riwayat;
        $this->data['total_pelanggaran']  = count($pelanggaran);

        helper('pemesanan');

        // ===== Kartu transaksi terakhir, peminjaman, pengembalian, pesanan (maks 5 baris) =====
        $returns = $member ? get_peminjaman_riwayat($member->ID) : [];

        $transaksi_terakhir = [];
        foreach ($pinjam_aktif as $row) {
            $transaksi_terakhir[] = (object) [
                'tanggal' => $row->LoanDate ?? null,
                'tipe'    => 'Peminjaman',
                'arah'    => 'pinjam',
                'judul'   => $row->title ?? '-',
                'kode'    => $row->barcode_no ?? '-',
            ];
        }
        foreach ($returns as $row) {
            $transaksi_terakhir[] = (object) [
                'tanggal' => $row->ActualReturn ?: ($row->LoanDate ?? null),
                'tipe'    => 'Pengembalian',
                'arah'    => 'kembali',
                'judul'   => $row->title ?? '-',
                'kode'    => $row->barcode_no ?? '-',
            ];
        }
        usort($transaksi_terakhir, function ($a, $c) {
            return strtotime((string) ($c->tanggal ?? '')) <=> strtotime((string) ($a->tanggal ?? ''));
        });
        $transaksi_terakhir = array_slice($transaksi_terakhir, 0, 5);

        // Peminjaman aktif (maks 5)
        $peminjaman_terbaru = [];
        foreach (array_slice($pinjam_aktif, 0, 5) as $row) {
            $peminjaman_terbaru[] = (object) [
                'judul'  => $row->title ?? '-',
                'kode'   => $row->barcode_no ?? '-',
                'pinjam' => $row->LoanDate ?? null,
                'tempo'  => $row->DueDate ?? null,
            ];
        }

        // Pengembalian terbaru (maks 5)
        $returns_sorted = $returns;
        usort($returns_sorted, function ($a, $c) {
            return strtotime((string) ($c->ActualReturn ?? '')) <=> strtotime((string) ($a->ActualReturn ?? ''));
        });
        $pengembalian_terbaru = [];
        foreach (array_slice($returns_sorted, 0, 5) as $row) {
            $pengembalian_terbaru[] = (object) [
                'judul'   => $row->title ?? '-',
                'kode'    => $row->barcode_no ?? '-',
                'kembali' => $row->ActualReturn ?? null,
            ];
        }

        // Pesanan buku (maks 5)
        $reservasi = $member ? get_reservasi($member->MemberNo) : [];
        $pesanan_terbaru = [];
        foreach (array_slice($reservasi, 0, 5) as $row) {
            $status_pesanan = (string) ($row->bookingStatus ?? '');
            $pesanan_terbaru[] = (object) [
                'judul'        => $row->title ?? '-',
                'tanggal'      => $row->bookingDate ?? null,
                'status'       => pemesanan_status_label($status_pesanan),
                'status_class' => pemesanan_status_class($status_pesanan),
            ];
        }

        $this->data['transaksi_terakhir']   = $transaksi_terakhir;
        $this->data['peminjaman_terbaru']   = $peminjaman_terbaru;
        $this->data['pengembalian_terbaru'] = $pengembalian_terbaru;
        $this->data['pesanan_terbaru']      = $pesanan_terbaru;
        $page = 'member_new_design';

        echo view('Dashboard\Views\\' . $page, $this->data);
    }else{
        $page = 'index';

        $useCache = env('is_dashboard_cache') == 1;
        $cacheKey = 'dashboard_stats_data';
        $cacheTTL = 3600; // 1 Jam

        $cachedData = cache($cacheKey);

        if ($cachedData === null) {
            $cachedData = [
                'nama_perpustakaan' => $this->getSettingValue('NamaPerpustakaan', 'Perpustakaan Mitra'),
                'nama_lokasi_perpustakaan' => $this->getSettingValue('NamaLokasiPerpustakaan', 'Alamat Perpustakaan Mitra'),
                'npp_perpustakaan' => $this->getSettingValue('NPPPerpustakaan', 'NPP Perpustakaan Mitra'),
                'total_user_active' => $this->userModel->where('active', 1)->countAllResults(),
                'total_user_inactive' => $this->userModel->where('active', 0)->countAllResults(),
                'total_anggota' => $this->anggotaModel->countAllResults(),
                'total_anggota_guest' => $this->memberguestModel->where('NoAnggota !=', null)->countAllResults(),
                'total_nonanggota_guest' => $this->memberguestModel->where('NoAnggota', null)->countAllResults(),
                'total_anggota_bebas_pustaka' => $this->anggotaModel->where('StatusAnggota_id', 5)->countAllResults(),
                'total_katalog' => $this->katalogModel->countAllResults(),
                'total_koleksi' => $this->koleksiModel->countAllResults(),
                'total_peminjaman' => $this->peminjamanModel->countAllResults(),
            ];

            if ($useCache) {
                cache()->save($cacheKey, $cachedData, $cacheTTL);
            }
        }

        $this->data = array_merge($this->data, $cachedData);

        $this->data['title'] = 'Dashboard';

        echo view('Dashboard\Views\\' . $page, $this->data);
    }
}

	public function kirimlaporan()
{
    // 1. Validasi Tanggal (Server Side)
    if (date('d') > 5) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Pengiriman hanya bisa dilakukan tanggal 1-5.'
        ])->setStatusCode(403);
    }

    // 2. Hitung Ulang Data (Agar tidak bisa dimanipulasi user dari browser)
    $payload = [
        'nama_perpustakaan' => $this->getSettingValue('NamaPerpustakaan', 'Perpustakaan Mitra'), // Sebaiknya ambil dari Config/DB
        'npp' => $this->getSettingValue('NPPPerpustakaan', 'NPP Perpustakaan Mitra'),
        'alamat' => $this->getSettingValue('NamaLokasiPerpustakaan', 'Alamat Perpustakaan Mitra'),
        'email' => $this->getSettingValue('EmailPerpustakaan', 'Email Perpustakaan Mitra'),
        'Provinsi_kode' => $this->getSettingValue('ProvinsiID', '32'),
        'kabkota_kode' => $this->getSettingValue('KabKotaID', '3171'),
        'kecamatan_kode' => $this->getSettingValue('KecamatanID', '3171010'),
        'kelurahan_kode' => $this->getSettingValue('KelurahanID', '3171010001'),
        'periode' => date('Y-m-d'),
        'jumlah_anggota' => $this->anggotaModel->countAllResults(),
        'kunjungan_anggota' => $this->memberguestModel->where('NoAnggota !=', null)->countAllResults(),
        'kunjungan_non_anggota' => $this->memberguestModel->where('NoAnggota', null)->countAllResults(),
        'total_katalog' => $this->katalogModel->countAllResults(),
        'total_koleksi' => $this->koleksiModel->countAllResults(),
        'total_peminjaman' => $this->peminjamanModel->countAllResults(),
        'total_baca_ditempat' => $this->memberguestModel->where('NoAnggota !=', null)->countAllResults()+$this->memberguestModel->where('NoAnggota', null)->countAllResults(),
    ];

    // 3. Kirim ke Flask menggunakan CURL / CI4 HTTP Client
    $flaskUrl = env('FLASK_API_BASEURL') . '/rekap';
    $apiKey   = env('API_KEY'); // Simpan ini di .env lebih aman

    $client = \Config\Services::curlrequest();

    try {
        $response = $client->request('POST', $flaskUrl, [
            'headers' => [
                'Content-Type' => 'application/json',
                'X-API-KEY'    => $apiKey
            ],
            'json' => $payload,
            'http_errors' => false // Agar kita bisa handle error code manual
        ]);

        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody());

        if ($statusCode == 201) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Laporan berhasil dikirim ke Pusat!'
            ]);
        } elseif ($statusCode == 409) {
            return $this->response->setJSON([
                'status' => 'warning',
                'message' => 'Data periode ini sudah ada di server pusat.'
            ]);
        } else {
             return $this->response->setJSON([
                'status' => 'error',
                'message' => isset($body->error) ? $body->error : 'Gagal mengirim data.'
            ])->setStatusCode(500);
        }

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Koneksi ke server pusat gagal: ' . $e->getMessage()
        ])->setStatusCode(500);
    }
}
}
