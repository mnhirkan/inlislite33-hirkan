<?php

namespace User\Controllers;

use Base\Models\BaseModel;
use Base\Models\BaseModelWithoutTimeStamps;

class User extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $userModel;
    public $groupModel;
    public $password;

    function __construct()
    {
        $this->userModel = new \User\Models\UserModel();
        $this->groupModel = new \Group\Models\GroupModel();

        $this->auth = \Myth\Auth\Config\Services::authentication();
        $this->authorize = \Myth\Auth\Config\Services::authorization();
        $this->password = new \Myth\Auth\Password();

        helper(['adminigniter', 'reference']);
        helper('anggota');
    }

    public function login()
    {
        echo "Auth Login";
    }

    public function index()
    {
        $uri = str_replace('index.php/', '', uri_string());
        $user_id = $user_id ?? login_id();

        // Cek authorization terlebih dahulu
        if (!checkAuthorization($uri, $user_id)) {
            // Redirect atau tampilkan error jika tidak memiliki akses
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Access Denied');
            // atau: return redirect()->to('/access-denied');
        }
        $groups = $this->groupModel->findAll();
        $slug = $this->request->getGet('slug') ?? '';
        $branch_id = $this->request->getGet('branch_id') ?? '';

        if (empty($slug) && !empty($groups)) {
            return redirect()->to(base_url('user/index?slug=semua'));
        }

        $this->data['title'] = 'User';
        $this->data['groups'] = $groups;
        $this->data['slug'] = $slug;
        $db = db_connect('default');
        $builder = $db->table('users as a')
            ->select('a.id, a.username, a.email, concat(a.first_name, " ", a.last_name) as full_name, a.first_name, a.last_name, a.active, a.updated_at');
        if ($slug === 'semua') {
            // no filter
        } elseif (!empty($slug)) {
            $builder->join('auth_groups_users as gu', 'gu.user_id = a.id', 'inner')
                ->join('auth_groups as g', 'g.id = gu.group_id', 'inner')
                ->where('g.name', $slug)
                ->groupBy('a.id');
        } else {
            $builder->where('a.id <', 0);
        }
        $this->data['users'] = $builder->get()->getResult();
        // Load groups for each user
        foreach ($this->data['users'] as $user) {
            $userModel = new \User\Models\UserModel();
            $user->groups = $userModel->getGroups($user->id);
        }
        unset($userModel);

        echo view('User\Views\list', $this->data);
    }

    public function profile()
    {
        if (is_member('anggota')) {
            $this->memberProfile();
            return;
        }
        $this->detail(user_id(), true);
    }

    protected function memberProfile()
    {
        $id                          = user_id();
        $this->data['title']         = 'Pengaturan Profil';
        $this->data['user']          = $this->userModel->find($id);
        $this->data['groups']        = $this->groupModel->orderBy('id')->findAll();
        $this->data['currentGroups'] = $this->userModel->getGroups($id);
        $this->data['is_profile']    = true;
        $this->data                  = array_merge($this->data, $this->memberDashboardContext());

        echo view('User\Views\member_profile', $this->data);
    }

    /**
     * Data pendukung untuk chrome area anggota (header, sidebar, status pelanggaran).
     */
    protected function memberDashboardContext(): array
    {
        $currentUser = user();
        $member_no   = $currentUser->username;
        $member      = get_member($member_no);
        $jenis       = $member ? get_member_type($member->JenisAnggota_id) : null;
        $pelanggaran = $member ? get_pelanggaran($member->ID) : [];

        $max_pinjam = (int) ($jenis->MaxPinjamKoleksi ?? 0);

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

        $db       = db_connect();
        $row_logo = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();

        return [
            'user'              => $currentUser,
            'member'            => $member,
            'anggota'           => $anggota,
            'jenis_anggota'     => $jenis,
            'logo'              => $row_logo->Value ?? '',
            'pelanggaran_badge' => count($pelanggaran),
        ];
    }
    public function detail(int $id, $is_profile = false)
    {
        $this->data['title'] = ($is_profile) ? 'Profil Saya' : 'Detail User';
        $user = $this->userModel->find($id);
        $groups = $this->groupModel->orderBy('id')->findAll();
        $currentGroups = $this->userModel->getGroups($id);

        $this->data['user'] = $user;
        $this->data['groups'] = $groups;
        $this->data['currentGroups'] = $currentGroups;
        $this->data['is_profile'] = $is_profile;

        echo view('User\Views\profile', $this->data);
    }
    public function delete(int $id = 0)
    {
        if (!$id) {
            set_message('toastr_msg', 'Sorry you have to provide parameter (id)');
            set_message('toastr_type', 'error');
            return redirect()->to('/home');
        }

        $targetUser = $this->userModel->find($id);
        if ($targetUser && strtolower(trim((string) ($targetUser->username ?? ''))) === 'hirkan') {
            set_message('toastr_msg', 'Akun utama (hirkan) dilindungi sistem dan tidak dapat dihapus.');
            set_message('toastr_type', 'error');
            return redirect()->to('/user');
        }

        $userDelete = $this->userModel->delete($id);
        if ($userDelete) {
            reloadPermission();
            set_message('toastr_msg', 'User berhasil dihapus');
            set_message('toastr_type', 'success');
            return redirect()->to('/user');
        } else {
            set_message('toastr_msg', 'User failed to delete');
            set_message('toastr_type', 'warning');
            set_message('message', 'Error');
            return redirect()->to('/user');
        }
    }

    public function enable(int $id, string $code = '')
    {
        $activation = false;
        if ($code) {
            $activation = $this->userModel->update($id, array('active' => 1));
        } else if (is_member('admin')) {
            $activation = $this->userModel->update($id, array('active' => 1));
        }

        if ($activation) {
            reloadPermission();
            set_message('toastr_msg', 'User berhasil diaktifkan');
            set_message('toastr_type', 'success');
            return redirect()->to('/user');
        } else {
            set_message('toastr_msg', 'User gagal diaktifkan');
            set_message('toastr_type', 'warning');
            set_message('message', 'User gagal diaktifkan');
            return redirect()->to('/user');
        }
    }

    public function disable(int $id)
    {
        $targetUser = $this->userModel->find($id);
        if ($targetUser && strtolower(trim((string) ($targetUser->username ?? ''))) === 'hirkan') {
            set_message('toastr_msg', 'Akun utama (hirkan) tidak dapat dinonaktifkan.');
            set_message('toastr_type', 'error');
            return redirect()->to('/user');
        }
        $deactivation = false;
        if (is_member('admin')) {
            $deactivation = $this->userModel->update($id, array('active' => 0));
        }

        if ($deactivation) {
            reloadPermission();
            set_message('toastr_msg', 'User berhasil dinonaktifkan');
            set_message('toastr_type', 'success');
            return redirect()->to('/user');
        } else {
            set_message('toastr_msg', 'User gagal dinonaktifkan');
            set_message('toastr_type', 'warning');
            set_message('message', 'User gagal dinonaktifkan');
            return redirect()->to('/user');
        }
    }

    public function change_password()
    {
        $this->data['title'] = 'Change Password';
        $this->validation->setRule('password_old', 'Password Lama', 'required');
        $this->validation->setRule('password', 'Password', 'required|min_length[8]|max_length[15]|regex_match[/^(?=.*[A-Z])(?=.*[!@#%])(?=.*[0-9])(?=.*[a-z]).{8,15}$/]');
        $this->validation->setRule('password_confirm', 'Konfirmasi Password', 'required|matches[password]');
        if (!$this->request->getPost() || $this->validation->withRequest($this->request)->run() === false) {
            $this->data['message'] = $this->validation->listErrors();
            if (is_member('anggota')) {
                $this->data = array_merge($this->data, $this->memberDashboardContext());
                echo view('User\Views\password\member_change', $this->data);
            } else {
                echo view('User\Views\password\change', $this->data);
            }
        } else {
            $username      = $this->session->get('username');
            $logged_in     = $this->session->get('logged_in');
            $password_hash = $this->password->hash($this->request->getPost('password'));
            $change        = $this->userModel->update($logged_in, array('password_hash' => $password_hash));
            if ($change) {
                session()->set('password', $this->request->getPost('password')); // update dulu passwordnya
                reloadPermission();
                set_message('toastr_msg', 'Password berhasil disimpan');
                set_message('toastr_type', 'success');
                return redirect()->back();
            } else {
                set_message('toastr_msg', 'Password gagal disimpan');
                set_message('toastr_type', 'warning');
                return redirect()->back();
            }
        }
    }


    public function apply_status($id)
    {
        $field  = $this->request->getGet('field') ?? '';
        $value  = $this->request->getGet('value') ?? '';
        $userUpdate = $this->userModel->update($id, array($field => $value));
        if ($userUpdate) {
            reloadPermission();
            set_message('toastr_msg', ' User berhasil diubah');
            set_message('toastr_type', 'success');
        } else {
            set_message('toastr_msg', ' User gagal diubah');
            set_message('toastr_type', 'warning');
        }
        return redirect()->to('/user');
    }

    /**
     * Simpan data profil anggota (analog dengan form data anggota):
     * No. HP/Whatsapp, Email, Alamat sesuai identitas & Alamat domisili.
     * Ditulis ke tabel members (bukan tabel users).
     */
    public function saveProfile()
    {
        if (! user()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'   => 401,
                'error'    => true,
                'messages' => ['error' => 'Silakan login terlebih dahulu'],
            ]);
        }

        $member = get_member(user()->username);
        if (! $member) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'   => 400,
                'error'    => true,
                'messages' => ['error' => 'Data anggota tidak ditemukan'],
            ]);
        }

        $post       = $this->request->getPost();
        $phone      = trim((string) ($post['Phone'] ?? ''));
        $email      = trim((string) ($post['Email'] ?? ''));
        $maxlen     = 255;

        // Alamat sesuai identitas (KTP)
        $update = [
            'Phone'      => $phone !== '' ? mb_substr($phone, 0, 100) : '',
            'Email'      => $email !== '' ? mb_substr($email, 0, 100) : '',
            'Address'    => mb_substr(trim((string) ($post['Address'] ?? '')), 0, $maxlen),
            'Province'   => mb_substr(trim((string) ($post['Province'] ?? '')), 0, $maxlen),
            'City'       => mb_substr(trim((string) ($post['City'] ?? '')), 0, $maxlen),
            'Kecamatan'  => mb_substr(trim((string) ($post['Kecamatan'] ?? '')), 0, 100),
            'Kelurahan'  => mb_substr(trim((string) ($post['Kelurahan'] ?? '')), 0, 100),
            'RT'         => mb_substr(trim((string) ($post['RT'] ?? '')), 0, 50),
            'RW'         => mb_substr(trim((string) ($post['RW'] ?? '')), 0, 50),
        ];

        // Alamat domisili
        $is_similar = ! empty($post['is_similar']);
        if ($is_similar) {
            $update['AddressNow']   = $update['Address'];
            $update['ProvinceNow']  = $update['Province'];
            $update['CityNow']      = $update['City'];
            $update['KecamatanNow'] = $update['Kecamatan'];
            $update['KelurahanNow'] = $update['Kelurahan'];
            $update['RTNow']        = $update['RT'];
            $update['RWNow']        = $update['RW'];
        } else {
            $update['AddressNow']   = mb_substr(trim((string) ($post['AddressNow'] ?? '')), 0, $maxlen);
            $update['ProvinceNow']  = mb_substr(trim((string) ($post['ProvinceNow'] ?? '')), 0, $maxlen);
            $update['CityNow']      = mb_substr(trim((string) ($post['CityNow'] ?? '')), 0, $maxlen);
            $update['KecamatanNow'] = mb_substr(trim((string) ($post['KecamatanNow'] ?? '')), 0, 100);
            $update['KelurahanNow'] = mb_substr(trim((string) ($post['KelurahanNow'] ?? '')), 0, 100);
            $update['RTNow']        = mb_substr(trim((string) ($post['RTNow'] ?? '')), 0, 50);
            $update['RWNow']        = mb_substr(trim((string) ($post['RWNow'] ?? '')), 0, 50);
        }

        $memberModel = new \Anggota\Models\AnggotaModel();
        $saved       = $memberModel->update($member->ID, $update);

        if (! $saved) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'   => 400,
                'error'    => true,
                'messages' => ['error' => 'Data profil anggota gagal disimpan. Coba lagi.'],
            ]);
        }

        // Sinkronkan No. HP & alamat ke tabel users (login) agar header/aksen tetap konsisten
        $this->userModel->update(user_id(), [
            'phone'   => $update['Phone'],
            'address' => $update['AddressNow'] !== '' ? $update['AddressNow'] : $update['Address'],
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'   => 201,
            'error'    => null,
            'messages' => ['success' => 'Data profil anggota berhasil disimpan'],
        ]);
    }

    public function permissions($user_id = null)
    {
        $this->data['title'] = 'Permission - User';
        $this->data['user'] = get_single('users', '*', 'id =' . $user_id);
        if (!$this->data['user']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $modelAuthUserPermissions = new BaseModelWithoutTimeStamps('auth_users_permissions');
        $this->validation->setRule('permissions', 'Permission', 'required');
        if ($this->request->getPost() && $this->validation->withRequest($this->request)->run()) {
            $modelAuthUserPermissions->where('user_id', $user_id)->delete();
            $permissions    = $this->request->getPost('permissions');
            $save_data      = [];
            foreach ($permissions as $permission_id => $data_arr) {
                $save_data[] = [
                    'user_id'       => $user_id,
                    'permission_id' => $permission_id,
                ];
            }
            if (!empty($save_data)) {
                if ($modelAuthUserPermissions->insertBatch($save_data)) {
                    reloadPermission();
                    set_message('toastr_msg', 'Permission berhasil disimpan');
                    set_message('toastr_type', 'success');
                } else {
                    set_message('toastr_msg', 'Permission gagal disimpan');
                    set_message('toastr_type', 'warning');
                }
            }
            return redirect()->back();
        }
        $permissionModel           = new BaseModel('auth_permissions');
        $permissions               = $permissionModel->orderby('name', 'asc')->findAll();
        $this->data['permissions'] = $permissions;

        $db_permissions_user       = $modelAuthUserPermissions->where('user_id', $user_id)->findAll();
        $permissions_user          = [];
        foreach ($db_permissions_user as $db_permission_user) {
            $permissions_user[] = $db_permission_user->permission_id;
        }
        if (empty($permissions_user)) { // Jika ngak ada ambil dari group permission
            $permissions_user = permissions_users($user_id);
        }
        $this->data['permissions_users'] = $permissions_user;
        return view('User\Views\permissions', $this->data);
    }
}
