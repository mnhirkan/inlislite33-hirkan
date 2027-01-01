<?php

namespace Member\Controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Member extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $uploadPath;
    public $modulePath;
    public $db;

    public function __construct()
    {
        $this->language = \Config\Services::language();
        $this->language->setLocale('id');

        $this->memberModel = new \Member\Models\MemberModel();
        $this->uploadPath = ROOTPATH . 'public/uploads/';
        $this->modulePath = ROOTPATH . 'public/uploads/member/';

        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath);
        }

        if (!file_exists($this->modulePath)) {
            mkdir($this->modulePath);
        }


        helper('adminigniter');
        helper('reference');
        helper('date_id');
    }

    public function activate($hash)
    {
        helper('member');

        $member = member_activate($hash);

        if ($member) {
            return view('Member\Views\activate_success', ['member' => $member]);
        }

        return view('Member\Views\activate_failed');
    }

    public function forgot()
    {
        return view('Member\Views\forgot');
    }

    public function forgot_action()
    {
        helper('member');
        helper('parameter');
        $email = $this->request->getPost('email');
        $users = model(\Myth\Auth\Models\UserModel::class);
        $user  = $users->where('email', $email)->first();

        if (empty($user)) {
            return redirect()->back()->withInput()->with('error', 'Email tidak ditemukan. Silakan periksa kembali.');
        }

        $hash = bin2hex(random_bytes(16));
        $user->reset_hash    = $hash;
        $user->reset_at      = date('Y-m-d H:i:s');
        $user->reset_expires = date('Y-m-d H:i:s', time() + 3600);
        $users->save($user);

        $response = member_notify($user->email, $user->username, null, $hash, ['username' => $user->username], false);

        if (!empty($response['error'])) {
            return redirect()->back()->withInput()->with('error', $response['message'] ?? 'Gagal mengirim email reset.');
        }

        return redirect()->to(base_url('login'))->with('message', 'Tautan reset kata sandi telah dikirim ke email Anda.');
    }

    public function reset($hash = null)
    {
        $username = $this->request->getGet('username');

        return view('Member\Views\reset', ['hash' => $hash, 'username' => $username]);
    }

    public function reset_action($hash = null)
    {
        helper('member');
        $username = $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        if (strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Kata sandi minimal 6 karakter.');
        }
        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi kata sandi tidak sama.');
        }

        $result = member_reset($username, $hash, $password);

        if (!empty($result->error)) {
            return redirect()->back()->withInput()->with('error', $result->message);
        }

        return redirect()->to(base_url('login'))->with('message', 'Kata sandi berhasil diubah. Silakan login dengan kata sandi baru Anda.');
    }
}
