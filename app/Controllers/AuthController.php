<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\MemberPlacementService;
use App\Libraries\PasswordResetService;
use App\Libraries\SettingService;
use App\Models\MemberModel;
use App\Models\PackageModel;
use App\Models\PaymentTransactionModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        if (! service('auth')->attempt($identity, $password)) {
            return redirect()->back()->withInput()->with('error', 'Login gagal. Periksa akun dan kata sandi Anda.');
        }

        return redirect()->to(is_admin() ? '/admin' : '/member');
    }

    public function register(): string
    {
        $packages = [];
        $paymentInstructions = '';

        try {
            $packages = (new PackageModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
            $paymentInstructions = (string) (new SettingService())->get('manual_payment_instructions', '');
        } catch (\Throwable) {
            // Biarkan halaman tetap terbuka saat DB belum siap.
        }

        return view('auth/register', [
            'packages' => $packages,
            'paymentInstructions' => $paymentInstructions,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'           => 'required|min_length[3]',
            'username'       => 'required|alpha_numeric_punct|min_length[4]|is_unique[users.username]',
            'email'          => 'required|valid_email|is_unique[users.email]',
            'phone'          => 'required|min_length[10]',
            'password'       => 'required|min_length[6]',
            'package_id'     => 'required|integer',
            'placement_side' => 'required|in_list[left,right]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Periksa form Anda.');
        }

        $users = new UserModel();
        $members = new MemberModel();
        $packages = new PackageModel();
        $payments = new PaymentTransactionModel();
        $channel = trim((string) ($this->request->getPost('payment_channel') ?: 'manual'));

        $package = $packages
            ->where('id', (int) $this->request->getPost('package_id'))
            ->where('is_active', 1)
            ->first();

        if ($package === null) {
            return redirect()->back()->withInput()->with('error', 'Paket tidak tersedia atau nonaktif.');
        }

        $sponsorCode = trim((string) $this->request->getPost('sponsor_code'));
        $sponsor = $sponsorCode !== '' ? $members->findByCode($sponsorCode) : null;

        if ($sponsorCode !== '' && $sponsor === null) {
            return redirect()->back()->withInput()->with('error', 'Kode sponsor tidak valid.');
        }

        $db = db_connect();
        $db->transStart();

        $userId = $users->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'username'      => trim((string) $this->request->getPost('username')),
            'email'         => trim((string) $this->request->getPost('email')),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => UserModel::ROLE_MEMBER,
            'is_active'     => 1,
        ], true);

        $placement = ['placement_parent_id' => null, 'placement_side' => null];

        if ($sponsor !== null) {
            $placement = (new MemberPlacementService())->resolveParent((int) $sponsor['id'], (string) $this->request->getPost('placement_side'));
        }

        $memberId = $members->insert([
            'user_id'             => $userId,
            'member_code'         => 'SOL-' . strtoupper(bin2hex(random_bytes(3))),
            'sponsor_member_id'   => $sponsor['id'] ?? null,
            'placement_parent_id' => $placement['placement_parent_id'],
            'placement_side'      => $placement['placement_side'],
            'package_id'          => $package['id'],
            'activation_status'   => MemberModel::STATUS_PENDING,
        ], true);

        $payments->insert([
            'user_id'      => $userId,
            'member_id'    => $memberId,
            'package_id'   => $package['id'],
            'reference_no' => 'PAY-' . strtoupper(bin2hex(random_bytes(4))),
            'channel'      => $channel,
            'provider'     => $channel === 'gateway' ? 'midtrans' : 'manual',
            'amount'       => $package['price'],
            'status'       => PaymentTransactionModel::STATUS_PENDING,
            'proof_notes'  => trim((string) $this->request->getPost('proof_notes')),
            'metadata'     => json_encode([
                'sponsor_code' => $sponsorCode,
                'placement'    => (string) $this->request->getPost('placement_side'),
            ], JSON_THROW_ON_ERROR),
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal diproses.');
        }

        service('auth')->loginById((int) $userId);
        (new AuditService())->log('member.register', 'Member baru mendaftar.', ['member_id' => $memberId, 'package_id' => $package['id']]);

        return redirect()->to('/member')->with('success', 'Registrasi berhasil. Akun menunggu aktivasi pembayaran.');
    }

    public function forgotPassword(): string
    {
        return view('auth/forgot_password');
    }

    public function sendReset()
    {
        $email = trim((string) $this->request->getPost('email'));
        $reset = (new PasswordResetService())->create($email);

        if ($reset !== null) {
            (new AuditService())->log('auth.password_reset.request', 'Permintaan reset password dibuat.', ['user_id' => $reset['user']['id']]);
        }

        return redirect()->to('/forgot-password')
            ->with('success', 'Jika email terdaftar, link reset telah dibuat.')
            ->with('reset_link', $reset !== null ? site_url('reset-password/' . $reset['token']) : null);
    }

    public function resetPassword(string $token): string
    {
        return view('auth/reset_password', [
            'token' => $token,
            'valid' => (new PasswordResetService())->verify($token) !== null,
        ]);
    }

    public function performReset(string $token)
    {
        $password = (string) $this->request->getPost('password');
        $confirmation = (string) $this->request->getPost('password_confirmation');

        if ($password === '' || strlen($password) < 6 || $password !== $confirmation) {
            return redirect()->back()->with('error', 'Password baru tidak valid atau konfirmasi tidak sama.');
        }

        if (! (new PasswordResetService())->reset($token, $password)) {
            return redirect()->back()->with('error', 'Token reset tidak valid atau sudah kedaluwarsa.');
        }

        (new AuditService())->log('auth.password_reset.complete', 'Password berhasil direset.');

        return redirect()->to('/login')->with('success', 'Password berhasil diubah. Silakan login.');
    }

    public function logout()
    {
        service('auth')->logout();

        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }
}
