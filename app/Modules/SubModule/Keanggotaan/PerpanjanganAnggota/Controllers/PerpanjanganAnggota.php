<?php

namespace PerpanjanganAnggota\Controllers;

use \CodeIgniter\Files\File;

class PerpanjanganAnggota extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    // public $anggotaModel;
    public $anggotaModel;
    public $perpanjanganModel;
    public $uploadPath;
    public $modulePath;

    function __construct()
    {
        $this->perpanjanganModel = new \PerpanjanganAnggota\Models\PerpanjanganAnggotaModel();
        $this->anggotaModel = new \Anggota\Models\AnggotaModel();
        $this->uploadPath = ROOTPATH . 'public/uploads/';
        $this->modulePath = ROOTPATH . 'public/uploads/perpanjangan-anggota/';

        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath);
        }

        if (!file_exists($this->modulePath)) {
            mkdir($this->modulePath);
        }
        helper('adminigniter');
        helper('reference');
        helper('anggota');
        helper('tgl_indo');
        helper('url');
        helper('thumbnail');
    }
    public function index()
    {
        $this->data['title'] = 'Daftar Perpanjangan Anggota';
        return view('PerpanjanganAnggota\Views\list', $this->data);
    }
    public function create()
    {
        $this->data['title'] = 'Tambah PerpanjanganAnggota';

        $this->validation->setRules([
            'Member_id' => ['label' => 'Anggota', 'rules' => 'required'],
            'EndDate' => ['label' => 'Tanggal Berakhir', 'rules' => 'required'],
            'Jenisanggota_id' => ['label' => 'Jenis Anggota', 'rules' => 'required'],
        ]);
        if ($this->request->getPost() && $this->validation->withRequest($this->request)->run()) {
            $member_ids = (array) $this->request->getPost('Member_id');
            $biaya      = $this->request->getPost('biaya');
            $keterangan = $this->request->getPost('Keterangan');
            $endDate    = $this->request->getPost('EndDate');
            $jenisId    = $this->request->getPost('Jenisanggota_id');
            $fakultasId = $this->request->getPost('Fakultas_id');
            $jurusanId  = $this->request->getPost('Jurusan_id');
            $isLunas    = $this->request->getPost('is_lunas') ? 1 : 0;

            $db = \Config\Database::connect();
            $db->transStart();

            foreach ($member_ids as $id_anggota) {
                $save_data = [
                    'Member_id'       => $id_anggota,
                    'Tanggal'         => $endDate,
                    'biaya'           => $biaya,
                    'Keterangan'      => $keterangan,
                    'IsLunas'         => $isLunas,
                    'Branch_id'       => branch_id(),
                    'UpdateBy'        => user_id(),
                ];

                $newPerpanjanganId = $this->perpanjanganModel->insert($save_data, true); // true = return insert ID

                if ($newPerpanjanganId !== false && $newPerpanjanganId > 0) {
                    $data = [
                        'EndDate' => $endDate,
                        'JenisAnggota_id' => $jenisId
                    ];

                    if ($jenisId == '12') {
                        $data['Fakultas_id'] = $fakultasId;
                        $data['Jurusan_id'] = $jurusanId;
                    }

                    $this->anggotaModel->update($id_anggota, $data);
                }
            }

            $db->transComplete();

            if ($db->transStatus() !== false) {
                session()->setFlashdata('swal_icon', 'success');
                session()->setFlashdata('swal_title', 'Berhasil');
                session()->setFlashdata('swal_text', 'Perpanjangan anggota berhasil disimpan');
                return redirect()->to('/perpanjangan-anggota');
            } else {
                session()->setFlashdata('swal_icon', 'error');
                session()->setFlashdata('swal_title', 'Gagal');
                session()->setFlashdata('swal_text', 'Perpanjangan anggota gagal disimpan');
                echo view('PerpanjanganAnggota\Views\add', $this->data);
            }
        } else {
            $this->data['redirect'] = base_url('perpanjangan-anggota/create');
            set_message('message', $this->validation->getErrors() ? $this->validation->listErrors() : $this->session->getFlashdata('message'));
            echo view('PerpanjanganAnggota\Views\add', $this->data);
        }
    }

    public function edit(int $id = null)
    {
        $this->data['title'] = 'Ubah PerpanjanganAnggota';
        $perpanjangananggota = $this->anggotaModel->find($id);
        $this->data['perpanjangananggota'] = $perpanjangananggota;

        $this->validation->setRule('name', 'Nama', 'required');
        if ($this->request->getPost()) {
            if ($this->validation->withRequest($this->request)->run()) {
                $slug = url_title($this->request->getPost('name'), '-', TRUE);
                $update_data = [
                    'name' => $this->request->getPost('name'),
                    'slug' => $slug,
                    'sort' => $this->request->getPost('sort'),
                    'description' => $this->request->getPost('description'),
                    'updated_by' => user_id(),
                ];

                $perpanjanganUpdate = $this->anggotaModel->update($id, $update_data);

                if ($perpanjanganUpdate) {
                    session()->setFlashdata('swal_icon', 'success');
                    session()->setFlashdata('swal_title', 'Berhasil');
                    session()->setFlashdata('swal_text', 'Perpanjangan anggota berhasil diubah');
                    return redirect()->to('/perpanjangan-anggota');
                } else {
                    session()->setFlashdata('swal_icon', 'error');
                    session()->setFlashdata('swal_title', 'Gagal');
                    session()->setFlashdata('swal_text', 'Perpanjangan anggota gagal diubah');
                    return redirect()->to('/perpanjangan-anggota/edit/' . $id);
                }
            }
        }


        $this->data['redirect'] = base_url('perpanjangan-anggota/edit/' . $id);
        echo view('PerpanjanganAnggota\Views\update', $this->data);
    }

    public function delete(int $id = 0)
    {
        if (!$id) {
            session()->setFlashdata('swal_icon', 'error');
            session()->setFlashdata('swal_title', 'Gagal');
            session()->setFlashdata('swal_text', 'ID tidak ditemukan');
            return redirect()->to('/perpanjangan-anggota');
        }
        $perpanjanganDelete = $this->perpanjanganModel->delete($id);
        if ($perpanjanganDelete) {
            session()->setFlashdata('swal_icon', 'success');
            session()->setFlashdata('swal_title', 'Berhasil');
            session()->setFlashdata('swal_text', 'Perpanjangan anggota berhasil dihapus');
        } else {
            session()->setFlashdata('swal_icon', 'error');
            session()->setFlashdata('swal_title', 'Gagal');
            session()->setFlashdata('swal_text', 'Perpanjangan anggota gagal dihapus');
        }
        return redirect()->to('/perpanjangan-anggota');
    }

    public function apply_status($id)
    {
        $field = $this->request->getGet('field');
        $value = $this->request->getGet('value');

        $perpanjanganUpdate = $this->anggotaModel->update($id, array($field => $value));

        if ($perpanjanganUpdate) {
            set_message('toastr_msg', ' PerpanjanganAnggota berhasil diubah');
            set_message('toastr_type', 'success');
        } else {
            set_message('toastr_msg', ' PerpanjanganAnggota gagal diubah');
            set_message('toastr_type', 'warning');
        }
        return redirect()->to('/perpanjangan-anggota');
    }

    public function membersFilter()
    {
        $db = \Config\Database::connect('data');
        $statusExp = trim((string) ($this->request->getGet('status_exp') ?? 'expired'));
        $jenisId   = (int) ($this->request->getGet('jenis_id') ?? 0);
        $school    = trim((string) ($this->request->getGet('school') ?? ''));
        $q         = trim((string) ($this->request->getGet('q') ?? ''));
        $today     = date('Y-m-d');
        $soonDate  = date('Y-m-d', strtotime('+30 days'));

        $builder = $db->table('members m')
            ->select('m.ID, m.MemberNo, m.Fullname, m.EndDate, m.InstitutionName, m.JenisAnggota_id, m.StatusAnggota_id, ja.jenisanggota, ja.MasaBerlakuAnggota, sa.Nama as status_nama')
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->join('status_anggota sa', 'sa.id = m.StatusAnggota_id', 'left')
            ->where('m.IsKeranjang', 0);

        if (function_exists('branch_id') && branch_id()) {
            $builder->where('m.Branch_id', branch_id());
        }
        if ($jenisId > 0) {
            $builder->where('m.JenisAnggota_id', $jenisId);
        }
        if ($school !== '') {
            $builder->where('m.InstitutionName', $school);
        }
        if ($statusExp === 'expired') {
            $builder->where('m.EndDate <', $today);
        } elseif ($statusExp === 'soon_30') {
            $builder->where('m.EndDate >=', $today)->where('m.EndDate <=', $soonDate);
        } elseif ($statusExp === 'active') {
            $builder->where('m.EndDate >=', $today);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('m.Fullname', $q)
                ->orLike('m.MemberNo', $q)
                ->orLike('m.IdentityNo', $q)
                ->orLike('m.InstitutionName', $q)
                ->groupEnd();
        }

        $rows = $builder->orderBy('m.EndDate', 'ASC')->limit(500)->get()->getResultArray();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    public function bulkExtend()
    {
        $memberIds = (array) ($this->request->getPost('member_ids') ?? []);
        $dateMode  = trim((string) ($this->request->getPost('date_mode') ?? 'auto'));
        $fixedDate = trim((string) ($this->request->getPost('end_date') ?? ''));
        $jenisId   = trim((string) ($this->request->getPost('jenis_anggota_id') ?? 'keep'));
        $biaya     = (float) ($this->request->getPost('biaya') ?? 0);
        $isLunas   = $this->request->getPost('is_lunas') ? 1 : 0;
        $ket       = trim((string) ($this->request->getPost('keterangan') ?? 'Perpanjangan massal'));

        if (empty($memberIds)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pilih minimal satu anggota.']);
        }
        if ($dateMode === 'fixed' && $fixedDate === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Tanggal berakhir baru wajib diisi untuk mode tanggal tetap.']);
        }

        $db = \Config\Database::connect('data');
        $today = date('Y-m-d');
        $db->transStart();
        $count = 0;

        foreach ($memberIds as $rawId) {
            $id = (int) $rawId;
            if ($id <= 0) continue;

            $member = $db->table('members m')
                ->select('m.ID, m.EndDate, m.JenisAnggota_id, ja.MasaBerlakuAnggota')
                ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
                ->where('m.ID', $id)
                ->get()->getRowArray();
            if (!$member) continue;

            $targetJenisId = ($jenisId !== 'keep' && (int) $jenisId > 0)
                ? (int) $jenisId
                : (int) ($member['JenisAnggota_id'] ?? 0);

            if ($dateMode === 'fixed') {
                $newEndDate = $fixedDate;
            } else {
                $masaHari = 365;
                if ($targetJenisId > 0) {
                    $ja = $db->table('jenis_anggota')->select('MasaBerlakuAnggota')->where('id', $targetJenisId)->get()->getRow();
                    if ($ja && (int) $ja->MasaBerlakuAnggota > 0) {
                        $masaHari = (int) $ja->MasaBerlakuAnggota;
                    }
                }
                $oldEnd = !empty($member['EndDate']) ? substr((string) $member['EndDate'], 0, 10) : $today;
                $baseDate = ($oldEnd > $today) ? $oldEnd : $today;
                $newEndDate = date('Y-m-d', strtotime($baseDate . ' +' . $masaHari . ' days'));
            }

            $this->perpanjanganModel->insert([
                'Member_id'  => $id,
                'Tanggal'    => $newEndDate,
                'biaya'      => $biaya,
                'Keterangan' => $ket ?: 'Perpanjangan massal',
                'IsLunas'    => $isLunas,
                'Branch_id'  => function_exists('branch_id') ? branch_id() : 1,
                'UpdateBy'   => function_exists('user_id') ? user_id() : 1,
            ]);

            $upd = ['EndDate' => $newEndDate];
            if ($targetJenisId > 0) {
                $upd['JenisAnggota_id'] = $targetJenisId;
            }
            $this->anggotaModel->update($id, $upd);
            $count++;
        }

        $db->transComplete();
        if ($db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan perpanjangan massal.']);
        }
        return $this->response->setJSON(['success' => true, 'message' => "$count anggota berhasil diperpanjang."]);
    }
}