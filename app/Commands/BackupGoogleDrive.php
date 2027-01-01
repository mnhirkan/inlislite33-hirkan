<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class BackupGoogleDrive extends BaseCommand
{
    protected $group       = 'backup';
    protected $name        = 'backup:google-drive';
    protected $description = 'Backup database to Google Drive';

    private string $tokenUrl = 'https://oauth2.googleapis.com/token';
    private string $uploadUrl = 'https://www.googleapis.com/upload/drive/v3/files';
    private string $listUrl   = 'https://www.googleapis.com/drive/v3/files';
    private string $trashUrl  = 'https://www.googleapis.com/drive/v3/files/{fileId}/trash';

    public function run(array $params)
    {
        $config = config('GoogleDrive');

        if (empty($config->refreshToken)) {
            CLI::error('Refresh token belum diisi. Jalankan: php spark backup:google-auth');
            return;
        }

        CLI::write('[1/3] Creating database backup...', 'cyan');

        $backupFile = $this->createBackup($config);

        if (!$backupFile) {
            CLI::error('Gagal membuat backup database.');
            return;
        }

        $fileSize = filesize($backupFile);
        CLI::write("  Backup created: " . basename($backupFile) . " (" . $this->formatSize($fileSize) . ")", 'green');

        CLI::write('[2/3] Uploading to Google Drive...', 'cyan');

        $accessToken = $this->getAccessToken($config);

        if (!$accessToken) {
            CLI::error('Gagal mendapatkan access token.');
            @unlink($backupFile);
            return;
        }

        $folderId = $this->getOrCreateFolder($config->backupFolderName, $accessToken);
        $fileId   = $this->uploadFile($backupFile, $folderId, $accessToken);

        @unlink($backupFile);

        if (!$fileId) {
            CLI::error('Gagal upload ke Google Drive.');
            return;
        }

        CLI::write("  Uploaded successfully!", 'green');

        CLI::write('[3/3] Cleaning old backups (>{$config->retentionDays} days)...', 'cyan');

        $deleted = $this->cleanupOldBackups($config->retentionDays, $accessToken);
        CLI::write("  Deleted {$deleted} old file(s)", 'green');

        CLI::newLine();
        CLI::write('========================================', 'green');
        CLI::write('  Backup selesai!', 'green');
        CLI::write('========================================', 'green');
    }

    private function createBackup($config): ?string
    {
        $backupDir = WRITEPATH . 'backups';

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'inlislite_v33_' . date('Y-m-d_His') . '.sql';
        $filepath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $passwordArg = !empty($config->dbPass) ? '--password=' . escapeshellarg($config->dbPass) : '';

        $cmd = sprintf(
            '"%s" --no-defaults --host=%s --port=%d --user=%s %s --no-tablespaces --single-transaction --routines --triggers %s > "%s" 2>&1',
            $config->mysqldumpPath,
            $config->dbHost,
            $config->dbPort,
            $config->dbUser,
            $passwordArg,
            $config->dbName,
            $filepath
        );

        exec($cmd, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($filepath) || filesize($filepath) === 0) {
            CLI::error("mysqldump failed (code {$returnCode}):");
            CLI::error(implode("\n", $output));
            return null;
        }

        $gzFile = $filepath . '.gz';
        $fpIn   = fopen($filepath, 'rb');
        $gz     = gzopen($gzFile, 'wb9');

        if ($fpIn && $gz) {
            while (!feof($fpIn)) {
                gzwrite($gz, fread($fpIn, 65536));
            }
            fclose($fpIn);
            gzclose($gz);
            @unlink($filepath);
            return $gzFile;
        }

        return $filepath;
    }

    private function getAccessToken($config): ?string
    {
        $data = http_build_query([
            'client_id'     => $config->clientId,
            'client_secret' => $config->clientSecret,
            'refresh_token' => $config->refreshToken,
            'grant_type'    => 'refresh_token',
        ]);

        $ch = curl_init($this->tokenUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        return $result['access_token'] ?? null;
    }

    private function getOrCreateFolder(string $folderName, string $accessToken): ?string
    {
        $query  = "mimeType='application/vnd.google-apps.folder' and name='" . addslashes($folderName) . "' and trashed=false";
        $url    = $this->listUrl . '?' . http_build_query(['q' => $query, 'fields' => 'files(id)']);

        $result = $this->apiGet($url, $accessToken);

        if (!empty($result['files'][0]['id'])) {
            return $result['files'][0]['id'];
        }

        $metadata = json_encode([
            'name'     => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
        ]);

        $ch = curl_init($this->listUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $metadata,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        return $result['id'] ?? null;
    }

    private function uploadFile(string $filePath, string $folderId, string $accessToken): ?string
    {
        $filename = basename($filePath);

        $tmpFile = tempnam(sys_get_temp_dir(), 'gdrive_');
        $boundary = '---Boundary' . bin2hex(random_bytes(16));

        $meta = json_encode([
            'name'    => $filename,
            'parents' => [$folderId],
        ]);

        $fp = fopen($tmpFile, 'wb');
        fwrite($fp, "--{$boundary}\r\n");
        fwrite($fp, "Content-Type: application/json; charset=UTF-8\r\n\r\n");
        fwrite($fp, $meta . "\r\n");
        fwrite($fp, "--{$boundary}\r\n");
        fwrite($fp, "Content-Type: application/gzip\r\n\r\n");

        $src = fopen($filePath, 'rb');
        while (!feof($src)) {
            fwrite($fp, fread($src, 65536));
        }
        fclose($src);

        fwrite($fp, "\r\n--{$boundary}--\r\n");
        fclose($fp);

        $totalSize = filesize($tmpFile);

        $ch = curl_init($this->uploadUrl . '?uploadType=multipart');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => file_get_contents($tmpFile),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: multipart/related; boundary=' . $boundary,
                'Content-Length: ' . $totalSize,
            ],
            CURLOPT_TIMEOUT        => 600,
        ]);

        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);
        @unlink($tmpFile);

        if ($err) {
            CLI::error("cURL error: {$err}");
            return null;
        }

        $result = json_decode($response, true);

        if (!isset($result['id'])) {
            CLI::error("API error: " . ($response ?: 'empty response'));
            return null;
        }

        return $result['id'];
    }

    private function cleanupOldBackups(int $days, string $accessToken): int
    {
        $cutoff  = date('Y-m-d\TH:i:s', strtotime("-{$days} days"));
        $query   = "name contains 'inlislite_v33_' and mimeType='application/gzip' and trashed=false and createdTime < '{$cutoff}'";
        $url     = $this->listUrl . '?' . http_build_query([
            'q'      => $query,
            'fields' => 'files(id,name)',
        ]);

        $result  = $this->apiGet($url, $accessToken);
        $deleted = 0;

        foreach ($result['files'] ?? [] as $file) {
            $delUrl = str_replace('{fileId}', $file['id'], $this->trashUrl);
            $this->apiDelete($delUrl, $accessToken);
            CLI::write("  Deleted: {$file['name']}", 'yellow');
            $deleted++;
        }

        return $deleted;
    }

    private function apiGet(string $url, string $accessToken): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    private function apiDelete(string $url, string $accessToken): bool
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => 'DELETE',
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $httpCode === 200;
    }

    private function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i     = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
