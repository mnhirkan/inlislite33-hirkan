<?php

namespace Auth\Controllers;

use Myth\Auth\Controllers\AuthController as MythAuthController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth extends MythAuthController
{
public function login()
	{
		
		if (logged_in()) {
			return redirect()->to(base_url('dashboard'));
		}
        $db=db_connect();

        $logoRow=$db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        $logo=$logoRow ? ($logoRow->Value ?: 'Perpustakaan Mitra') : 'Perpustakaan Mitra';
        $data['logo']=$logo;
        
        $data['math_captcha_question'] = $this->generateMathCaptcha();

		$data['title'] = 'Login Form | Profiling';
		echo view('Auth\Views\authlogin', $data);
	}

	/**
	 * Generate math captcha question and store answer in session
	 */
	private function generateMathCaptcha()
	{
		$a = mt_rand(2, 20);
		$b = mt_rand(2, 20);

		if (mt_rand(0, 1) === 0) {
			$question = "$a + $b";
			$answer = $a + $b;
		} else {
			if ($a < $b) { [$a, $b] = [$b, $a]; }
			$question = "$a - $b";
			$answer = $a - $b;
		}

		session()->set('math_captcha_answer', (string)$answer);

		return $question;
	}

	/**
	 * Verify math captcha answer from session
	 */
	private function verifyMathCaptcha($userAnswer)
	{
		$sessionAnswer = session()->get('math_captcha_answer');
		session()->remove('math_captcha_answer');

		if (empty($sessionAnswer) || $userAnswer === null || $userAnswer === '') {
			return false;
		}

		return $sessionAnswer === trim($userAnswer);
	}

	public function attemptLogin()
	{
		try {
			$username = $this->request->getPost('login');
			$password = $this->request->getPost('password');
			$mathAnswer = $this->request->getPost('math_captcha');

			if (!$this->verifyMathCaptcha($mathAnswer)) {
				return redirect()->back()->withInput()->with('error', 'Jawaban keamanan salah. Silakan coba lagi.');
			}

			$remember = (bool)$this->request->getPost('remember');

			// Cari user langsung dari database (hindari Password::preparePassword Myth\Auth)
			$userModel = new \Myth\Auth\Models\UserModel();
			$user = $userModel->where('username', $username)->first();
				$storedHash = $user ? (string) $user->password_hash : '';
				$passwordValid = $user !== null && $storedHash !== ''
				    && (password_verify($password, $storedHash)
				        || \Myth\Auth\Password::verify($password, $storedHash));

				if (!$user || !$passwordValid) {
					return redirect()->back()->withInput()->with('error', 'Maaf, username atau password anda salah.');
				}

			if ($user->isBanned()) {
				return redirect()->back()->withInput()->with('error', 'Akun anda telah diblokir.');
			}

			if (!$user->isActivated()) {
				return redirect()->back()->withInput()->with('error', 'Akun belum diaktivasi.');
			}

			// Login via authentication service (set session logged_in, remember me)
			service('authentication')->login($user, $remember);

			// Clear stale remember-me cookie from previous user
			if (!$remember) {
				helper('cookie');
				delete_cookie('remember');
			}

			// Jika autentikasi berhasil, ambil data user dari database
			$db = db_connect();
			$user = $db->table('users')->where('username', $username)->get()->getRowObject();

			if (is_null($user)) {
				return redirect()->back()->withInput()->with('error', 'Maaf, username atau password anda salah.');
			}

			// Bersihkan error lama yang mungkin masih tersimpan di session
			session()->remove('error');
			
			// Ambil permission data seperti di API
			$auth_permissions = $db->table('auth_permissions')->get()->getResultObject();
			$result_auth_permissions = [];

			$auth_user_permissions = $db->table('auth_users_permissions')->where('user_id', $user->id)->get()->getResultObject();
			$result_auth_user_permissions = [];
			foreach ($auth_user_permissions as $row) {
				$result_auth_user_permissions[$row->permission_id] = $row->user_id;
			}

			if (!empty($result_auth_user_permissions)) { 
				// Cek dulu jika ternyata spesial user punya permission khusus maka gunakan itu
				foreach ($auth_permissions as $row) {
					if (isset($result_auth_user_permissions[$row->id])) {
						$result_auth_permissions[$row->name] = [$user->id];
					}
				}
			} else { 
				// Else gunakan dari groupnya
				$auth_groups_users = $db->table('auth_groups_users')->get()->getResultObject();
				$result_auth_groups_users = [];
				foreach ($auth_groups_users as $row) {
					$result_auth_groups_users[$row->group_id][] = $row->user_id;
				}

				$auth_groups = $db->table('auth_groups')->get()->getResultObject();
				$result_auth_groups = [];
				foreach ($auth_groups as $row) {
					$result_auth_groups[$row->id] = $row;
				}

				$auth_groups_permissions = $db->table('auth_groups_permissions')->get()->getResultObject();
				$result_auth_groups_permissions = [];
				foreach ($auth_groups_permissions as $row) {
					$result_auth_groups_permissions[$row->permission_id][] = $row->group_id;
				}

				foreach ($auth_permissions as $row) {
					if (isset($result_auth_groups_permissions[$row->id])) {
						$groups_permissions = $result_auth_groups_permissions[$row->id];
						$user_id = [];
						foreach ($groups_permissions as $list_group_id) {
							if (isset($result_auth_groups_users[$list_group_id])) {
								$user_id = array_merge($user_id, $result_auth_groups_users[$list_group_id]);
							}
						}
						$result_auth_permissions[$row->name] = $user_id;
					}
				}
			}
			
			// Generate token seperti di API
			$exp = time() + getenv('security.TOKEN_EXP');
			$token = JWT::encode([
				"iat" => getenv('security.TOKEN_IAT'),
				"exp" => $exp,
				"user" => $user->id,
			], getenv('security.TOKEN_SECRET'), getenv('security.TOKEN_ALG'));
			
			// Set session data
			session()->set('username', $username);
			session()->set('token', $token);
			session()->set('logged_in', $user->id);
			session()->set('branch_id', $user->branch_id ?? 0);
			session()->set('member_id', $user->member_id ?? 0);
			session()->set('auth_permissions', $result_auth_permissions);
			
			// Buat objek userData
			$userData = new \stdClass();
			$userData->id = $user->id;
			$userData->username = $user->username;
			$userData->first_name = $user->first_name ?? 'Admin';
			$userData->last_name = $user->last_name ?? 'Pusat';
			$userData->email = $user->email ?? 'admin@admin.com';
			$userData->phone = $user->phone ?? '08118055777';
			$userData->address = $user->address ?? 'Jl. Medan Merdeka Selatan No.11, Gambir, Jakarta Pusat';
			$userData->avatar = $user->avatar ?? null;
			if (!empty($user->category)) {
			    $userData->category = $user->category;
			} else {
			    $groupRow = $db->table('auth_groups_users')
			        ->select('auth_groups.name')
			        ->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id')
			        ->where('auth_groups_users.user_id', $user->id)
			        ->orderBy('auth_groups_users.group_id', 'ASC')
			        ->limit(1)
			        ->get()
			        ->getRow();
			    $userData->category = $groupRow ? $groupRow->name : 'anggota';
			}
			$userData->branch_id = $user->branch_id ?? 0;
			$userData->npp_provinsi_id = $user->npp_provinsi_id ?? 0;
			$userData->npp_kabkota_id = $user->npp_kabkota_id ?? 0;
			$userData->npp_kecamatan_id = $user->npp_kecamatan_id ?? 0;
			$userData->npp_kelurahan_id = $user->npp_kelurahan_id ?? 0;
			$userData->member_id = $user->member_id ?? 0;
			
			// Set user data ke session sebagai objek
			session()->set('user', $userData);
			
			// Set payload token
			$payload = JWT::decode($token, (new Key(getenv('security.TOKEN_SECRET'), getenv('security.TOKEN_ALG'))));
			session()->set('payload', $payload);
			
			session_write_close();
			$landing = is_member('anggota', $user->id) ? 'member' : 'dashboard';
			return redirect()->to(base_url($landing))->withCookies();
		} catch (\Exception $e) {
			return redirect()->back()->withInput()->with('error', $e->getMessage());
		}
	}
}