<?php

namespace Anggota\Controllers;

/**
 * AnggotaOnlineController
 *
 * Menangani: halaman online anggota, perpanjangan masa berlaku,
 * dan aktivasi akun online (bulk).
 */
class AnggotaOnlineController extends \Base\Controllers\BaseController
{
    use AnggotaBase;

    function __construct()
    {
        $this->initAnggotaBase();
    }

    // ----------------------------------------------------------------
    // HALAMAN ONLINE ANGGOTA
    // ----------------------------------------------------------------

    public function online()
    {
        $slug = $this->request->getGet('slug');
        if (empty($slug)) {
            $slug = 'profile';
        }
        $this->data['slug'] = $slug;

        $db = db_connect();

        $jenisperpustakaan = $db->table('settingparameters')->where('Name', 'JenisPerpustakaan')->get()->getRow()->Value ?: "UMUM";
        $member_no = user()->username;
        $member    = get_member($member_no);

        $this->data['member_no'] = $member_no;
        $this->data['member']    = $member;

        if ($jenisperpustakaan == "UMUM") {
            $this->data['jenis_perpustakaan_id'] = 1;
        } elseif ($jenisperpustakaan == "KHUSUS") {
            $this->data['jenis_perpustakaan_id'] = 2;
        } elseif ($jenisperpustakaan == "PERGURUAN TINGGI") {
            $this->data['jenis_perpustakaan_id'] = 3;
        } else {
            $this->data['jenis_perpustakaan_id'] = 4;
        }

        $hak_akses_koleksi = $this->AksesKoleksiModel->where('member_id', $member->ID)->findAll();
        $arr_hak_akses_koleksi = [];
        foreach ($hak_akses_koleksi as $row) {
            $arr_hak_akses_koleksi[] = $row->CategoryLoan_id;
        }
        $this->data['arr_hak_akses_koleksi'] = $arr_hak_akses_koleksi;

        $hak_akses_lokasi = $this->anggotahakaksesModel->where('Member_id', $member->ID)->findAll();
        $arr_hak_akses_lokasi = [];
        foreach ($hak_akses_lokasi as $row) {
            $arr_hak_akses_lokasi[] = $row->LocationLoan_id;
        }
        $this->data['arr_hak_akses_lokasi'] = $arr_hak_akses_lokasi;

        $this->data['peminjaman']        = get_peminjaman_aktif($member->ID);
        $this->data['peminjaman_aktif']  = $this->data['peminjaman'];
        $this->data['peminjaman_riwayat'] = get_peminjaman_riwayat($member->ID);
        $this->data['pelanggaran']       = get_pelanggaran($member->ID);
        $this->data['reservasi']         = get_reservasi($member->MemberNo);
        $this->data['usulan']            = get_usulan($member->ID);
        $this->data['CreateBy']    = get_username($member->CreateBy ?? 0);
        $this->data['UpdateBy']    = get_username($member->UpdateBy ?? 0);

        return view('Anggota\Views\online\index', $this->data);
    }

    // ----------------------------------------------------------------
    // PERPANJANG PINJAMAN SENDIRI
    // ----------------------------------------------------------------

    public function extendLoan($itemId)
    {
        $db = db_connect();
        $member_no = user()->username;
        $member    = get_member($member_no);

        // Kembali ke halaman asal: halaman online lama jika berasal dari sana, selain itu ke area member baru.
        $referer = (string) $this->request->getServer('HTTP_REFERER');
        $back    = (strpos($referer, 'anggota/online') !== false)
            ? base_url('anggota/online?slug=loan')
            : base_url('member/riwayat');

        $item = $db->table('collectionloanitems cli')
            ->select('cli.*, c.Catalog_id')
            ->join('collections c', 'c.ID = cli.Collection_id', 'left')
            ->where('cli.ID', $itemId)
            ->where('cli.member_id', $member->ID)
            ->where('(cli.LoanStatus IS NULL OR cli.LoanStatus = \'Loan\')')
            ->where('cli.ActualReturn IS NULL')
            ->get()->getRow();

        if (!$item) {
            set_message('toastr_msg', 'Data peminjaman tidak ditemukan atau sudah dikembalikan');
            set_message('toastr_type', 'error');
            return redirect()->to($back);
        }

        $jenis = $db->table('jenis_anggota')->where('id', $member->JenisAnggota_id)->get()->getRow();
        $extendDays    = (int)($jenis->DayPerpanjang ?? 7);
        $maxExtend     = (int)($jenis->CountPerpanjang ?? 0);

        $extendCount = $db->table('collectionloanextends')
            ->where('CollectionLoanItem_id', $item->ID)
            ->where('active', 1)
            ->countAllResults();

        if ($maxExtend > 0 && $extendCount >= $maxExtend) {
            set_message('toastr_msg', 'Batas maksimal perpanjangan (' . $maxExtend . ' kali) sudah tercapai');
            set_message('toastr_type', 'error');
            return redirect()->to($back);
        }

        $now       = date('Y-m-d H:i:s');
        $dueDate   = new \DateTime($item->DueDate);
        $newDue    = clone $dueDate;
        $newDue->modify('+' . $extendDays . ' days');

        $db->transStart();

        $db->table('collectionloanextends')->insert([
            'CollectionLoan_id'     => $item->CollectionLoan_id,
            'CollectionLoanItem_id' => $item->ID,
            'Collection_id'         => $item->Collection_id,
            'Member_id'             => $item->member_id,
            'DateExtend'            => $now,
            'DueDateExtend'         => $newDue->format('Y-m-d H:i:s'),
            'CreateBy'              => user_id(),
            'CreateDate'            => $now,
            'CreateTerminal'        => $this->request->getIPAddress(),
            'active'                => 1,
        ]);

        $db->table('collectionloanitems')
            ->where('ID', $item->ID)
            ->update([
                'DueDate'        => $newDue->format('Y-m-d H:i:s'),
                'UpdateBy'       => user_id(),
                'UpdateDate'     => $now,
                'UpdateTerminal' => $this->request->getIPAddress()
            ]);

        $db->table('collectionloans')
            ->where('ID', $item->CollectionLoan_id)
            ->set('ExtendCount', 'ExtendCount + 1', false)
            ->update();

        $db->transComplete();

        if ($db->transStatus()) {
            set_message('toastr_msg', 'Perpanjangan pinjaman berhasil');
            set_message('toastr_type', 'success');
        } else {
            set_message('toastr_msg', 'Perpanjangan pinjaman gagal');
            set_message('toastr_type', 'error');
        }

        return redirect()->to($back);
    }

    // ----------------------------------------------------------------
    // UBAH PASSWORD
    // ----------------------------------------------------------------

    public function changePassword()
    {
        $oldPassword    = $this->request->getPost('old_password');
        $newPassword    = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $userModel = new \Myth\Auth\Models\UserModel();
        $user      = $userModel->find(user_id());

        if (!$user || !password_verify($oldPassword, $user->password_hash)) {
            set_message('toastr_msg', 'Password lama salah');
            set_message('toastr_type', 'error');
            return redirect()->to(base_url('anggota/online?slug=change_password'));
        }

        if ($newPassword !== $confirmPassword) {
            set_message('toastr_msg', 'Password baru dan konfirmasi tidak sama');
            set_message('toastr_type', 'error');
            return redirect()->to(base_url('anggota/online?slug=change_password'));
        }

        if (strlen($newPassword) < 6) {
            set_message('toastr_msg', 'Password baru minimal 6 karakter');
            set_message('toastr_type', 'error');
            return redirect()->to(base_url('anggota/online?slug=change_password'));
        }

        $password = new \Myth\Auth\Password();
        $userModel->update($user->id, ['password_hash' => $password->hash($newPassword)]);

        set_message('toastr_msg', 'Password berhasil diubah');
        set_message('toastr_type', 'success');
        return redirect()->to(base_url('anggota/online?slug=change_password'));
    }

    // ----------------------------------------------------------------
    // USULAN KOLEKSI
    // ----------------------------------------------------------------

    public function submitRequest()
    {
        $title       = $this->request->getPost('title');
        $author      = $this->request->getPost('author');
        $publisher   = $this->request->getPost('publisher');
        $publishYear = $this->request->getPost('publish_year');
        $comments    = $this->request->getPost('comments');

        if (empty($title)) {
            set_message('toastr_msg', 'Judul wajib diisi');
            set_message('toastr_type', 'error');
            return redirect()->to(base_url('anggota/online?slug=request'));
        }

        $member_no = user()->username;
        $member    = get_member($member_no);

        $db = db_connect('data');
        $db->table('requestcatalog')->insert([
            'Type'           => 'Buku',
            'Title'          => $title,
            'Author'         => $author ?? '',
            'Publisher'      => $publisher ?? '',
            'PublishYear'    => $publishYear ?? '',
            'Comments'       => $comments ?? '',
            'MemberID'       => $member->ID,
            'DateRequest'    => date('Y-m-d H:i:s'),
            'Status'         => 'Menunggu',
            'CreateDate'     => date('Y-m-d H:i:s'),
            'active'         => 1,
        ]);

        set_message('toastr_msg', 'Usulan koleksi berhasil dikirim');
        set_message('toastr_type', 'success');
        return redirect()->to(base_url('anggota/online?slug=request'));
    }

    // ----------------------------------------------------------------
    // EDIT PROFIL SENDIRI
    // ----------------------------------------------------------------

    public function editSelf()
    {
        $member_no = user()->username;
        $member    = get_member($member_no);

        $data = [];
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');

        if (!empty($email)) {
            $data['Email'] = $email;
        }
        if (!empty($phone)) {
            $data['Phone'] = $phone;
        }

        $namaDarurat = $this->request->getPost('NamaDarurat');
        $telpDarurat = $this->request->getPost('TelpDarurat');
        $hubunganDarurat = $this->request->getPost('StatusHubunganDarurat');
        if (!empty($namaDarurat)) $data['NamaDarurat'] = $namaDarurat;
        if (!empty($telpDarurat)) $data['TelpDarurat'] = $telpDarurat;
        if (!empty($hubunganDarurat)) $data['StatusHubunganDarurat'] = $hubunganDarurat;

        // Handle photo upload
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $allowed = ['image/jpeg', 'image/png'];
            if (!in_array($photo->getMimeType(), $allowed)) {
                set_message('toastr_msg', 'Format foto harus JPG atau PNG');
                set_message('toastr_type', 'error');
                return redirect()->to(base_url('anggota/online?slug=edit_profile'));
            }

            if ($photo->getSize() > 2 * 1024 * 1024) {
                set_message('toastr_msg', 'Ukuran foto maksimal 2MB');
                set_message('toastr_type', 'error');
                return redirect()->to(base_url('anggota/online?slug=edit_profile'));
            }

            $newName = $member->MemberNo . '_' . time() . '.' . $photo->getExtension();
            $photo->move(ROOTPATH . 'public/uploads/anggota', $newName);

            // Delete old photo if exists
            if (!empty($member->PhotoUrl) && file_exists(ROOTPATH . 'public/uploads/anggota/' . $member->PhotoUrl)) {
                @unlink(ROOTPATH . 'public/uploads/anggota/' . $member->PhotoUrl);
            }

            $data['PhotoUrl'] = $newName;
        }

        if (empty($data)) {
            set_message('toastr_msg', 'Tidak ada data yang diubah');
            set_message('toastr_type', 'info');
            return redirect()->to(base_url('anggota/online?slug=edit_profile'));
        }

        $this->anggotaModel->protect(false)->update($member->ID, $data);

        set_message('toastr_msg', 'Profil berhasil diperbarui');
        set_message('toastr_type', 'success');
        return redirect()->to(base_url('anggota/online?slug=profile'));
    }

    // ----------------------------------------------------------------
    // PERPANJANGAN MASA BERLAKU
    // ----------------------------------------------------------------

    public function extend($member_no = null)
    {
        if (empty($member_no)) {
            $member_no = user()->username;
        }

        $member      = get_member($member_no);
        $jenis_anggota = db_get_single('m_jenis_anggota', 'id = ' . $member->ref_jenisanggota);
        $start_date  = $member->EndDate;
        $end_date    = date('Y-m-d', strtotime($start_date . ' + ' . $jenis_anggota->expiry_days . ' days'));

        $updateAnggota = $this->anggotaModel->protect(false)->update($member->id, ['EndDate' => $end_date]);

        if ($updateAnggota) {
            set_message('toastr_msg', 'Perpanjangan Masa Berlaku Anggota berhasil');
            set_message('toastr_type', 'success');
        } else {
            set_message('toastr_msg', 'Perpanjangan Masa Berlaku Anggota gagal');
            set_message('toastr_type', 'error');
        }

        return redirect()->back();
    }

    // ----------------------------------------------------------------
    // AKTIVASI AKUN ONLINE (BULK)
    // ----------------------------------------------------------------

    public function aktifkan_online()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'error'   => true,
                'message' => 'Method tidak diizinkan',
            ]);
        }

        $memberIds = $this->request->getPost('member_ids');

        if (empty($memberIds) || !is_array($memberIds)) {
            return $this->response->setJSON([
                'error'   => true,
                'message' => 'Tidak ada anggota yang dipilih',
            ]);
        }

        $db          = db_connect('default');
        $memberModel = $this->anggotaModel;

        $successCount  = $failCount = 0;
        $errors        = [];
        $activatedList = [];

        $members = $memberModel->whereIn('ID', $memberIds)->findAll();

        if (empty($members)) {
            return $this->response->setJSON([
                'error'   => true,
                'message' => 'Data anggota tidak ditemukan',
            ]);
        }

        foreach ($members as $member) {
            if (empty($member->MemberNo)) {
                $failCount++;
                $errors[] = "No anggota " . esc($member->Fullname) . " kosong";
                continue;
            }

            // Auto-set EndDate if empty
            $updateData = ['IsOnlineActive' => 1];
            if (empty($member->EndDate)) {
                $jenisAnggotaId = $member->JenisAnggota_id;
                if (empty($jenisAnggotaId)) {
                    $default = $db->table('jenis_anggota')->orderBy('id', 'ASC')->get()->getRow();
                    if ($default) {
                        $jenisAnggotaId = $default->id;
                        $updateData['JenisAnggota_id'] = $jenisAnggotaId;
                    }
                }
                if (!empty($jenisAnggotaId)) {
                    $jenis = $db->table('jenis_anggota')->where('id', $jenisAnggotaId)->get()->getRow();
                    if ($jenis && !empty($jenis->MasaBerlakuAnggota)) {
                        $updateData['EndDate'] = date('Y-m-d', strtotime('+' . $jenis->MasaBerlakuAnggota . ' days'));
                    }
                }
            }

            $existingUser = $db->table('users')->where('username', $member->MemberNo)->get()->getRow();

            if ($existingUser) {
                $userId = $existingUser->id;
                $db->table('users')->where('id', $userId)->update(['active' => 1]);

                $alreadyInGroup = $db->table('auth_groups_users')
                    ->where('group_id', 8)->where('user_id', $userId)->get()->getRow();
                if (!$alreadyInGroup) {
                    $db->table('auth_groups_users')->insert(['group_id' => 8, 'user_id' => $userId]);
                }

                $memberModel->update($member->ID, $updateData);
                $successCount++;
                $activatedList[] = ['name' => $member->Fullname, 'username' => $member->MemberNo];
                continue;
            }

            $userData = [
                'username'      => $member->MemberNo,
                'email'         => $member->Email ?? '',
                'password_hash' => $this->password->hash($member->MemberNo),
                'anggota'       => $member->ID,
                'activate_hash' => bin2hex(random_bytes(16)),
                'active'        => 1,
            ];

            if ($db->table('users')->insert($userData)) {
                $userId = $db->insertID();
                $db->table('auth_groups_users')->insert(['group_id' => 8, 'user_id' => $userId]);
                $memberModel->update($member->ID, $updateData);
                $successCount++;
                $activatedList[] = ['name' => $member->Fullname, 'username' => $member->MemberNo];
            } else {
                $failCount++;
                $errors[] = "Gagal aktivasi akun untuk " . esc($member->Fullname);
            }
        }

        $message = "<div class='text-left'>
            <p><strong>Hasil Aktivasi Online:</strong></p>
            <ul>
                <li>✓ Berhasil: <strong>{$successCount}</strong> anggota</li>";
        if ($failCount > 0) {
            $message .= "<li>✗ Gagal: <strong>{$failCount}</strong> anggota</li>";
        }
        $message .= "</ul>";

        if (!empty($activatedList)) {
            $message .= "<hr><p><strong>Info Akun (Username & Password = No Anggota):</strong></p><ul>";
            foreach ($activatedList as $acc) {
                $message .= "<li><strong>" . esc($acc['name']) . "</strong> — Username: <code>" . esc($acc['username']) . "</code>, Password: <code>" . esc($acc['username']) . "</code></li>";
            }
            $message .= "</ul>";
        }

        if (!empty($errors)) {
            $message .= "<hr><p><strong>Detail Error:</strong></p><ul>";
            foreach ($errors as $err) {
                $message .= "<li class='text-danger small'>" . esc($err) . "</li>";
            }
            $message .= "</ul>";
        }

        $message .= "</div>";

        return $this->response->setJSON([
            'error'   => false,
            'message' => $message,
            'data'    => ['success' => $successCount, 'failed' => $failCount],
        ]);
    }
}
