<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()
                ->to('/login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        $userRole     = session()->get('user_role');
        $allowedRoles = is_array($arguments) ? $arguments : [];

        if (! empty($allowedRoles) && ! in_array($userRole, $allowedRoles, true)) {
            $fallback = in_array($userRole, ['admin', 'operator'], true)
                ? '/admin/dashboard'
                : '/dashboard';

            return redirect()
                ->to($fallback)
                ->with('error', 'Akses ditolak. Peran akun Anda tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
