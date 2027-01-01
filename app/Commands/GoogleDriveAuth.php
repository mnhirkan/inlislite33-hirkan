<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GoogleDriveAuth extends BaseCommand
{
    protected $group       = 'backup';
    protected $name        = 'backup:google-auth';
    protected $description = 'Generate Google Drive refresh token (one-time setup)';

    public function run(array $params)
    {
        $config  = config('GoogleDrive');

        if (!isset($params[0])) {
            CLI::newLine();
            CLI::write('========================================', 'yellow');
            CLI::write('  STEP 1: Dapatkan Authorization Code', 'yellow');
            CLI::write('========================================', 'yellow');
            CLI::newLine();

            $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
                'client_id'     => $config->clientId,
                'redirect_uri'  => 'http://localhost',
                'response_type' => 'code',
                'scope'         => 'https://www.googleapis.com/auth/drive.file',
                'access_type'   => 'offline',
                'prompt'        => 'consent',
            ]);

            CLI::write('1. Buka URL ini di browser:', 'cyan');
            CLI::newLine();
            CLI::write("   {$authUrl}", 'green');
            CLI::newLine();
            CLI::write('2. Login & izinkan akses Google Drive', 'cyan');
            CLI::write('3. Setelah redirect ke localhost (error page),', 'cyan');
            CLI::write('   salin kode dari URL browser (setelah ?code=)', 'cyan');
            CLI::newLine();
            CLI::write('Contoh URL redirect:', 'yellow');
            CLI::write('   http://localhost/?code=4/0A...XXXX', 'yellow');
            CLI::write('   Kode yang diambil: 4/0A...XXXX', 'yellow');
            CLI::newLine();
            CLI::write('Jalankan lagi dengan:', 'cyan');
            CLI::write('   php spark backup:google-auth KODE_ANDA', 'cyan');
            CLI::newLine();
            return;
        }

        $code = trim($params[0]);

        if (empty($code)) {
            CLI::error('Kode authorization kosong. Batal.');
            return;
        }

        CLI::write("Menukar kode authorization...", 'cyan');

        $response = $this->exchangeCode($config->clientId, $config->clientSecret, $code);

        if (isset($response['refresh_token'])) {
            $token = $response['refresh_token'];

            CLI::newLine();
            CLI::write('========================================', 'green');
            CLI::write('  BERHASIL!', 'green');
            CLI::write('========================================', 'green');
            CLI::write("Refresh Token: {$token}", 'green');
            CLI::newLine();

            $envFile = ROOTPATH . '.env';
            if (is_file($envFile)) {
                $content = file_get_contents($envFile);
                if (strpos($content, 'googleDrive.refreshToken') !== false) {
                    $content = preg_replace(
                        '/googleDrive\.refreshToken\s*=\s*\'.*\'/',
                        "googleDrive.refreshToken = '{$token}'",
                        $content
                    );
                } else {
                    $content .= "\n# Google Drive Backup\ngoogleDrive.refreshToken = '{$token}'\n";
                }
                file_put_contents($envFile, $content);
                CLI::write("Token disimpan ke .env", 'cyan');
            }

            $configFile = ROOTPATH . 'app/Config/GoogleDrive.php';
            $cfgContent = file_get_contents($configFile);
            $cfgContent = str_replace(
                "public string \$refreshToken = '';",
                "public string \$refreshToken = '{$token}';",
                $cfgContent
            );
            file_put_contents($configFile, $cfgContent);
            CLI::write("Token juga disimpan ke app/Config/GoogleDrive.php", 'cyan');
            CLI::newLine();

            CLI::write('Sekarang test backup:', 'cyan');
            CLI::write('   php spark backup:google-drive', 'green');
            CLI::newLine();
        } else {
            CLI::error('Gagal mendapatkan refresh token:');
            CLI::error(print_r($response, true));
        }
    }

    private function exchangeCode(string $clientId, string $clientSecret, string $code): array
    {
        $url = 'https://oauth2.googleapis.com/token';
        $data = http_build_query([
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'code'          => $code,
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => 'http://localhost',
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode !== 200) {
            return ['error' => $result['error_description'] ?? $response];
        }

        return $result;
    }
}
