<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * CORS dengan whitelist origin.
 *
 * Header hanya diberikan bila asal permintaan terdaftar, sehingga halaman
 * pihak ketiga tidak lagi bisa membaca respons aplikasi secara silang.
 * Daftar dapat diubah lewat env CORS_ALLOWED_ORIGINS (dipisah koma).
 */
class Cors implements FilterInterface {

    private const ALLOW_HEADERS = 'X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization';
    private const ALLOW_METHODS = 'GET, POST, OPTIONS, PUT, DELETE';

    /** @var list<string>|null */
    private ?array $origins = null;

    /**
     * @return list<string>
     */
    private function allowedOrigins(): array
    {
        if ($this->origins !== null) {
            return $this->origins;
        }

        $list = [];

        $fromEnv = function_exists('env') ? env('CORS_ALLOWED_ORIGINS') : null;
        if (is_string($fromEnv) && trim($fromEnv) !== '') {
            foreach (explode(',', $fromEnv) as $origin) {
                $list[] = rtrim(trim($origin), '/');
            }
        }

        // Asal bawaan mengikuti baseURL aplikasi (ikut deteksi host App::detectBaseURL).
        $base = (string) config('App')->baseURL;
        if ($base !== '') {
            $scheme = parse_url($base, PHP_URL_SCHEME);
            $host   = parse_url($base, PHP_URL_HOST);
            $port   = parse_url($base, PHP_URL_PORT);
            if ($scheme && $host) {
                $list[] = $scheme . '://' . $host . ($port ? ':' . $port : '');
            }
        }

        $list[] = 'http://localhost:8080';
        $list[] = 'http://localhost';

        return $this->origins = array_values(array_unique(array_filter($list)));
    }

    private function isAllowed(?string $origin): bool
    {
        if ($origin === null || $origin === '') {
            return false;
        }

        return in_array($origin, $this->allowedOrigins(), true);
    }

    private function applyHeaders(ResponseInterface $response, ?string $origin): ResponseInterface
    {
        $response->setHeader('Vary', 'Origin');

        if (! $this->isAllowed($origin)) {
            return $response;
        }

        return $response
            ->setHeader('Access-Control-Allow-Origin', $origin)
            ->setHeader('Access-Control-Allow-Headers', self::ALLOW_HEADERS)
            ->setHeader('Access-Control-Allow-Methods', self::ALLOW_METHODS);
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtolower($request->getMethod()) !== 'options') {
            return null;
        }

        $origin = $request->getHeaderLine('Origin');
        $response = service('response')->setStatusCode(204);

        return $this->applyHeaders($response, $origin);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $this->applyHeaders($response, $request->getHeaderLine('Origin'));
    }
}
