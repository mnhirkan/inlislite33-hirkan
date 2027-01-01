<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RememberFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        service('authentication')->check();
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}