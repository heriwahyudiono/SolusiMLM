<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = service('auth')->user();

        if ($user === null) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $allowedRoles = array_map('trim', $arguments ?? []);

        if ($allowedRoles === [] || in_array($user['role'] ?? UserModel::ROLE_MEMBER, $allowedRoles, true)) {
            return null;
        }

        return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
