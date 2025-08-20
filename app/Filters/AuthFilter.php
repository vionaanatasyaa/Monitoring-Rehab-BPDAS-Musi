<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }

        // Jika ada argumen (role yang dibutuhkan)
        if ($arguments && is_array($arguments)) {
            $requiredRoles = $arguments;
            $userStatus = session()->get('status_user');

            if (!in_array($userStatus, $requiredRoles)) {
                // Jika user tidak memiliki role yang dibutuhkan
                session()->setFlashdata('error', 'Anda tidak memiliki hak akses ke halaman ini.');
                // Redirect ke dashboard default user, atau halaman 403
                if ($userStatus === 'admin') {
                    return redirect()->to(base_url('dashboard-admin'));
                } elseif ($userStatus === 'pimpinan') {
                    return redirect()->to(base_url('dashboard-pimpinan'));
                } else {
                    return redirect()->to(base_url('dashboard-user'));
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here or not
    }
}