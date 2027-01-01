<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use ApiMobile\Libraries\JwtHelper;

class Auth extends ResourceController
{
    use ResponseTrait;

    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $userModel = new \Myth\Auth\Models\UserModel();
        $user = $userModel->where('username', $username)->first();

        // Hash akun ini dapat disimpan dengan skema bawaan PHP (bcrypt) maupun
        // skema "encrypted" Myth\Auth (base64(sha384) lalu bcrypt). Logika verifikasi
        // disamakan persis dengan login web di Core/Auth/Controllers/Auth.php.
        $storedHash    = $user ? (string) $user->password_hash : '';
        $passwordValid = $user !== null && $storedHash !== ''
            && (password_verify($password, $storedHash)
                || \Myth\Auth\Password::verify($password, $storedHash));

        if (!$user || !$passwordValid) {
            return $this->failUnauthorized('Username atau password salah');
        }

        if ($user->isBanned()) {
            return $this->failUnauthorized('Akun anda telah diblokir');
        }

        if (!$user->isActivated()) {
            return $this->failUnauthorized('Akun belum diaktivasi');
        }

        if (!$user->active) {
            return $this->failUnauthorized('Akun tidak aktif');
        }

        $db = db_connect();
        $groupRows = $db->table('auth_groups_users')
            ->select('auth_groups.name')
            ->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id')
            ->where('auth_groups_users.user_id', $user->id)
            ->get()->getResultArray();
        $groupNames = array_column($groupRows, 'name');

        $branchName = '';
        if ($user->branch_id) {
            $branch = $db->table('location_library')
                ->select('Name')
                ->where('ID', $user->branch_id)
                ->get()->getRow();
            $branchName = $branch->Name ?? '';
        }

        $fullname = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        if (empty($fullname)) $fullname = $user->username;

        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'fullname' => $fullname,
            'branch_id' => $user->branch_id,
            'branch_name' => $branchName,
            'groups' => $groupNames,
            'device_id' => $this->request->getVar('device_id'),
        ];

        $accessToken = JwtHelper::generateAccessToken($payload);
        $refreshToken = JwtHelper::generateRefreshToken($payload);

        $photoUrl = null;
        if (!empty($user->avatar)) {
            if (str_starts_with($user->avatar, 'http')) {
                $photoUrl = $user->avatar;
            } else {
                $photoUrl = base_url('uploads/user/' . $user->avatar);
            }
        }

        return $this->respond([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => [
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'expires_in' => 30 * 24 * 3600,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'fullname' => $fullname,
                    'email' => $user->email,
                    'branch_id' => $user->branch_id,
                    'branch_name' => $branchName,
                    'photo' => $photoUrl,
                ],
            ],
        ]);
    }

    public function refresh()
    {
        $rules = ['refresh_token' => 'required'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $token = $this->request->getVar('refresh_token');
        $decoded = JwtHelper::decodeToken($token);

        if (!$decoded || !isset($decoded->type) || $decoded->type !== 'refresh') {
            return $this->failUnauthorized('Refresh token tidak valid');
        }

        $payload = (array)$decoded;
        unset($payload['iat'], $payload['exp'], $payload['type']);

        $accessToken = JwtHelper::generateAccessToken($payload);
        $refreshToken = JwtHelper::generateRefreshToken($payload);

        return $this->respond([
            'status' => true,
            'data' => [
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'expires_in' => 30 * 24 * 3600,
            ],
        ]);
    }

    public function me()
    {
        $user = $this->request->user ?? null;

        if ($user === null) {
            return $this->failUnauthorized('Token tidak valid');
        }

        $payload = (array) $user;

        $db = db_connect();
        $row = $db->table('users')
            ->select('id, username, email, first_name, last_name, avatar, branch_id')
            ->where('id', $payload['user_id'] ?? $payload['uid'] ?? 0)
            ->get()->getRow();

        $photoUrl = null;
        if ($row && !empty($row->avatar)) {
            if (str_starts_with($row->avatar, 'http')) {
                $photoUrl = $row->avatar;
            } else {
                $photoUrl = base_url('uploads/user/' . $row->avatar);
            }
        }

        $first = $row->first_name ?? ($payload['first_name'] ?? '');
        $last = $row->last_name ?? ($payload['last_name'] ?? '');
        $fullname = trim(($first ?? '') . ' ' . ($last ?? ''));
        if (empty($fullname)) $fullname = $row->username ?? ($payload['username'] ?? '');

        return $this->respond([
            'status' => true,
            'data' => [
                'user_id' => $row->id ?? ($payload['user_id'] ?? null),
                'id' => $row->id ?? ($payload['user_id'] ?? null),
                'uid' => $row->id ?? ($payload['user_id'] ?? null),
                'username' => $row->username ?? ($payload['username'] ?? ''),
                'email' => $row->email ?? ($payload['email'] ?? null),
                'fullname' => $fullname,
                'branch_id' => $row->branch_id ?? null,
                'photo' => $photoUrl,
                'avatar' => $photoUrl,
            ],
        ]);
    }

    public function logout()
    {
        return $this->respond([
            'status' => true,
            'message' => 'Berhasil logout',
        ]);
    }
}
