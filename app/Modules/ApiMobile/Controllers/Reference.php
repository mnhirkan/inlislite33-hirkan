<?php

namespace ApiMobile\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;

class Reference extends Controller
{
    use ResponseTrait;

    public function index($table = null)
    {
        $allowed = [
            'jenis_anggota' => ['id', 'jenisanggota as name'],
            'status_anggota' => ['id', 'Nama as name'],
            'collectionstatus' => ['ID as id', 'Name as name'],
            'collectionrules' => ['ID as id', 'Name as name'],
            'collectioncategorys' => ['ID as id', 'Name as name, Code'],
            'collectionmedias' => ['ID as id', 'Name as name'],
            'collectionsources' => ['ID as id', 'Name as name'],
            'partners' => ['ID as id', 'Name as name'],
            'location_library' => ['ID as id', 'Code, Name as name'],
            'locations' => ['ID as id', 'Code, Name as name'],
            'currency' => ['Currency as id', 'Description as name'],
            'jenis_pelanggaran' => ['ID as id', 'JenisPelanggaran as name'],
            'jenis_denda' => ['ID as id', 'Code, Name as name'],
            'worksheets' => ['ID as id', 'Name as name'],
        ];

        // Referensi statis: tidak berasal dari tabel, nilainya tetap.
        // Dipakai karena sebagian nilai enum di schema tidak punya tabel master.
        $static = [
            'sex' => [
                ['id' => 1, 'name' => 'Laki-laki'],
                ['id' => 2, 'name' => 'Perempuan'],
            ],
        ];

        if (isset($static[$table])) {
            return $this->respond([
                'status' => true,
                'data' => $static[$table],
            ]);
        }

        if (!isset($allowed[$table])) {
            return $this->failNotFound('Referensi tidak ditemukan');
        }

        try {
            $db = db_connect();
            $data = $db->table($table)
                ->select(implode(',', $allowed[$table]))
                ->get()->getResultArray();
        } catch (\Throwable $e) {
            log_message('error', '[API-MOBILE] reference/' . $table . ': ' . $e->getMessage());

            return $this->failNotFound('Referensi tidak tersedia');
        }

        return $this->respond([
            'status' => true,
            'data' => $data,
        ]);
    }


    public function memberSearch()
    {
        $rules = ['keyword' => 'required|min_length[2]'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $keyword = $this->request->getVar('keyword');
        $limit = (int)($this->request->getVar('limit') ?: 20);

        $db = db_connect();
        $results = $db->table('members m')
            ->select("
                m.ID, m.MemberNo, m.Fullname, m.Phone, m.IdentityNo,
                ja.jenisanggota as member_type
            ")
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->where('m.IsKeranjang', 0)
            ->groupStart()
                ->like('m.Fullname', $keyword)
                ->orLike('m.MemberNo', $keyword)
                ->orLike('m.IdentityNo', $keyword)
            ->groupEnd()
            ->orderBy('m.Fullname', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'data' => $results,
        ]);
    }

    public function globalSearch()
    {
        $rules = ['keyword' => 'required|min_length[2]'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $keyword = trim((string)$this->request->getVar('keyword'));
        $limit = (int)($this->request->getVar('limit') ?: 15);
        $db = db_connect();

        $members = $db->table('members m')
            ->select("m.ID as id, 'member' as type, m.MemberNo as code, m.Fullname as title, ja.jenisanggota as subtitle, m.Phone as extra")
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->where('m.IsKeranjang', 0)
            ->groupStart()
                ->like('m.Fullname', $keyword)
                ->orLike('m.MemberNo', $keyword)
            ->groupEnd()
            ->orderBy('m.Fullname', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();

        $catalogs = $db->table('catalogs cat')
            ->select("cat.ID as id, 'catalog' as type, cat.ControlNumber as code, cat.Title as title, cat.Author as subtitle, cat.PublishYear as extra")
            ->groupStart()
                ->like('cat.Title', $keyword)
                ->orLike('cat.Author', $keyword)
                ->orLike('cat.ISBN', $keyword)
                ->orLike('cat.ControlNumber', $keyword)
            ->groupEnd()
            ->orderBy('cat.Title', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();

        $loans = [];
        try {
            $loans = $db->table('loanloan ll')
                ->select("ll.ID as id, 'loan' as type, ll.MemberID as code, m.Fullname as title, ll.CollectionID as subtitle, ll.ActualDate as extra")
                ->join('members m', 'm.ID = ll.MemberID', 'left')
                ->where('ll.IsLunas', 0)
                ->groupStart()
                    ->like('m.Fullname', $keyword)
                    ->orLike('m.MemberNo', $keyword)
                    ->orLike('ll.CollectionID', $keyword)
                ->groupEnd()
                ->orderBy('ll.ID', 'DESC')
                ->limit($limit)
                ->get()->getResultArray();
        } catch (\Throwable $e) {
            // ignore
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'members' => $members,
                'catalogs' => $catalogs,
                'loans' => $loans,
            ]
        ]);
    }
}
