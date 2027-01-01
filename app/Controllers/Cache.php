<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Utilitas pembersih cache aplikasi (OPAC, Home, Dashboard).
 *
 * Dilindungi kunci rahasia dari env CACHE_PURGE_KEY. Akses:
 *   GET /cache/purge?key=KUNCI            -> bersihkan semua cache aplikasi
 *   GET /cache/purge?key=KUNCI&type=opac  -> hanya cache OPAC
 *   GET /cache/purge?key=KUNCI&type=home  -> hanya cache Home
 *   GET /cache/purge?key=KUNCI&type=dashboard
 *
 * Jika CACHE_PURGE_KEY belum diset, endpoint otomatis nonaktif (404).
 */
class Cache extends Controller
{
    private const PREFIXES = [
        'opac'      => 'catalog_data_',
        'home'      => 'home_index_data',
        'dashboard' => 'dashboard_stats_data',
    ];

    public function purge()
    {
        $configuredKey = (string) env('CACHE_PURGE_KEY', '');
        $givenKey      = (string) ($this->request->getGet('key') ?? '');

        if ($configuredKey === '' || ! hash_equals($configuredKey, $givenKey)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type = (string) ($this->request->getGet('type') ?? 'all');
        $cache = cache();
        $deleted = 0;

        if ($type === 'all') {
            $cache->clean();
            $deleted = -1;
        } elseif (isset(self::PREFIXES[$type])) {
            $prefix = self::PREFIXES[$type];
            foreach ($cache->getCacheInfo() as $key => $meta) {
                if (strpos((string) $key, $prefix) === 0) {
                    $cache->delete($key);
                    $deleted++;
                }
            }
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'type tidak dikenal. Gunakan: all, opac, home, dashboard.',
            ])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'status'      => 'ok',
            'type'        => $type,
            'deleted'     => $deleted,
            'cleaned_at'  => date('c'),
        ]);
    }
}
