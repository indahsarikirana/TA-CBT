<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\Http\RequestInterface;
use CodeIgniter\Http\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $uri = $request->getUri();
        $segment = $uri->getSegment(1);

        $publicBase = ['siswa'];
        $privateLogin = ['admin', 'guru'];

        if (!$session->get('status_login')) {
            if (in_array($segment, $publicBase)) {
                return redirect()->to(base_url('siswa'));
            }

            return redirect()->to(base_url('login'));
        }

        $role = dec($session->get('role'));

        $roleMap = [
            1 => 'admin',
            2 => 'guru',
            3 => 'siswa'
        ];

        if ($arguments != null && !in_array($role, $arguments)) {
            return redirect()->to(base_url($roleMap[$role]));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
