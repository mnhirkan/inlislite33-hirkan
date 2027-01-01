<?php

if (!function_exists('record_member_loan_visit')) {
    /**
     * Otomatis mencatat kunjungan anggota ke tabel memberguesses saat transaksi peminjaman.
     * Mencegah duplikasi data: jika anggota sudah tercatat berkunjung hari ini,
     * sistem tidak akan membuat baris baru melainkan menghubungkan ID peminjaman (LOCATIONLOANS_ID).
     *
     * @param string|int $memberIdOrNo Nomor Anggota (MemberNo) atau ID Anggota
     * @param int|string $collectionLoanId ID Transaksi Peminjaman (collectionloans.ID)
     * @param int|null $locationId ID Lokasi Perpustakaan (opsional, fallback ke cookie/database)
     * @param int|null $createBy ID Pengguna/Petugas pembuat transaksi (opsional)
     * @return array
     */
    function record_member_loan_visit($memberIdOrNo, $collectionLoanId, $locationId = null, $createBy = null)
    {
        try {
            $db = \Config\Database::connect();

            // 1. Ambil data anggota lengkap dari tabel members
            $member = $db->table('members')
                ->where('MemberNo', (string) $memberIdOrNo)
                ->orWhere('ID', (int) $memberIdOrNo)
                ->get()
                ->getRow();

            if (!$member) {
                return ['success' => false, 'message' => 'Anggota tidak ditemukan'];
            }

            // 2. Tentukan Lokasi (Location_Id)
            if (empty($locationId) && function_exists('service')) {
                $req = service('request');
                if ($req) {
                    $locationId = $req->getCookie('Location_id');
                }
            }
            if (empty($locationId)) {
                $defaultLoc = $db->table('locations')->orderBy('ID', 'ASC')->get(1)->getRow();
                $locationId = $defaultLoc ? (int) $defaultLoc->ID : null;
            }

            // 3. Cek apakah pemustaka SUDAH tercatat mengisi buku tamu hari ini
            $today = date('Y-m-d');
            $existing = $db->table('memberguesses')
                ->where('NoAnggota', $member->MemberNo)
                ->where('DATE(CreateDate)', $today)
                ->orderBy('ID', 'DESC')
                ->get(1)
                ->getRow();

            // KONDISI 1: Pemustaka sudah mengisi buku tamu hari ini
            if ($existing) {
                // Cegah duplikasi data: tidak perlu menambah baris baru.
                // Jika LOCATIONLOANS_ID pada kunjungan hari ini masih kosong, tautkan dengan ID peminjaman ini.
                if (empty($existing->LOCATIONLOANS_ID) && !empty($collectionLoanId)) {
                    $db->table('memberguesses')
                        ->where('ID', $existing->ID)
                        ->update([
                            'LOCATIONLOANS_ID' => $collectionLoanId,
                            'UpdateDate'       => date('Y-m-d H:i:s'),
                        ]);
                }
                return [
                    'success' => true,
                    'action'  => 'skipped_existing',
                    'message' => 'Anggota sudah tercatat berkunjung hari ini, data tidak diduplikasi.',
                    'id'      => $existing->ID,
                ];
            }

            // KONDISI 2: Pemustaka BELUM mengisi buku tamu hari ini
            // Cari ID Tujuan Kunjungan untuk 'PINJAM' / 'Meminjam Koleksi'
            $tujuan = $db->table('tujuan_kunjungan')
                ->where('Code', 'PINJAM')
                ->orLike('TujuanKunjungan', 'pinjam')
                ->get(1)
                ->getRow();
            $tujuanId = $tujuan ? (int) $tujuan->ID : 2;

            $now = date('Y-m-d H:i:s');
            $ipAddress = function_exists('service') && service('request') ? service('request')->getIPAddress() : '127.0.0.1';

            $insertData = [
                'NoAnggota'             => $member->MemberNo,
                'Nama'                  => $member->Fullname,
                'Status_id'             => $member->StatusAnggota_id ?: 1,
                'Profesi_id'            => $member->Job_id,
                'PendidikanTerakhir_id' => $member->EducationLevel_id,
                'JenisKelamin_id'       => $member->Sex_id,
                'Alamat'                => $member->Address ?: ($member->AddressNow ?: '-'),
                'Location_Id'           => $locationId,
                'LOCATIONLOANS_ID'      => $collectionLoanId,
                'TujuanKunjungan_Id'    => $tujuanId,
                'Deskripsi'             => 'Otomatis dari Sirkulasi Peminjaman',
                'Information'           => 'Transaksi Peminjaman #' . $collectionLoanId,
                'Branch_id'             => $member->Branch_id,
                'CreateBy'              => $createBy,
                'CreateDate'            => $now,
                'CreateTerminal'        => $ipAddress,
                'UpdateDate'            => $now,
                'active'                => 1,
            ];

            // Filter kolom agar aman terhadap variasi struktur database
            $guessCols = $db->getFieldNames('memberguesses');
            $insertData = array_intersect_key($insertData, array_flip($guessCols));

            $db->table('memberguesses')->insert($insertData);
            $newId = $db->insertID();

            return [
                'success' => true,
                'action'  => 'inserted_new',
                'message' => 'Kunjungan baru berhasil dicatat otomatis dari peminjaman.',
                'id'      => $newId,
            ];

        } catch (\Throwable $e) {
            log_message('error', 'record_member_loan_visit error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
