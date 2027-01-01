<?php

namespace PengaturanEmailApi\Controllers;

use CodeIgniter\API\ResponseTrait;

class PengaturanEmailApi extends \Base\Controllers\BaseController
{
    use ResponseTrait;
    public $auth;
    public $authorize;
    public $settingModel;
    public $db;
    public $validation;
    public $session;

    public function __construct()
    {
        $this->auth = \Myth\Auth\Config\Services::authentication();
        $this->authorize = \Myth\Auth\Config\Services::authorization();
        $this->db = db_connect();
        $this->validation = \Config\Services::validation();
        $this->session = session();
        $this->settingModel = new \PenomoranKoleksi\Models\PenomoranKoleksiModel();
    }

    public function index()
    {
        $this->data['title'] = 'Pengaturan Email & API';

        $settings = [
            'SmtpHost', 'SmtpUser', 'SmtpPass', 'SmtpPort', 'SmtpCrypto',
            'EmailFrom', 'EmailFromName',
            'AiProvider', 'OpenRouterApiKey', 'OpenRouterModel',
            'GeminiApiKey', 'GeminiModel',
            'GoogleBooksApiKey',
            'HCaptchaSiteKey', 'HCaptchaSecretKey',
            'ApiKey', 'FlaskApiBaseUrl',
        ];

        foreach ($settings as $name) {
            $val = $this->settingModel->where('Name', $name)->first()->Value ?? '';
            // Fallback to .env if empty in database
            if ($val === '' || $val === null) {
                if ($name === 'GeminiApiKey')      $val = (string) env('GEMINI_API_KEY');
                if ($name === 'GeminiModel')       $val = (string) env('GEMINI_MODEL', 'gemini-3.5-flash-lite');
                if ($name === 'OpenRouterApiKey')  $val = (string) env('OPENROUTER_API_KEY');
                if ($name === 'OpenRouterModel')   $val = (string) env('OPENROUTER_MODEL');
                if ($name === 'AiProvider')        $val = 'gemini';
                if ($name === 'GoogleBooksApiKey') $val = (string) env('GOOGLE_BOOKS_API_KEY');
                if ($name === 'HCaptchaSiteKey')   $val = (string) env('HCAPTCHA_SITEKEY');
                if ($name === 'HCaptchaSecretKey') $val = (string) env('HCAPTCHA_SECRETKEY');
                if ($name === 'ApiKey')            $val = (string) env('API_KEY');
                if ($name === 'FlaskApiBaseUrl')   $val = (string) env('FLASK_API_BASEURL');
            }
            $this->data[$name] = $val;
        }

        return view('PengaturanEmailApi\Views\update', $this->data);
    }

    public function update()
    {
        $dataToUpdate = [
            'SmtpHost'          => trim((string) $this->request->getPost('SmtpHost')),
            'SmtpUser'          => trim((string) $this->request->getPost('SmtpUser')),
            'SmtpPass'          => trim((string) $this->request->getPost('SmtpPass')),
            'SmtpPort'          => trim((string) $this->request->getPost('SmtpPort')),
            'SmtpCrypto'        => trim((string) $this->request->getPost('SmtpCrypto')),
            'EmailFrom'         => trim((string) $this->request->getPost('EmailFrom')),
            'EmailFromName'     => trim((string) $this->request->getPost('EmailFromName')),
            'AiProvider'        => trim((string) $this->request->getPost('AiProvider')),
            'OpenRouterApiKey'  => trim((string) $this->request->getPost('OpenRouterApiKey')),
            'OpenRouterModel'   => trim((string) $this->request->getPost('OpenRouterModel')),
            'GeminiApiKey'      => trim((string) $this->request->getPost('GeminiApiKey')),
            'GeminiModel'       => trim((string) $this->request->getPost('GeminiModel')),
            'GoogleBooksApiKey' => trim((string) $this->request->getPost('GoogleBooksApiKey')),
            'HCaptchaSiteKey'   => trim((string) $this->request->getPost('HCaptchaSiteKey')),
            'HCaptchaSecretKey' => trim((string) $this->request->getPost('HCaptchaSecretKey')),
            'ApiKey'            => trim((string) $this->request->getPost('ApiKey')),
            'FlaskApiBaseUrl'   => trim((string) $this->request->getPost('FlaskApiBaseUrl')),
        ];

        $success = true;
        foreach ($dataToUpdate as $name => $value) {
            $row = $this->settingModel->where('Name', $name)->first();
            if ($row) {
                if (!$this->settingModel->update($row->ID, ['Value' => $value])) {
                    $success = false;
                }
            } else {
                if (!$this->settingModel->insert(['Name' => $name, 'Value' => $value])) {
                    $success = false;
                }
            }
        }

        if ($success) {
            $this->_updateEnvFile($dataToUpdate);
            $this->session->setFlashdata('swal_icon', 'success');
            $this->session->setFlashdata('swal_title', 'Berhasil');
            $this->session->setFlashdata('swal_text', 'Konfigurasi berhasil disimpan');
        } else {
            $this->session->setFlashdata('swal_icon', 'error');
            $this->session->setFlashdata('swal_title', 'Gagal');
            $this->session->setFlashdata('swal_text', 'Data gagal disimpan');
        }
        return redirect()->back();
    }

    public function testAi()
    {
        $provider = $this->request->getPost('provider') ?: 'gemini';
        $apiKey   = trim((string) $this->request->getPost('api_key'));
        $model    = trim((string) $this->request->getPost('model')) ?: 'gemini-3.5-flash-lite';

        if (empty($apiKey)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API Key tidak boleh kosong.'
            ]);
        }

        if ($provider === 'gemini') {
            $t0 = microtime(true);
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;
            $data = [
                'contents' => [
                    ['parts' => [['text' => 'Tes koneksi sistem perpustakaan. Balas: OK']]]
                ],
                'generationConfig' => ['temperature' => 0.1, 'maxOutputTokens' => 10]
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            $latency = round(microtime(true) - $t0, 2);

            if ($curlError) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Gagal terhubung ke Google API: ' . $curlError
                ]);
            }

            if ($httpCode === 200) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => "Koneksi Berhasil! Model '{$model}' merespon dalam {$latency} detik."
                ]);
            } else {
                $errBody = json_decode($response, true);
                $errMsg  = $errBody['error']['message'] ?? "HTTP error {$httpCode}";
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "Google API menolak permintaan (HTTP {$httpCode}): " . $errMsg
                ]);
            }
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Provider belum didukung untuk tes otomatis.'
        ]);
    }

    private function _updateEnvFile($data)
    {
        $envPath = ROOTPATH . '.env';
        if (!file_exists($envPath) || !is_writable($envPath)) {
            return;
        }

        $map = [
            'SmtpHost'          => 'email.SMTPHost',
            'SmtpUser'          => 'email.SMTPUser',
            'SmtpPass'          => 'email.SMTPPass',
            'SmtpPort'          => 'email.SMTPPort',
            'SmtpCrypto'        => 'email.SMTPCrypto',
            'EmailFrom'         => 'email.fromEmail',
            'EmailFromName'     => 'email.fromName',
            'ApiKey'            => 'API_KEY',
            'FlaskApiBaseUrl'   => 'FLASK_API_BASEURL',
            'GeminiApiKey'      => 'GEMINI_API_KEY',
            'GeminiModel'       => 'GEMINI_MODEL',
            'OpenRouterApiKey'  => 'OPENROUTER_API_KEY',
            'OpenRouterModel'   => 'OPENROUTER_MODEL',
            'GoogleBooksApiKey' => 'GOOGLE_BOOKS_API_KEY',
            'HCaptchaSiteKey'   => 'HCAPTCHA_SITEKEY',
            'HCaptchaSecretKey' => 'HCAPTCHA_SECRETKEY',
        ];

        $content = file_get_contents($envPath);

        foreach ($map as $settingName => $envKey) {
            $value = $data[$settingName] ?? '';
            $oldLine = null;
            if (preg_match('/^#?\s*' . preg_quote($envKey, '/') . '\s*=.*$/m', $content, $matches)) {
                $oldLine = $matches[0];
            }
            if ($oldLine !== null) {
                $content = str_replace($oldLine, "$envKey = $value", $content);
            } else {
                $content .= "\n$envKey = $value";
            }
        }

        file_put_contents($envPath, $content);
    }
}
