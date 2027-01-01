<?php

namespace ApiMobile\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use ApiMobile\Libraries\JwtHelper;

class JwtAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            $server = $request->getServer();
            $authHeader = $server['HTTP_AUTHORIZATION']
                ?? $server['REDIRECT_HTTP_AUTHORIZATION']
                ?? $server['Authorization']
                ?? '';
        }

        if (empty($authHeader) && function_exists('getallheaders')) {
            $allHeaders = getallheaders();
            $authHeader = $allHeaders['Authorization']
                ?? $allHeaders['authorization']
                ?? '';
        }

        if (empty($authHeader) || !str_starts_with($authHeader, 'Bearer ')) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => 'Token tidak ditemukan']);
        }

        $token = substr($authHeader, 7);
        $decoded = JwtHelper::decodeToken($token);

        if (!$decoded) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => 'Token tidak valid atau sudah kedaluwarsa']);
        }

        $request->user = $decoded;
        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
