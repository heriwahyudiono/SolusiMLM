<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (service('auth')->check()) {
            $user = service('auth')->user();
            $isAdmin = $user !== null && in_array($user['role'] ?? UserModel::ROLE_MEMBER, [UserModel::ROLE_ADMIN, UserModel::ROLE_SUPER_ADMIN], true);

            return redirect()->to($isAdmin ? '/admin' : '/member');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
