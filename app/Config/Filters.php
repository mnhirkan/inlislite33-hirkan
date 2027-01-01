<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array<string, string>
     * @phpstan-var array<string, class-string>
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'             => \App\Filters\AuthFilter::class,
        'cors'             => \App\Filters\Cors::class,
        'permissions'     => \App\Filters\Permissions::class,
        'session'         => \Myth\Auth\Filters\LoginFilter::class,
        'jwt'             => \ApiMobile\Filters\JwtAuth::class,
        'remember'         => \App\Filters\RememberFilter::class,
        // 'injectcsrfjs'    => \App\Filters\InjectCsrfJs::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     *
     * @var array<string, array<string, array<string, string>>>|array<string, array<string>>
     * @phpstan-var array<string, list<string>>|array<string, array<string, array<string, string>>>
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
            'remember',
            'session' => ['except' => ['', 'logout*', 'login*','news*', 'home*', 'privacy-policy*', 'auth/a/*', 'api/katalog/*', 'api/eksemplar/*','opac*', 'buku-tamu*',
            'api-lokasi-ruang/check*','baca-ditempat*','peminjaman-mandiri*','pengembalian-mandiri*','sirkulasi-peminjaman/success*','sirkulasi-pengembalian/success*','sirkulasi-perpanjangan/success*','oai*','api/region/*','api/member/*','member/*','api/mobile/*','cache/*','anggota/bebas-pustaka/verify*']],
            'permissions' => ['except' => [
                '',
                'logout*',
                'oai*',
                'login*',
                'dashboard*',
                'peminjaman-mandiri*',
                'pengembalian-mandiri*',
                'sirkulasi-peminjaman/success*',
                'sirkulasi-pengembalian/success*',
                'sirkulasi-perpanjangan/success*',
                'api-lokasi-ruang/check*',
                'buku-tamu*',
                'baca-ditempat*',
                'opac*',
                'home*',
                'privacy-policy*',
                'news*',
                'apply_status*',
                // 'api/*',
                'cetak-kartu/*',
                'template/*',
                'api/template/*',
                'api/region/*',
                'api/master-template/*',
                'master-template/*',
                'api/member/*',
                'bukutamu/*',
                'eksemplar/proses_keranjang',
                'eksemplar/proses_karantina',
                'eksemplar/pulihkan_keranjang',
                'eksemplar/pulihkan_eksemplar',
                'eksemplar/print_label',
                'eksemplar/hapus_permanen',
                'eksemplar/proses_opac',
                'eksemplar/*',
                'api/eksemplar/*',
                'api/mobile/*',
                'cache/*',
                'anggota/bebas-pustaka/verify*',
            ]],
        ],
        'after' => [
            // 'toolbar',
            // 'honeypot',
            // 'secureheaders',
            // 'injectcsrfjs',
        ],
    ];

    /**
     * Filter yang selalu dijalankan, termasuk sebelum routing dan pada
     * respons yang dipotong filter lain (mis. 401 dari JWT).
     *
     * @var array<string, list<string>>
     */
    public array $required = [
        'before' => ['cors'],
        'after'  => ['cors'],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don't expect could bypass the filter.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [];
}
