<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GoogleDrive extends BaseConfig
{
    public string $clientId     = '939076041661-6k5roia7mosoog7ulpr755fnfbalar9j.apps.googleusercontent.com';
    public string $clientSecret = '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';
    public string $refreshToken = '1//0gWfvMcR8X-1-CgYIARAAGBASNwF-L9IraHfd3bUF2eZBep0mImNQViNNvD_t-CyDqYMp_AQizM0saRu_BFd6P5ELel7wdUgeeiE';

    public string $backupFolderName = 'INLISLite_Backups';
    public int    $retentionDays    = 30;
    public string $dbHost           = '127.0.0.1';
    public int    $dbPort           = 3307;
    public string $dbUser           = 'root';
    public string $dbPass           = '';
    public string $dbName           = 'jendela';
    public string $mysqldumpPath    = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysqldump.exe';
}
