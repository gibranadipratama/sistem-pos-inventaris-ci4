<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek apakah user sudah login
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(url_to('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // 2. Cek kesesuaian role jika parameter filter disertakan (misal: auth:admin atau auth:kasir)
        if (!empty($arguments)) {
            $userRole = $session->get('role');

            if (!in_array($userRole, $arguments, true)) {
                // Arahkan kembali ke halaman beranda sesuai role masing-masing
                $redirectRoute = ($userRole === 'admin') ? 'admin.dashboard' : 'kasir.transaksi';
                return redirect()->to(url_to($redirectRoute))->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}