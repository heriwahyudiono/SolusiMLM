<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Models\UserModel;

class AdminUserController extends BaseController
{
    public function index(): string
    {
        return view('admin/users', [
            'admins' => (new UserModel())->activeAdmins(),
        ]);
    }

    public function save()
    {
        $users = new UserModel();
        $password = (string) $this->request->getPost('password');
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'username' => trim((string) $this->request->getPost('username')),
            'email' => trim((string) $this->request->getPost('email')),
            'phone' => trim((string) $this->request->getPost('phone')),
            'password_hash' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '',
            'role' => UserModel::ROLE_ADMIN,
            'is_active' => 1,
        ];

        if ($data['name'] === '' || $data['username'] === '' || $data['email'] === '' || $password === '') {
            return redirect()->to('/admin/users')->with('error', 'Data admin belum lengkap.');
        }

        if ($users->where('username', $data['username'])->first() !== null || $users->where('email', $data['email'])->first() !== null) {
            return redirect()->to('/admin/users')->with('error', 'Username atau email admin sudah dipakai.');
        }

        $users->insert($data);
        $adminId = (int) $users->getInsertID();

        (new AuditService())->log('admin.create', 'Admin baru dibuat.', ['user_id' => $adminId]);

        return redirect()->to('/admin/users')->with('success', 'Admin berhasil dibuat.');
    }

    public function toggle(int $id)
    {
        $users = new UserModel();
        $user = $users->find($id);

        if ($user === null || $user['role'] === UserModel::ROLE_MEMBER) {
            return redirect()->to('/admin/users')->with('error', 'Admin tidak ditemukan.');
        }

        if ($user['role'] === UserModel::ROLE_SUPER_ADMIN) {
            return redirect()->to('/admin/users')->with('error', 'Super admin tidak dapat dinonaktifkan.');
        }

        $next = $user['is_active'] ? 0 : 1;
        $users->update($id, ['is_active' => $next]);
        (new AuditService())->log('admin.toggle', 'Status admin diubah.', ['user_id' => $id, 'is_active' => $next]);

        return redirect()->to('/admin/users')->with('success', 'Status admin diperbarui.');
    }
}
