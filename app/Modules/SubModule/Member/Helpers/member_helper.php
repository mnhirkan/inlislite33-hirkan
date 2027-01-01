<?php
if (!function_exists('get_member_data')) {
	function get_member_data($member_no)
	{
		$db = db_connect();
		$builder = $db->table('members m')
			->select('m.*')
			->where('m.MemberNo', $member_no);
		
		return $builder->get()->getRow();
	}
}

if (!function_exists('get_object_array')) {
    function get_object_array($objects, $field)
    {       
        $result = [];
        foreach($objects as $row){
            $result[] = strtoupper($row->$field);
        }

        return $result;
    }
}

if (!function_exists('get_member_location')) {
	function get_member_location($member_id)
	{
		$db = db_connect();
		$builder = $db->table('memberloanauthorizelocation mae')
			->select('mae.LocationLoan_id')
			->where('mae.Member_id', $member_id);
		
		return $builder->get()->getResult();
	}
}

if (!function_exists('get_member_category')) {
	function get_member_category($member_id)
	{
		$db = db_connect();
		$builder = $db->table('memberloanauthorizecategory mac')
			->select('mac.CategoryLoan_id')
			->where('mac.Member_id', $member_id);
		
		return $builder->get()->getResult();
	}
}

if (!function_exists('member_register')) {
    function member_register($email, $username, $password, $activate_hash = '', $form_data)
    {
        helper('parameter');
        helper('anggota');
        $memberModel = new \Member\Models\MemberModel();

        $existing = $memberModel
            ->where('Email', $email)
            ->orWhere('IdentityNo', $username)
            ->first();

        if (!empty($existing)) {
            return [
                'error' => true,
                'message' => 'Email atau Nomor Identitas sudah terdaftar',
            ];
        }

        // Also check if email already exists in users table
        $userDb = \Config\Database::connect();
        $existingUser = $userDb->table('users')->where('email', $email)->get()->getRow();
        if (!empty($existingUser)) {
            return [
                'error' => true,
                'message' => 'Email sudah terdaftar, silakan gunakan email lain',
            ];
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $users = model(Myth\Auth\Models\UserModel::class);
            $data_user = [
                'username' => $username,
                'password' => $password,
                'email'    => $email,
                'activate_hash' => $activate_hash,
                'active'   => 0,
                'category' => 'anggota',
            ];
            $user = new Myth\Auth\Entities\User($data_user);
            $users->withGroup('anggota');
            if (!$users->save($user)) {
                $errors = $users->errors();
                $errorMsg = is_array($errors) ? implode(', ', $errors) : 'Gagal membuat akun pengguna';
                throw new \RuntimeException($errorMsg);
            }

            if (!isset($form_data['MemberNo']) || empty($form_data['MemberNo'])) {
                $form_data['MemberNo'] = $username;
            }
            $form_data['RegisterDate']     = date('Y-m-d');
            $form_data['StatusAnggota_id'] = 1;

            // Set default JenisAnggota and EndDate if not provided
            if (empty($form_data['JenisAnggota_id'])) {
                $defaultJenis = $db->table('jenis_anggota')->orderBy('id', 'ASC')->get()->getRow();
                if ($defaultJenis) {
                    $form_data['JenisAnggota_id'] = $defaultJenis->id;
                    $form_data['EndDate'] = date('Y-m-d', strtotime('+' . $defaultJenis->MasaBerlakuAnggota . ' days'));
                }
            } elseif (empty($form_data['EndDate'])) {
                $jenis = $db->table('jenis_anggota')->where('id', $form_data['JenisAnggota_id'])->get()->getRow();
                if ($jenis && !empty($jenis->MasaBerlakuAnggota)) {
                    $form_data['EndDate'] = date('Y-m-d', strtotime('+' . $jenis->MasaBerlakuAnggota . ' days'));
                }
            }

            // Konversi kode wilayah ke nama jika input berupa kode
            try {
                $regionModel = new \Region\Models\RegionModel();
                foreach (['Province', 'City', 'Kecamatan', 'Kelurahan', 'ProvinceNow', 'CityNow', 'KecamatanNow', 'KelurahanNow'] as $rgField) {
                    if (!empty($form_data[$rgField])) {
                        $rgVal = trim((string)$form_data[$rgField]);
                        $rgRow = $regionModel->where('code', $rgVal)->orWhere('name', $rgVal)->first();
                        if ($rgRow && !empty($rgRow->name)) {
                            $form_data[$rgField] = $rgRow->name;
                        }
                    }
                }
            } catch (\Exception $eRg) {
                log_message('error', 'Region conversion error: ' . $eRg->getMessage());
            }

            // Buang field tambahan dari form (honeypot, csrf, tombol, dll)
            // agar INSERT ke tabel members tidak error "Unknown column".
            $memberCols = \Config\Database::connect('data')->getFieldNames('members');
            $form_data  = array_intersect_key($form_data, array_flip($memberCols));

            $memberModel->insert($form_data);

        } catch (\Exception $e) {
            $db->transRollback();
            return [
                'error'       => true,
                'message'     => 'Error, data anggota gagal disimpan. Silakan coba lagi',
                'description' => $e->getMessage(),
            ];
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return [
                'error'   => true,
                'message' => 'Error, data anggota gagal disimpan. Silakan coba lagi',
            ];
        }

        // Data berhasil disimpan, sekarang kirim email notifikasi
        $email_response = member_notify($email, $username, $password, $activate_hash, $form_data);

        if ($email_response['error'] === true) {
            // Data sudah tersimpan — kembalikan sukses dengan pesan email gagal
            return [
                'error'   => false,
                'message' => 'Pendaftaran berhasil disimpan. Namun email verifikasi gagal dikirim, silakan hubungi admin untuk aktivasi akun.',
            ];
        }

        return $email_response;
    }
}



if (!function_exists('member_notify')) {
    function member_notify($email, $username, $password = null, $hash = '', $data = [], $activation = true)
    {
        // Load email library
        $emailService = \Config\Services::email();
        
        // Ambil konfigurasi SMTP dari database (settingparameters) atau fallback .env
        $dbSmtp = [];
        try {
            $rows = \Config\Database::connect()->table('settingparameters')
                ->select('Name, Value')
                ->whereIn('Name', ['SmtpHost', 'SmtpUser', 'SmtpPass', 'SmtpPort', 'SmtpCrypto', 'EmailFrom', 'EmailFromName', 'NamaPerpustakaan'])
                ->get()
                ->getResultArray();
            foreach ($rows as $r) {
                $dbSmtp[$r['Name']] = trim((string) ($r['Value'] ?? ''));
            }
        } catch (\Throwable $e) {}

        $smtpHost   = !empty($dbSmtp['SmtpHost']) ? $dbSmtp['SmtpHost'] : (getenv('email.SMTPHost') ?: 'smtp.gmail.com');
        $smtpUser   = !empty($dbSmtp['SmtpUser']) ? $dbSmtp['SmtpUser'] : (getenv('email.SMTPUser') ?: '');
        $smtpPass   = !empty($dbSmtp['SmtpPass']) ? $dbSmtp['SmtpPass'] : (getenv('email.SMTPPass') ?: '');
        $smtpPort   = (int) (!empty($dbSmtp['SmtpPort']) ? $dbSmtp['SmtpPort'] : (getenv('email.SMTPPort') ?: 587));
        $smtpCrypto = !empty($dbSmtp['SmtpCrypto']) ? $dbSmtp['SmtpCrypto'] : (getenv('email.SMTPCrypto') ?: 'tls');

        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => $smtpHost,
            'SMTPUser' => $smtpUser,
            'SMTPPass' => $smtpPass,
            'SMTPPort' => $smtpPort,
            'SMTPCrypto' => $smtpCrypto,
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n"
        ];
        
        $emailService->initialize($config);

        // Setup email data
        $login_url = getenv('view.loginUrl');
        $activate_url = getenv('view.activateUrl');
        $reset_url = getenv('view.resetUrl');
        $logo_url = base_url('uploads/logo.png');
        $site_name = !empty($dbSmtp['NamaPerpustakaan']) ? $dbSmtp['NamaPerpustakaan'] : get_parameter('site-name');
        $site_description = get_parameter('site-description');
        $from_email = !empty($dbSmtp['EmailFrom']) ? $dbSmtp['EmailFrom'] : (getenv('email.fromEmail') ?: $smtpUser);
        $from_name = !empty($dbSmtp['EmailFromName']) ? $dbSmtp['EmailFromName'] : (getenv('email.fromName') ?: $site_name);
        
        $subject = 'Pendaftaran - Keanggotan Online';
        $succeed = 'Terima kasih, email verifikasi berhasil dikirim. <br>Silakan cek email Anda';
        $failed = 'Maaf, email verifikasi gagal dikirim. Silakan coba lagi';

        // Generate email body based on type
        if ($activation == true) {
            $body = view('Member\Views\email\register', [
                'login_url' => $login_url,
                'action_url' => $activate_url . '/' . $hash,
                'logo_url' => $logo_url,
                'site_name' => $site_name,
                'site_description' => $site_description,
                'data' => (is_array($data) ? $data : (array)$data),
                'username' => $username,
                'password' => $password,
            ]);
        } else {
            $body = view('Member\Views\email\reset', [
                'login_url' => $login_url,
                'action_url' => $reset_url . '/' . $hash . '?username=' . (is_array($data) ? ((is_array($data) ? ($data['username'] ?? $username) : ($data->username ?? $username)) ?? $username) : ($data->username ?? $username)),
                'logo_url' => $logo_url,
                'site_name' => $site_name,
                'site_description' => $site_description,
                'data' => (is_array($data) ? $data : (array)$data),
                'username' => $username,
                'password' => $password,
            ]);
            $subject = 'Lupa Password - Keanggotan Online';
        }

        // Setup email
        $emailService->setFrom($from_email, $from_name);
        $emailService->setTo($email);
        $emailService->setSubject($subject);
        $emailService->setMessage($body);

        // Send email
        try {
            $sent = $emailService->send();
            
            // Log email for debugging
            log_message('info', 'Email sent to: ' . $email . ' - Status: ' . ($sent ? 'Success' : 'Failed'));
            
            if ($sent) {
                $response = [
                    'error' => false,
                    'message' => $succeed,
                    'data' => (is_array($data) ? $data : (array)$data),
                ];
            } else {
                // Get email debug info
                $debug_info = $emailService->printDebugger(['headers']);
                log_message('error', 'Email send failed: ' . $debug_info);
                
                $response = [
                    'error' => true,
                    'message' => $failed,
                    'debug' => $debug_info
                ];
            }
        } catch (\Exception $e) {
            log_message('error', 'Email exception: ' . $e->getMessage());
            $response = [
                'error' => true,
                'message' => $failed,
                'debug' => $e->getMessage()
            ];
        }

        return $response;
    }
}

// Fungsi helper untuk testing email configuration
if (!function_exists('test_email_config')) {
    function test_email_config()
    {
        $emailService = \Config\Services::email();
        
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => getenv('email.SMTPHost') ?: 'smtp.gmail.com',
            'SMTPUser' => getenv('email.SMTPUser') ?: 'your-email@gmail.com',
            'SMTPPass' => getenv('email.SMTPPass') ?: 'your-app-password',
            'SMTPPort' => getenv('email.SMTPPort') ?: 587,
            'SMTPCrypto' => 'tls',
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n"
        ];
        
        $emailService->initialize($config);
        $emailService->setFrom(getenv('email.SMTPUser'), 'Test Email');
        $emailService->setTo('test@example.com');
        $emailService->setSubject('Test Email Configuration');
        $emailService->setMessage('<h1>Test Email</h1><p>Konfigurasi email berhasil!</p>');
        
        try {
            $result = $emailService->send();
            return [
                'success' => $result,
                'message' => $result ? 'Email berhasil dikirim' : 'Email gagal dikirim',
                'debug' => $emailService->printDebugger(['headers'])
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'debug' => $emailService->printDebugger(['headers'])
            ];
        }
    }
}

if (!function_exists('member_activate')) {
    function member_activate($activate_hash = '')
    {
        $response = false;
		$memberModel = new \Member\Models\MemberModel();
		$userModel = new \User\Models\UserModel();
        if (!empty($activate_hash)) {
			$user = $userModel
				->where('activate_hash', $activate_hash)
				->first();

			if(!empty($user)){
				$userModel
					->set('active', 1)
					->where('activate_hash', $activate_hash)
					->update();

				$response = $memberModel
					->where('Email', $user->email)
					->orWhere('IdentityNo', $user->username)
					->first();
			} 
		}

        return $response;
    }
}

if (!function_exists('member_reset')) {
    function member_reset($username, $reset_hash = '', $new_password = '')
    {
        $response = false;
		$password = !empty($new_password) ? $new_password : get_parameter('password-default','inlislite=');
		$users = model(Myth\Auth\Models\UserModel::class);

		if (is_null($reset_hash))
		{
			$response = [
				'error' => true,
				'message' => 'Maaf, kode token lupa pasword tidak valid. <br>Silakan coba beberapa saat lagi atau hubungi Admin!',
			];

			return (object) $response;
		} 

		$user = $users
			->where('username', $username)
			->where('reset_hash', $reset_hash)
			->first();

		if (is_null($user))
		{
			$response = [
				'error' => true,
				'message' => 'Maaf, kode token lupa pasword tidak valid. <br>Silakan coba beberapa saat lagi atau hubungi Admin!',
			];

			return (object) $response;
		} 

		// Reset token still valid?
		if (! empty($user->reset_expires) && time() > $user->reset_expires->getTimestamp())
		{
			$response = [
				'error' => true,
				'message' => 'Maaf, kode token lupa pasword sudah expired. <br>Silakan coba beberapa saat lagi atau hubungi Admin!',
			];

			return (object) $response;
		}

		// Success! Save the new password, and cleanup the reset hash.
		$user->password 		= $password;
		$user->reset_hash 		= null;
		$user->reset_at 		= date('Y-m-d H:i:s');
		$user->reset_expires    = null;
		$user->force_pass_reset = false;
		$users->save($user);

		$response = [
			'error' => false,
			'message' => 'Password anda berhasil direset. <br>Silakan login menggunakan password baru anda!',
			'data' => $user,
		];

		return (object) $response;
    }
}

if (!function_exists('member_check')) {
    function member_check($email, $username)
    {
        helper('parameter');
		$memberModel = new \Member\Models\MemberModel();

		$existing = $memberModel
                ->where('Email', $email)
                ->orWhere('IdentityNo', $username)
                ->first();

		if (!empty($existing)) {
			$response = [
				'error' => true,
				'message' => 'Email atau Nomor Identitas sudah terdaftar',
			];
		} else {
			// Also check if email already exists in users table
			$db = db_connect();
			$existingUser = $db->table('users')->where('email', $email)->get()->getRow();
			if (!empty($existingUser)) {
				$response = [
					'error' => true,
					'message' => 'Email sudah terdaftar, silakan gunakan email lain',
				];
			} else {
				$response = [
					'error' => false,
					'message' => 'Email atau Nomor Identitas belum terdaftar',
				];
			}
		}

        return $response;
    }
}

