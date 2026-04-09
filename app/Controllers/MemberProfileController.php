<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Models\MemberModel;
use App\Models\UserModel;

class MemberProfileController extends BaseController
{
    public function index(): string
    {
        return view('member/profile', [
            'user'   => auth_user(),
            'member' => auth_member(),
        ]);
    }

    public function save()
    {
        $user = auth_user();
        $member = auth_member();

        if ($user === null || $member === null) {
            return redirect()->to('/login');
        }

        (new UserModel())->update($user['id'], [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
            'phone' => trim((string) $this->request->getPost('phone')),
        ]);

        $memberData = [
            'address'             => trim((string) $this->request->getPost('address')),
            'bank_name'           => trim((string) $this->request->getPost('bank_name')),
            'bank_account_name'   => trim((string) $this->request->getPost('bank_account_name')),
            'bank_account_number' => trim((string) $this->request->getPost('bank_account_number')),
        ];

        if ((string) $this->request->getPost('password') !== '') {
            (new UserModel())->update($user['id'], [
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            ]);
        }

        (new MemberModel())->update($member['id'], $memberData);
        (new AuditService())->log('member.profile', 'Profil member diperbarui.', ['member_id' => $member['id']]);

        return redirect()->to('/member/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
