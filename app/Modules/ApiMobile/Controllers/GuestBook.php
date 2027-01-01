<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class GuestBook extends ResourceController
{
    use ResponseTrait;

    public function checkin()
    {
        $db = db_connect();

        $memberId = $this->request->getVar('member_id');
        $memberNo = $this->request->getVar('member_no');
        $roomCode = $this->request->getVar('room_code');

        $location = $db->table('locations')
            ->select('ID, Branch_id')
            ->where('Code', $roomCode)
            ->where('active', 1)
            ->get()->getRowArray();
        $locationId = $location ? $location['ID'] : null;
        $branchId = $location ? $location['Branch_id'] : null;

        // If member_no provided, look up member_id
        if (!$memberId && $memberNo) {
            $lookup = $db->table('members')
                ->select('ID')->where('MemberNo', $memberNo)
                ->get()->getRowArray();
            $memberId = $lookup ? $lookup['ID'] : null;
        }

        if ($memberId) {
            $member = $db->table('members')
                ->select('ID, MemberNo, Fullname, Job_id, EducationLevel_id, Address')
                ->where('ID', $memberId)
                ->get()->getRowArray();

            if (!$member) {
                return $this->failNotFound('Anggota tidak ditemukan');
            }

            $data = [
                'NoAnggota' => $member['MemberNo'],
                'Nama' => $member['Fullname'],
                'Profesi_id' => $member['Job_id'] ?? null,
                'PendidikanTerakhir_id' => $member['EducationLevel_id'] ?? null,
                'Alamat' => $member['Address'] ?? null,
                'Location_Id' => $locationId,
                'Branch_id' => $branchId,
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateTerminal' => $this->request->getIPAddress(),
                'active' => 1,
            ];
        } else {
            $rules = ['name' => 'required|min_length[2]|max_length[255]'];
            if (!$this->validate($rules)) {
                return $this->failValidationErrors($this->validator->getErrors());
            }

            $data = [
                'Nama' => $this->request->getVar('name'),
                'HP' => $this->request->getVar('phone'),
                'Alamat' => $this->request->getVar('institution'),
                'Location_Id' => $locationId,
                'Branch_id' => $branchId,
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateTerminal' => $this->request->getIPAddress(),
                'active' => 1,
            ];
        }

        $db->table('memberguesses')->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Check-in berhasil',
            'data' => ['id' => $db->insertID()] + $data,
        ]);
    }

    public function checkout()
    {
        return $this->respond([
            'status' => true,
            'message' => 'Check-out tidak tersedia untuk sistem ini',
        ]);
    }

    public function today()
    {
        $db = db_connect();
        $today = date('Y-m-d');
        $guests = $db->table('memberguesses mg')
            ->select("
                mg.ID as id, mg.Nama as name, mg.NoAnggota as member_no,
                mg.HP as phone, mg.Alamat as institution, mg.CreateDate as checkin,
                l.Code as room_code
            ")
            ->join('locations l', 'l.ID = mg.Location_Id', 'left')
            ->where('DATE(mg.CreateDate)', $today)
            ->orderBy('mg.CreateDate', 'DESC')
            ->limit(50)
            ->get()->getResultArray();

        $total = $db->table('memberguesses')
            ->where('DATE(CreateDate)', $today)
            ->countAllResults();

        // Also count groupguesses for total
        $totalGroup = $db->table('groupguesses')
            ->where('DATE(CreateDate)', $today)
            ->selectSum('CountPersonel', 'total')
            ->get()->getRowArray();

        $groupTotal = (int)($totalGroup['total'] ?? 0);

        return $this->respond([
            'status' => true,
            'data' => [
                'total' => $total + $groupTotal,
                'active' => $total,
                'guests' => $guests,
            ],
        ]);
    }

    public function rooms()
    {
        $db = db_connect();
        $rows = $db->table('locations')
            ->select('Code, Name')
            ->where('active', 1)
            ->orderBy('Name', 'ASC')
            ->get()->getResultArray();

        $rooms = array_map(fn($r) => ['code' => $r['Code'], 'name' => $r['Name']], $rows);

        return $this->respond([
            'status' => true,
            'data' => $rooms,
        ]);
    }

    public function publicCheckin()
    {
        $db = db_connect();
        $memberNo = $this->request->getVar('member_no');
        $roomCode = $this->request->getVar('room_code');

        $location = $db->table('locations')
            ->select('ID, Branch_id')
            ->where('Code', $roomCode)
            ->where('active', 1)
            ->get()->getRowArray();
        $locationId = $location ? $location['ID'] : null;
        $branchId = $location ? $location['Branch_id'] : null;

        if ($memberNo) {
            $member = $db->table('members')
                ->select('ID, MemberNo, Fullname, Job_id, EducationLevel_id, Address')
                ->where('MemberNo', $memberNo)
                ->get()->getRowArray();

            if (!$member) {
                return $this->failNotFound('Anggota tidak ditemukan');
            }

            $data = [
                'NoAnggota' => $member['MemberNo'],
                'Nama' => $member['Fullname'],
                'Profesi_id' => $member['Job_id'] ?? null,
                'PendidikanTerakhir_id' => $member['EducationLevel_id'] ?? null,
                'Alamat' => $member['Address'] ?? null,
                'Location_Id' => $locationId,
                'Branch_id' => $branchId,
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateTerminal' => $this->request->getIPAddress(),
                'active' => 1,
            ];
        } else {
            $rules = [
                'name' => 'required|min_length[2]|max_length[255]',
                'phone' => 'required|min_length[8]|max_length[20]',
            ];
            if (!$this->validate($rules)) {
                return $this->failValidationErrors($this->validator->getErrors());
            }

            $data = [
                'Nama' => $this->request->getVar('name'),
                'HP' => $this->request->getVar('phone'),
                'Alamat' => $this->request->getVar('institution'),
                'Location_Id' => $locationId,
                'Branch_id' => $branchId,
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateTerminal' => $this->request->getIPAddress(),
                'active' => 1,
            ];
        }

        $db->table('memberguesses')->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Check-in berhasil',
            'data' => ['id' => $db->insertID()] + $data,
        ]);
    }
}
