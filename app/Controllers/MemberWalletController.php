<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\SettingService;
use App\Models\WalletLedgerModel;
use App\Models\WithdrawRequestModel;

class MemberWalletController extends BaseController
{
    public function index(): string
    {
        $member = auth_member();
        $minWithdraw = (new SettingService())->number('min_withdraw', 100000);
        $pendingRow = $member
            ? (new WithdrawRequestModel())
                ->selectSum('amount')
                ->where('member_id', $member['id'])
                ->where('status', WithdrawRequestModel::STATUS_PENDING)
                ->first()
            : null;
        $pendingAmount = (float) ($pendingRow['amount'] ?? 0);

        return view('member/wallet', [
            'member'        => $member,
            'minWithdraw'   => $minWithdraw,
            'available'     => max(0, (float) ($member['wallet_balance'] ?? 0) - $pendingAmount),
            'walletLedgers' => $member ? (new WalletLedgerModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(20) : [],
            'withdrawals'   => $member ? (new WithdrawRequestModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(20) : [],
        ]);
    }

    public function withdraw()
    {
        $member = auth_member();
        $amount = max(0, (float) $this->request->getPost('amount'));
        $minWithdraw = (new SettingService())->number('min_withdraw', 100000);
        $pendingRow = $member
            ? (new WithdrawRequestModel())
                ->selectSum('amount')
                ->where('member_id', $member['id'])
                ->where('status', WithdrawRequestModel::STATUS_PENDING)
                ->first()
            : null;
        $pendingAmount = (float) ($pendingRow['amount'] ?? 0);
        $available = max(0, (float) ($member['wallet_balance'] ?? 0) - $pendingAmount);

        if ($member === null) {
            return redirect()->to('/login');
        }

        if ($amount < $minWithdraw) {
            return redirect()->back()->with('error', 'Nominal withdraw di bawah minimum.');
        }

        if ($amount > $available) {
            return redirect()->back()->with('error', 'Saldo tidak mencukupi.');
        }

        (new WithdrawRequestModel())->insert([
            'user_id'         => $member['user_id'],
            'member_id'       => $member['id'],
            'amount'          => $amount,
            'admin_fee'       => 0,
            'amount_received' => $amount,
            'status'          => WithdrawRequestModel::STATUS_PENDING,
            'requested_at'    => date('Y-m-d H:i:s'),
            'notes'           => trim((string) $this->request->getPost('notes')),
        ]);

        (new AuditService())->log('withdraw.request', 'Member mengajukan withdraw.', ['member_id' => $member['id'], 'amount' => $amount]);

        return redirect()->to('/member/wallet')->with('success', 'Permintaan withdraw berhasil dibuat.');
    }
}
