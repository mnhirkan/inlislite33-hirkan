<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Member extends ResourceController
{
    use ResponseTrait;

    public function latest()
    {
        $db = db_connect();
        $page = max(1, (int)($this->request->getVar('page') ?: 1));
        $limit = (int)($this->request->getVar('limit') ?: 5);
        if ($limit < 1 || $limit > 50) $limit = 5;
        $offset = ($page - 1) * $limit;

        $total = (int) $db->table('members')
            ->where('IsKeranjang', 0)
            ->countAllResults();

        $rows = $db->table('members m')
            ->select("
                m.ID, m.MemberNo, m.Fullname, m.Phone, m.NoHp, m.PhotoUrl,
                m.RegisterDate, m.EndDate,
                ja.jenisanggota as member_type,
                sa.Nama as status_nama
            ")
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->join('status_anggota sa', 'sa.id = m.StatusAnggota_id', 'left')
            ->where('m.IsKeranjang', 0)
            ->orderBy('m.ID', 'DESC')
            ->limit($limit, $offset)
            ->get()->getResultArray();

        $data = array_map(function ($m) {
            return [
                'id' => (int)$m['ID'],
                'member_no' => $m['MemberNo'],
                'fullname' => $m['Fullname'],
                'phone' => $m['Phone'] ?: $m['NoHp'],
                'photo_url' => !empty($m['PhotoUrl'])
                    ? base_url('uploads/anggota/' . $m['PhotoUrl']) : null,
                'register_date' => $m['RegisterDate'],
                'end_date' => $m['EndDate'],
                'member_type' => $m['member_type'],
                'status' => $m['status_nama'],
            ];
        }, $rows);

        return $this->respond([
            'status' => true,
            'data'   => $data,
            'meta'   => [
                'page'  => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => (int) ceil($total / $limit),
            ],
        ]);
    }

    public function lookup($memberNo)
    {
        $db = db_connect();

        $member = $db->table('members m')
            ->select("
                m.ID, m.MemberNo, m.Fullname, m.PlaceOfBirth, m.DateOfBirth,
                m.Address, m.AddressNow, m.Phone, m.NoHp, m.Email,
                m.IdentityNo, m.PhotoUrl, m.RegisterDate, m.EndDate,
                m.LoanReturnLateCount,
                ja.id as jenis_anggota_id, ja.jenisanggota,
                sa.id as status_id, sa.Nama as status_nama,
                loc.Code as branch_code, loc.Name as branch_name
            ")
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->join('status_anggota sa', 'sa.id = m.StatusAnggota_id', 'left')
            ->join('location_library loc', 'loc.ID = m.Branch_id', 'left')
            ->where('m.MemberNo', $memberNo)
            ->where('m.IsKeranjang', 0)
            ->get()->getRowArray();

        if (!$member) {
            return $this->failNotFound('Anggota tidak ditemukan');
        }

        $activeLoans = $db->table('collectionloanitems cli')
            ->select('COUNT(*) as total')
            ->where('cli.member_id', $member['ID'])
            ->where('cli.LoanStatus', 'Loan')
            ->get()->getRow()->total ?? 0;

        $lateCount = $db->table('collectionloanitems cli')
            ->select('COUNT(*) as total')
            ->where('cli.member_id', $member['ID'])
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.DueDate < NOW()', null, false)
            ->get()->getRow()->total ?? 0;

        $totalFines = $db->table('pelanggaran p')
            ->select('COALESCE(SUM(p.JumlahDenda), 0) as total')
            ->where('p.Member_id', $member['ID'])
            ->where('p.Paid', 0)
            ->get()->getRow()->total ?? 0;

        $jenisAnggota = $db->table('jenis_anggota')
            ->select('MaxPinjamKoleksi, MaxLoanDays, DendaType, DendaPerTenor, SuspendMember')
            ->where('id', $member['jenis_anggota_id'])
            ->get()->getRow();

        $maxLoans = $jenisAnggota->MaxPinjamKoleksi ?? 3;
        $loanDays = $jenisAnggota->MaxLoanDays ?? 7;

        $currentLoanItems = $db->table('collectionloanitems cli')
            ->select("cli.ID, cli.LoanDate, cli.DueDate, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->where('cli.member_id', $member['ID'])
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.DueDate', 'ASC')
            ->get()->getResultArray();

        $photoUrl = null;
        if (!empty($member['PhotoUrl'])) {
            $photoUrl = base_url('uploads/anggota/' . $member['PhotoUrl']);
        }

        $bebasPustaka = null;
        try {
            if ($db->tableExists('bebas_pustaka_log')) {
                $bpLog = $db->table('bebas_pustaka_log')
                    ->where('member_id', (int)$member['ID'])
                    ->where('status', 'aktif')
                    ->groupStart()
                        ->where('tgl_berlaku_hingga IS NULL', null, false)
                        ->orWhere('tgl_berlaku_hingga >=', date('Y-m-d'))
                    ->groupEnd()
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()->getRow();
                if ($bpLog) {
                    $verifyUrl = base_url('anggota/bebas-pustaka/verify/' . $bpLog->token_verifikasi);
                    $bebasPustaka = [
                        'id' => (int)$bpLog->id,
                        'nomor_surat' => $bpLog->nomor_surat,
                        'keperluan' => $bpLog->keperluan,
                        'tgl_terbit' => $bpLog->tgl_terbit,
                        'tgl_berlaku_hingga' => $bpLog->tgl_berlaku_hingga,
                        'token_verifikasi' => $bpLog->token_verifikasi,
                        'verify_url' => $verifyUrl,
                        'pdf_url' => $verifyUrl . '?pdf=1',
                    ];
                }
            }
        } catch (\Throwable $e) {
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'id' => (int)$member['ID'],
                'member_no' => $member['MemberNo'],
                'fullname' => $member['Fullname'],
                'place_of_birth' => $member['PlaceOfBirth'],
                'date_of_birth' => $member['DateOfBirth'],
                'address' => $member['Address'],
                'address_now' => $member['AddressNow'],
                'phone' => $member['Phone'] ?: $member['NoHp'],
                'email' => $member['Email'],
                'identity_no' => $member['IdentityNo'],
                'photo_url' => $photoUrl,
                'register_date' => $member['RegisterDate'],
                'end_date' => $member['EndDate'],
                'member_type' => $member['jenisanggota'],
                'jenis_anggota_id' => (int)$member['jenis_anggota_id'],
                'status' => $member['status_nama'],
                'status_id' => (int)$member['status_id'],
                'branch_name' => $member['branch_name'],
                'current_loans' => (int)$activeLoans,
                'max_loans' => (int)$maxLoans,
                'remaining_loans' => max(0, (int)$maxLoans - (int)$activeLoans),
                'loan_days' => (int)$loanDays,
                'current_loan_items' => $currentLoanItems,
                'late_count' => (int)$lateCount,
                'total_fines' => (float)$totalFines,
                'bebas_pustaka' => $bebasPustaka,
            ],
        ]);
    }

    public function update($id = null)
    {
        if (empty($id)) {
            return $this->failValidation('Member ID harus diisi');
        }

        $db = db_connect();

        $existing = $db->table('members')
            ->where('ID', $id)
            ->where('IsKeranjang', 0)
            ->get()->getRowArray();

        if (!$existing) {
            return $this->failNotFound('Anggota tidak ditemukan');
        }

        $body = $this->request->getJSON(true);
        if ($body === null) {
            $raw = $this->request->getBody();
            $body = json_decode($raw, true) ?? [];
        }

        $userId = $this->request->user->user_id ?? 0;
        $now    = date('Y-m-d H:i:s');

        $updateData = [
            'UpdateBy'   => $userId,
            'UpdateDate' => $now,
        ];

        $fieldMap = [
            'fullname'        => 'Fullname',
            'phone'           => 'Phone',
            'no_hp'           => 'NoHp',
            'email'           => 'Email',
            'address'         => 'Address',
            'address_now'     => 'AddressNow',
            'place_of_birth'  => 'PlaceOfBirth',
            'date_of_birth'   => 'DateOfBirth',
            'identity_no'     => 'IdentityNo',
        ];

        foreach ($fieldMap as $input => $column) {
            if (isset($body[$input]) && $body[$input] !== null) {
                $updateData[$column] = $body[$input];
            }
        }

        if (isset($body['status_id'])) {
            $updateData['StatusAnggota_id'] = (int) $body['status_id'];
        }

        if (isset($body['jenis_anggota_id'])) {
            $updateData['JenisAnggota_id'] = (int) $body['jenis_anggota_id'];
        }

        $db->table('members')->where('ID', $id)->update($updateData);

        return $this->respond([
            'status'  => true,
            'message' => 'Data anggota berhasil diperbarui',
            'data'    => [
                'id'        => (int) $id,
                'member_no' => $existing['MemberNo'],
                'fullname'  => $updateData['Fullname'] ?? $existing['Fullname'],
            ],
        ]);
    }

                public function updateStatus($memberIdOrNo = null)
    {
        $body = $this->request->getJSON(true) ?? [];
        if (empty($memberIdOrNo)) {
            $memberIdOrNo = $body['member_no'] ?? $body['member_id'] ?? $body['id'] ?? $this->request->getVar('member_no') ?? $this->request->getVar('id');
        }
        $memberIdOrNo = trim((string)$memberIdOrNo);
        if ($memberIdOrNo === '') {
            return $this->failValidationErrors('Nomor atau ID Anggota harus diisi');
        }

        $db = db_connect();
        $builder = $db->table('members')->where('IsKeranjang', 0);
        $builder->groupStart()
            ->where('MemberNo', $memberIdOrNo)
            ->orWhere('ID', $memberIdOrNo)
            ->groupEnd();
        $member = $builder->get()->getRowArray();

        if (!$member) {
            return $this->failNotFound('Anggota tidak ditemukan');
        }

        $statusId = (int)($body['status_id'] ?? $this->request->getVar('status_id') ?? 3);

        // Validasi khusus Bebas Pustaka (Status ID 6): Tidak boleh ada pinjaman aktif atau denda
        if ($statusId == 6) {
            $activeLoans = (int)($db->table('collectionloanitems')
                ->where('member_id', $member['ID'])
                ->where('LoanStatus', 'Loan')
                ->countAllResults());
            if ($activeLoans > 0) {
                return $this->fail('Status tidak dapat diubah ke Bebas Pustaka karena anggota masih memiliki ' . $activeLoans . ' buku yang belum dikembalikan.', 400);
            }

            $unpaidFines = (float)($db->table('pelanggaran')
                ->where('Member_id', $member['ID'])
                ->where('Paid', 0)
                ->select('COALESCE(SUM(JumlahDenda), 0) as total')
                ->get()->getRow()->total ?? 0);
            if ($unpaidFines > 0) {
                return $this->fail('Status tidak dapat diubah ke Bebas Pustaka karena anggota masih memiliki tunggakan denda sebesar Rp ' . number_format($unpaidFines, 0, ',', '.') . '.', 400);
            }
        }

        $userId = $this->request->user->user_id ?? 0;
        $now    = date('Y-m-d H:i:s');

        $db->table('members')
            ->where('ID', $member['ID'])
            ->update([
                'StatusAnggota_id' => $statusId,
                'UpdateBy'         => $userId,
                'UpdateDate'       => $now,
            ]);

        $sa = $db->table('status_anggota')->where('id', $statusId)->get()->getRow();
        $statusName = $sa->Nama ?? ($statusId == 3 ? 'Aktif' : ($statusId == 1 ? 'Baru' : 'Status ' . $statusId));

        return $this->respond([
            'status'  => true,
            'message' => 'Status anggota berhasil diubah menjadi ' . $statusName,
            'data'    => [
                'id'          => (int) $member['ID'],
                'member_no'   => $member['MemberNo'],
                'fullname'    => $member['Fullname'],
                'status_id'   => $statusId,
                'status_name' => $statusName,
                'status'      => $statusName,
            ],
        ]);
    }

    public function numberSetting()
    {
        $db = db_connect();
        $tipeNomor = trim((string) ($db->table('settingparameters')->where('Name', 'TipeNomorAnggota')->get()->getRow()->Value ?? 'Otomatis'));
        $tipePenomoran = trim((string) ($db->table('settingparameters')->where('Name', 'TipePenomoranAnggota')->get()->getRow()->Value ?? '4'));
        $isAuto = strcasecmp($tipeNomor, 'Otomatis') === 0;
        $usesNik = $isAuto && ($tipePenomoran === '4' || $tipePenomoran === '');

        $formatMap = [
            '1' => 'Otomatis (YYMMDD + urut 5 digit)',
            '2' => 'Otomatis (YYYYMM + urut 2 digit)',
            '3' => 'Otomatis (urut 5 digit + L + YYYY)',
            '4' => 'Otomatis menggunakan NIK / No. Identitas',
        ];
        $formatLabel = $isAuto
            ? ($formatMap[$tipePenomoran] ?? 'Otomatis menggunakan NIK / No. Identitas')
            : 'Manual (diisi petugas)';

        return $this->respond([
            'status' => true,
            'data' => [
                'tipe_nomor_anggota'     => $tipeNomor,
                'tipe_penomoran_anggota' => $tipePenomoran,
                'is_auto'                => $isAuto,
                'uses_nik'               => $usesNik,
                'format_label'           => $formatLabel,
            ],
        ]);
    }

    public function register()
    {
        $rules = [
            'fullname' => 'required|min_length[3]|max_length[255]',
            'identity_no' => 'required|max_length[50]',
            'member_no' => 'permit_empty|max_length[50]',
            'place_of_birth' => 'permit_empty|max_length[100]',
            'date_of_birth' => 'required|valid_date',
            'phone' => 'required|max_length[20]',
            'emergency_contact' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'address' => 'required|max_length[500]',
            'jenis_anggota_id' => 'required|numeric',
            'sex_id' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $db = db_connect();

        $identityNo = trim((string) $this->request->getVar('identity_no'));
        $manualMemberNo = trim((string) ($this->request->getVar('member_no') ?? ''));
        $existing = $db->table('members')
            ->where('IdentityNo', $identityNo)
            ->where('IsKeranjang', 0)
            ->get()->getRow();
        if ($existing) {
            return $this->fail('No. Identitas sudah terdaftar sebagai anggota (' . ($existing->MemberNo ?? '-') . ')');
        }

        $db->transBegin();

        try {
            $memberNo = $this->generateMemberNumber($identityNo, $manualMemberNo);
            $dupMemberNo = $db->table('members')
                ->where('MemberNo', $memberNo)
                ->where('IsKeranjang', 0)
                ->get()->getRow();
            if ($dupMemberNo) {
                $db->transRollback();
                return $this->fail('Nomor Anggota "' . $memberNo . '" sudah terdaftar.');
            }

            $photoUrl = null;
            $photo = $this->request->getFile('photo');
            if ($photo && $photo->isValid() && !$photo->hasMoved()) {
                $uploadDir = FCPATH . 'uploads/anggota';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $ext = strtolower($photo->getExtension() ?: 'jpg');
                $newName = 'member_' . $memberNo . '_' . time() . '.' . $ext;
                $photo->move($uploadDir, $newName);
                $photoUrl = $newName;
            }

            $jenisId = (int) $this->request->getVar('jenis_anggota_id');
            $jaRow = $db->table('jenis_anggota')->where('id', $jenisId)->get()->getRow();
            $masaHari = max(30, (int) ($jaRow->MasaBerlakuAnggota ?? 365));

            $data = [
                'MemberNo' => $memberNo,
                'Fullname' => trim((string) $this->request->getVar('fullname')),
                'IdentityNo' => $identityNo,
                'PlaceOfBirth' => trim((string) $this->request->getVar('place_of_birth')),
                'DateOfBirth' => $this->request->getVar('date_of_birth'),
                'Phone' => trim((string) $this->request->getVar('phone')),
                'NoHp' => trim((string) $this->request->getVar('phone')),
                'EmergencyContact' => trim((string) ($this->request->getVar('emergency_contact') ?? '')),
                'Email' => trim((string) ($this->request->getVar('email') ?? '')),
                'Address' => trim((string) $this->request->getVar('address')),
                'AddressNow' => trim((string) $this->request->getVar('address')),
                'JenisAnggota_id' => $jenisId,
                'Sex_id' => $this->request->getVar('sex_id') ? (int)$this->request->getVar('sex_id') : null,
                'StatusAnggota_id' => 3,
                'IsOnlineActive' => 1,
                'active' => 1,
                'Branch_id' => $this->request->user->branch_id ?? 1,
                'RegisterDate' => date('Y-m-d H:i:s'),
                'EndDate' => date('Y-m-d H:i:s', strtotime('+' . $masaHari . ' days')),
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateBy' => $this->request->user->user_id ?? 1,
                'PhotoUrl' => $photoUrl,
            ];

            $builder = $db->table('members');
            $builder->insert($data);
            $memberId = $db->insertID();

            // Gunakan default lokasi pinjam sesuai JenisAnggota_id (atau semua location_library aktif)
            $locIds = [];
            try {
                if ($db->tableExists('location_library_default')) {
                    $defLocs = $db->table('location_library_default')
                        ->select('Location_Library_id')
                        ->where('JenisAnggota_id', $jenisId)
                        ->get()->getResultArray();
                    foreach ($defLocs as $dl) {
                        $lid = (int) ($dl['Location_Library_id'] ?? 0);
                        if ($lid > 0) $locIds[$lid] = $lid;
                    }
                }
                if (empty($locIds) && $db->tableExists('location_library')) {
                    $allLocs = $db->table('location_library')->select('ID')->where('active', 1)->get()->getResultArray();
                    foreach ($allLocs as $al) {
                        $lid = (int) ($al['ID'] ?? 0);
                        if ($lid > 0) $locIds[$lid] = $lid;
                    }
                }
            } catch (\Throwable $e) {
            }
            if (empty($locIds)) {
                $fallbackLoc = (int) ($this->request->user->branch_id ?? 1) ?: 1;
                $locIds[$fallbackLoc] = $fallbackLoc;
            }
            foreach ($locIds as $lid) {
                $db->table('memberloanauthorizelocation')->insert([
                    'Member_id' => $memberId,
                    'LocationLoan_id' => $lid,
                    'CreateDate' => date('Y-m-d H:i:s'),
                ]);
            }

            $catIds = $this->request->getVar('category_ids');
            if (empty($catIds) || !is_array($catIds)) {
                $catIds = [];
                try {
                    if ($db->tableExists('collectioncategorysdefault')) {
                        $defCats = $db->table('collectioncategorysdefault')
                            ->select('CollectionCategory_id')
                            ->where('JenisAnggota_id', $jenisId)
                            ->get()->getResultArray();
                        foreach ($defCats as $dc) {
                            $cid = (int) ($dc['CollectionCategory_id'] ?? 0);
                            if ($cid > 0) $catIds[] = $cid;
                        }
                    }
                    if (empty($catIds) && $db->tableExists('collectioncategorys')) {
                        $allCats = $db->table('collectioncategorys')->select('ID')->get()->getResultArray();
                        foreach ($allCats as $ac) {
                            $cid = (int) ($ac['ID'] ?? 0);
                            if ($cid > 0) $catIds[] = $cid;
                        }
                    }
                } catch (\Throwable $e) {
                }
            }
            foreach (array_unique($catIds) as $catId) {
                if ((int) $catId <= 0) continue;
                $db->table('memberloanauthorizecategory')->insert([
                    'Member_id' => $memberId,
                    'CategoryLoan_id' => (int)$catId,
                    'CreateDate' => date('Y-m-d H:i:s'),
                ]);
            }

            $db->transCommit();

            $qrDataUri = null;
            try {
                if (class_exists('\chillerlan\QRCode\QRCode')) {
                    $opts = new \chillerlan\QRCode\QROptions(['scale' => 6, 'imageBase64' => true]);
                    $qrDataUri = (new \chillerlan\QRCode\QRCode($opts))->render($memberNo);
                }
            } catch (\Throwable $e) {
            }

            return $this->respondCreated([
                'status' => true,
                'message' => 'Anggota berhasil didaftarkan',
                'data' => [
                    'id' => (int) $memberId,
                    'member_no' => $memberNo,
                    'fullname' => $data['Fullname'],
                    'member_type' => $jaRow->jenisanggota ?? 'Anggota',
                    'end_date' => substr($data['EndDate'], 0, 10),
                    'photo_url' => $photoUrl ? base_url('uploads/anggota/' . $photoUrl) : null,
                    'qr_base64' => $qrDataUri,
                ],
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->failServerError('Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function history($memberNo)
    {
        $db = db_connect();

        $member = $db->table('members')
            ->select('ID, MemberNo, Fullname')
            ->where('MemberNo', $memberNo)
            ->where('IsKeranjang', 0)
            ->get()->getRowArray();

        if (!$member) {
            return $this->failNotFound('Anggota tidak ditemukan');
        }

        $loans = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.LoanDate, cli.DueDate, cli.ActualReturn,
                cli.LoanStatus, cli.LateDays,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author,
                cs.Name as status_koleksi
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id')
            ->join('collectionstatus cs', 'cs.ID = col.Status_id', 'left')
            ->where('cli.member_id', $member['ID'])
            ->orderBy('cli.CreateDate', 'DESC')
            ->limit(50)
            ->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'data' => [
                'member' => $member,
                'loans' => $loans,
            ],
        ]);
    }

    private function generateMemberNumber(?string $identityNo = null, ?string $manualMemberNo = null): string
    {
        $db = db_connect();
        $tipeNomor = trim((string) ($db->table('settingparameters')->where('Name', 'TipeNomorAnggota')->get()->getRow()->Value ?? 'Otomatis'));
        if (strcasecmp($tipeNomor, 'Manual') === 0 && $manualMemberNo !== null && trim($manualMemberNo) !== '') {
            return trim($manualMemberNo);
        }

        $tipePenomoran = trim((string) ($db->table('settingparameters')->where('Name', 'TipePenomoranAnggota')->get()->getRow()->Value ?? '4'));
        $cleanIdentity = trim((string) ($identityNo ?? ''));

        switch ($tipePenomoran) {
            case '1': // YYMMDD99999
                $today = date('ymd');
                $last = $db->table('members')
                    ->select('MemberNo')
                    ->like('MemberNo', $today, 'after')
                    ->where('LENGTH(MemberNo)', 11)
                    ->orderBy('MemberNo', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                $num = $last ? ((int) substr($last['MemberNo'], -5) + 1) : 1;
                return $today . str_pad((string) $num, 5, '0', STR_PAD_LEFT);

            case '2': // YYYYMM99
                $ym = date('Ym');
                $last = $db->table('members')
                    ->select('MemberNo')
                    ->like('MemberNo', $ym, 'after')
                    ->where('LENGTH(MemberNo)', 8)
                    ->orderBy('MemberNo', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                $num = $last ? ((int) substr($last['MemberNo'], -2) + 1) : 1;
                return $ym . str_pad((string) $num, 2, '0', STR_PAD_LEFT);

            case '3': // 99999LYYYY
                $year = date('Y');
                $last = $db->table('members')
                    ->select('MemberNo')
                    ->like('MemberNo', 'L' . $year, 'before')
                    ->orderBy('ID', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                $num = $last ? ((int) substr($last['MemberNo'], 0, 5) + 1) : 1;
                return str_pad((string) $num, 5, '0', STR_PAD_LEFT) . 'L' . $year;

            case '4': // NIK (IdentityNo) sesuai pengaturan web
            default:
                if ($cleanIdentity !== '') {
                    return $cleanIdentity;
                }
                $prefix = date('Y');
                $last = $db->table('members')
                    ->select('MemberNo')
                    ->like('MemberNo', $prefix, 'after')
                    ->orderBy('ID', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                $num = $last ? ((int) substr($last['MemberNo'], -4) + 1) : 1;
                return $prefix . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
        }
    }

    public function issueBebasPustaka($memberIdOrNo = null)
    {
        $db = db_connect();
        $body = $this->request->getJSON(true);
        if (!is_array($body)) {
            $body = [];
        }

        $memberId = (int) ($body['member_id'] ?? $this->request->getVar('member_id') ?? 0);
        $memberNo = trim((string) ($body['member_no'] ?? $this->request->getVar('member_no') ?? $memberIdOrNo ?? ''));
        $keperluan = trim((string) ($body['keperluan'] ?? $this->request->getVar('keperluan') ?? ''));
        if ($keperluan === '') {
            $keperluan = 'Bebas Tanggungan Perpustakaan';
        }
        $lockRaw = $body['lock_member'] ?? $this->request->getVar('lock_member') ?? true;
        $lockMember = ($lockRaw === true || $lockRaw === 1 || $lockRaw === '1' || $lockRaw === 'true');
        $forceRaw = $body['force_new'] ?? $this->request->getVar('force_new') ?? false;
        $forceNew = ($forceRaw === true || $forceRaw === 1 || $forceRaw === '1' || $forceRaw === 'true');

        $builder = $db->table('members')->where('IsKeranjang', 0);
        if ($memberId > 0) {
            $builder->where('ID', $memberId);
        } elseif ($memberNo !== '') {
            if (ctype_digit($memberNo)) {
                $builder->groupStart()->where('MemberNo', $memberNo)->orWhere('ID', (int) $memberNo)->groupEnd();
            } else {
                $builder->where('MemberNo', $memberNo);
            }
        } else {
            return $this->failValidationErrors('Nomor atau ID anggota wajib diisi.');
        }

        $anggota = $builder->get()->getRow();
        if (!$anggota) {
            return $this->failNotFound('Anggota tidak ditemukan.');
        }

        // 1. Cek pinjaman aktif
        $outstanding = (int) ($db->table('collectionloanitems')
            ->where('member_id', $anggota->ID)
            ->where('LoanStatus', 'Loan')
            ->where('ActualReturn IS NULL', null, false)
            ->countAllResults());
        if ($outstanding > 0) {
            return $this->failValidationErrors("Anggota masih memiliki {$outstanding} buku yang belum dikembalikan.");
        }

        // 2. Pengaturan Bebas Pustaka & cek tunggakan denda
        $settingsRows = $db->table('settingparameters')->like('Name', 'BebasPustaka_', 'after')->get()->getResult();
        $settings = [
            'BebasPustaka_NomorFormat'     => 'BP-{YYYYMMDD}-{SEQ}',
            'BebasPustaka_NomorSeqDigit'   => '3',
            'BebasPustaka_PejabatNama'     => 'Kepala Perpustakaan',
            'BebasPustaka_PejabatNIP'      => '-',
            'BebasPustaka_PejabatJabatan'  => 'Kepala Perpustakaan',
            'BebasPustaka_ToleransiDenda'  => '0',
            'BebasPustaka_MasaBerlakuHari' => '30',
        ];
        foreach ($settingsRows as $sr) {
            $settings[$sr->Name] = $sr->Value;
        }
        $toleransi = (float) ($settings['BebasPustaka_ToleransiDenda'] ?? 0);

        $unpaidRows = $db->table('pelanggaran')
            ->select('JumlahDenda')
            ->where('Member_id', $anggota->ID)
            ->where('Paid', 0)
            ->get()->getResult();
        $totalDenda = 0.0;
        foreach ($unpaidRows as $ur) {
            $totalDenda += (float) ($ur->JumlahDenda ?? 0);
        }
        if ($totalDenda > $toleransi) {
            return $this->failValidationErrors(
                'Anggota memiliki tunggakan denda Rp ' . number_format($totalDenda, 0, ',', '.')
                . ' (toleransi: Rp ' . number_format($toleransi, 0, ',', '.') . ').'
            );
        }

        // 3. Pastikan tabel bebas_pustaka_log tersedia
        $db->query("CREATE TABLE IF NOT EXISTS `bebas_pustaka_log` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `nomor_surat` VARCHAR(100) NOT NULL,
            `member_id` INT(11) NULL DEFAULT NULL,
            `no_anggota` VARCHAR(50) NULL DEFAULT NULL,
            `nama` VARCHAR(150) NOT NULL,
            `identitas` VARCHAR(100) NULL DEFAULT NULL,
            `tipe_subjek` ENUM('anggota', 'non-anggota') NOT NULL DEFAULT 'anggota',
            `keperluan` TEXT NULL DEFAULT NULL,
            `tgl_terbit` DATETIME NOT NULL,
            `tgl_berlaku_hingga` DATE NULL DEFAULT NULL,
            `pejabat_nama` VARCHAR(150) NULL DEFAULT NULL,
            `pejabat_nip` VARCHAR(100) NULL DEFAULT NULL,
            `pejabat_jabatan` VARCHAR(150) NULL DEFAULT NULL,
            `petugas` VARCHAR(100) NULL DEFAULT NULL,
            `token_verifikasi` VARCHAR(64) NOT NULL,
            `status` ENUM('aktif', 'batal') NOT NULL DEFAULT 'aktif',
            `keterangan_batal` TEXT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_bp_nomor` (`nomor_surat`),
            UNIQUE KEY `idx_bp_token` (`token_verifikasi`),
            KEY `idx_bp_member` (`member_id`),
            KEY `idx_bp_tgl` (`tgl_terbit`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $existing = null;
        if (!$forceNew) {
            $existing = $db->table('bebas_pustaka_log')
                ->where('member_id', $anggota->ID)
                ->where('status', 'aktif')
                ->groupStart()
                    ->where('tgl_berlaku_hingga IS NULL', null, false)
                    ->orWhere('tgl_berlaku_hingga >=', date('Y-m-d'))
                ->groupEnd()
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()->getRow();
        }

        $now = date('Y-m-d H:i:s');
        $days = max(1, (int) ($settings['BebasPustaka_MasaBerlakuHari'] ?? 30));
        $validUntil = date('Y-m-d', strtotime('+' . $days . ' days'));
        $petugas = $this->request->user->username ?? ($this->request->user->fullname ?? 'Petugas Mobile');

        if ($existing) {
            if (!empty($body['keperluan']) && $existing->keperluan !== $keperluan) {
                $db->table('bebas_pustaka_log')->where('id', $existing->id)->update([
                    'keperluan' => $keperluan,
                    'updated_at' => $now,
                ]);
                $existing->keperluan = $keperluan;
            }
            $logId = (int) $existing->id;
            $nomorSurat = $existing->nomor_surat;
            $token = $existing->token_verifikasi;
            $tglTerbit = $existing->tgl_terbit;
            $validUntil = $existing->tgl_berlaku_hingga;
            $keperluan = $existing->keperluan ?: $keperluan;
        } else {
            $format = $settings['BebasPustaka_NomorFormat'] ?? 'BP-{YYYYMMDD}-{SEQ}';
            $seqDigits = max(1, (int) ($settings['BebasPustaka_NomorSeqDigit'] ?? 3));
            $countToday = (int) $db->table('bebas_pustaka_log')->where('DATE(tgl_terbit)', date('Y-m-d'))->countAllResults();
            $nextSeq = $countToday + 1;
            do {
                $seqStr = str_pad((string) $nextSeq, $seqDigits, '0', STR_PAD_LEFT);
                $nomorSurat = str_replace(
                    ['{YYYY}', '{MM}', '{DD}', '{YYYYMMDD}', '{SEQ}'],
                    [date('Y'), date('m'), date('d'), date('Ymd'), $seqStr],
                    $format
                );
                $existsNomor = $db->table('bebas_pustaka_log')->where('nomor_surat', $nomorSurat)->countAllResults() > 0;
                $nextSeq++;
            } while ($existsNomor);

            $token = bin2hex(random_bytes(16));
            $tglTerbit = $now;
            $db->table('bebas_pustaka_log')->insert([
                'nomor_surat'        => $nomorSurat,
                'member_id'          => $anggota->ID,
                'no_anggota'         => $anggota->MemberNo,
                'nama'               => $anggota->Fullname ?? ($anggota->FullName ?? ''),
                'identitas'          => $anggota->IdentityNo,
                'tipe_subjek'        => 'anggota',
                'keperluan'          => $keperluan,
                'tgl_terbit'         => $tglTerbit,
                'tgl_berlaku_hingga' => $validUntil,
                'pejabat_nama'       => $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan',
                'pejabat_nip'        => $settings['BebasPustaka_PejabatNIP'] ?? '-',
                'pejabat_jabatan'    => $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan',
                'petugas'            => $petugas,
                'token_verifikasi'   => $token,
                'status'             => 'aktif',
                'created_at'         => $now,
                'updated_at'         => $now,
            ]);
            $logId = (int) $db->insertID();
        }

        // 4. Catat TanggalBebasPustaka (& ubah StatusAnggota_id ke 6 bila diminta & tersedia)
        $memberUpdate = [
            'TanggalBebasPustaka' => $now,
            'UpdateDate'          => $now,
        ];
        $newStatusId = (int) ($anggota->StatusAnggota_id ?? 3);
        $newStatusNama = null;
        if ($lockMember) {
            $statusBp = $db->table('status_anggota')->where('id', 6)->get()->getRow();
            if ($statusBp) {
                $memberUpdate['StatusAnggota_id'] = 6;
                $newStatusId = 6;
                $newStatusNama = $statusBp->Nama;
            }
        }
        $db->table('members')->where('ID', $anggota->ID)->update($memberUpdate);

        if ($newStatusNama === null) {
            $stRow = $db->table('status_anggota')->where('id', $newStatusId)->get()->getRow();
            $newStatusNama = $stRow->Nama ?? '';
        }

        $verifyUrl = base_url('anggota/bebas-pustaka/verify/' . $token);
        return $this->respond([
            'status'  => true,
            'message' => 'Surat Bebas Pustaka berhasil diterbitkan.',
            'data'    => [
                'id'                 => $logId,
                'member_id'          => (int) $anggota->ID,
                'member_no'          => $anggota->MemberNo,
                'nomor_surat'        => $nomorSurat,
                'keperluan'          => $keperluan,
                'tgl_terbit'         => $tglTerbit,
                'tgl_berlaku_hingga' => $validUntil,
                'token_verifikasi'   => $token,
                'verify_url'         => $verifyUrl,
                'pdf_url'            => $verifyUrl . '?pdf=1',
                'status_id'          => $newStatusId,
                'status_nama'        => $newStatusNama,
            ],
        ]);
    }

    /**
     * Upload / perbarui foto profil anggota.
     * Endpoint: POST api/mobile/member/{idOrNo}/photo
     */
    public function uploadPhoto($memberIdOrNo = null)
    {
        if (empty($memberIdOrNo)) {
            return $this->failValidationErrors('ID atau Nomor Anggota wajib diisi.');
        }

        $db = db_connect();
        $builder = $db->table('members')->where('IsKeranjang', 0);
        if (ctype_digit((string) $memberIdOrNo)) {
            $builder->groupStart()->where('ID', (int) $memberIdOrNo)->orWhere('MemberNo', (string) $memberIdOrNo)->groupEnd();
        } else {
            $builder->where('MemberNo', (string) $memberIdOrNo);
        }
        $member = $builder->get()->getRow();
        if (!$member) {
            return $this->failNotFound('Anggota tidak ditemukan.');
        }

        $file = $this->request->getFile('photo');
        if (!$file || !$file->isValid()) {
            return $this->failValidationErrors('File foto tidak valid / tidak dikirim.');
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        if (!in_array(strtolower($file->getMimeType()), $allowed, true)) {
            return $this->failValidationErrors('Format foto harus JPG, PNG, atau WEBP.');
        }

        $uploadDir = FCPATH . 'uploads/anggota';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }
        $ext = strtolower($file->getExtension() ?: 'jpg');
        $newName = 'member_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $member->MemberNo) . '_' . time() . '.' . $ext;
        if (!$file->move($uploadDir, $newName)) {
            return $this->failServerError('Gagal menyimpan foto anggota.');
        }

        $db->table('members')->where('ID', $member->ID)->update([
            'PhotoUrl'   => $newName,
            'UpdateDate' => date('Y-m-d H:i:s'),
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Foto anggota berhasil diunggah',
            'data'    => [
                'member_id'  => (int) $member->ID,
                'member_no'  => $member->MemberNo,
                'photo_file' => $newName,
                'photo_url'  => base_url('uploads/anggota/' . $newName),
            ],
        ]);
    }

    /**
     * Ekstrak data identitas dari foto KTP / Kartu Pelajar / KIA / SIM via AI Vision.
     * Endpoint: POST api/mobile/member/ocr-identity
     */
    public function ocrIdentity()
    {
        $file = $this->request->getFile('image');
        if (!$file || !$file->isValid()) {
            return $this->failValidationErrors('File foto identitas tidak ditemukan.');
        }

        $mime = strtolower($file->getMimeType() ?: 'image/jpeg');
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        if (!in_array($mime, $allowed, true)) {
            return $this->failValidationErrors('Format gambar harus JPG, PNG, atau WEBP.');
        }
        if ($mime === 'image/jpg') {
            $mime = 'image/jpeg';
        }

        $rawBytes = @file_get_contents($file->getTempName());
        if (!$rawBytes) {
            return $this->failServerError('Gagal membaca berkas gambar.');
        }
        $b64 = base64_encode($rawBytes);

        $prompt = "Ekstrak data dari foto kartu identitas Indonesia (KTP / Kartu Pelajar / Kartu Mahasiswa / KIA / SIM) ini. "
            . "Kembalikan HANYA JSON murni tanpa penjelasan: "
            . "{\"identity_no\": \"NIK/NISN/NIM angka/kode\", "
            . "\"fullname\": \"Nama lengkap huruf kapital rapi\", "
            . "\"place_of_birth\": \"Kota tempat lahir\", "
            . "\"date_of_birth\": \"YYYY-MM-DD (kosongkan jika tidak terbaca)\", "
            . "\"sex_id\": 1, "
            . "\"address\": \"Alamat lengkap dalam satu baris\"} "
            . "Catatan: sex_id = 1 untuk Laki-laki, 2 untuk Perempuan, 0 jika tidak tertulis.";

        $textResult = null;
        $geminiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($geminiKey !== '') {
            $model = trim((string) env('GEMINI_MODEL', 'gemini-2.0-flash')) ?: 'gemini-2.0-flash';
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$geminiKey}";
            $payload = [
                'contents' => [[
                    'parts' => [
                        ['text' => $prompt],
                        ['inline_data' => ['mime_type' => $mime, 'data' => $b64]],
                    ],
                ]],
                'generationConfig' => ['temperature' => 0.1, 'maxOutputTokens' => 400],
            ];
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT        => 10,
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && $resp) {
                $decoded = json_decode($resp, true);
                $textResult = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;
            }
        }

        // Fallback ke OpenRouter Vision bila Gemini tidak merespons
        if (empty($textResult)) {
            $orKey = trim((string) env('OPENROUTER_API_KEY', ''));
            if ($orKey !== '') {
                $visionModels = array_values(array_unique(array_filter([
                    trim((string) env('OPENROUTER_VISION_MODEL', '')),
                    'google/gemini-2.5-flash-lite',
                    'openai/gpt-4o-mini',
                ])));
                foreach ($visionModels as $visionModel) {
                    $ch = curl_init();
                    curl_setopt_array($ch, [
                        CURLOPT_URL            => 'https://openrouter.ai/api/v1/chat/completions',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_POST           => true,
                        CURLOPT_POSTFIELDS     => json_encode([
                            'model' => $visionModel,
                            'messages' => [[
                                'role' => 'user',
                                'content' => [
                                    ['type' => 'text', 'text' => $prompt],
                                    ['type' => 'image_url', 'image_url' => ['url' => "data:{$mime};base64,{$b64}"]],
                                ],
                            ]],
                            'temperature' => 0.1,
                            'max_tokens' => 400,
                        ]),
                        CURLOPT_HTTPHEADER     => [
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $orKey,
                            'HTTP-Referer: ' . base_url(),
                        ],
                        CURLOPT_TIMEOUT        => 20,
                    ]);
                    $resp = curl_exec($ch);
                    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    if ($code === 200 && $resp) {
                        $decoded = json_decode($resp, true);
                        $candidate = $decoded['choices'][0]['message']['content'] ?? null;
                        if (!empty($candidate)) {
                            $textResult = $candidate;
                            break;
                        }
                    }
                }
            }
        }

        if (empty($textResult)) {
            return $this->failServerError('Layanan pembaca kartu (OCR AI) sedang tidak dapat diakses.');
        }

        $clean = trim($textResult);
        $clean = preg_replace('/^```(json)?\s*\n?/', '', $clean);
        $clean = preg_replace('/\n?```$/', '', $clean);
        if (preg_match('/\{[\s\S]*\}/', $clean, $m)) {
            $clean = $m[0];
        }
        $parsed = json_decode($clean, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
            return $this->failServerError('Gagal membaca teks kartu identitas, pastikan foto jelas dan tidak silau.');
        }

        $sexId = (int) ($parsed['sex_id'] ?? 0);
        return $this->respond([
            'status'  => true,
            'message' => 'Kartu identitas berhasil dibaca',
            'data'    => [
                'identity_no'    => trim((string) ($parsed['identity_no'] ?? '')),
                'fullname'       => trim((string) ($parsed['fullname'] ?? '')),
                'place_of_birth' => trim((string) ($parsed['place_of_birth'] ?? '')),
                'date_of_birth'  => trim((string) ($parsed['date_of_birth'] ?? '')),
                'sex_id'         => in_array($sexId, [1, 2], true) ? $sexId : null,
                'address'        => trim((string) ($parsed['address'] ?? '')),
            ],
        ]);
    }
}
