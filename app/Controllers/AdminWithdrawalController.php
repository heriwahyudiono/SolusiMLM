<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\WalletService;
use App\Models\MemberModel;
use App\Models\WithdrawRequestModel;

class AdminWithdrawalController extends BaseController
{
    public function index(): string
    {
        $withdrawals = (new WithdrawRequestModel())
            ->select('withdraw_requests.*, users.name, members.member_code')
            ->join('users', 'users.id = withdraw_requests.user_id')
            ->join('members', 'members.id = withdraw_requests.member_id')
            ->orderBy('withdraw_requests.id', 'DESC')
            ->findAll();

        return view('admin/withdrawals', ['withdrawals' => $withdrawals]);
    }

    public function process(int $id)
    {
        $withdrawals = new WithdrawRequestModel();
        $members = new MemberModel();
        $withdrawal = $withdrawals->find($id);

        if ($withdrawal === null) {
            return redirect()->to('/admin/withdrawals')->with('error', 'Withdraw tidak ditemukan.');
        }

        if ($withdrawal['status'] !== WithdrawRequestModel::STATUS_PENDING) {
            return redirect()->to('/admin/withdrawals')->with('error', 'Withdraw sudah diproses.');
        }

        $member = $members->find((int) $withdrawal['member_id']);

        if ($member === null) {
            return redirect()->to('/admin/withdrawals')->with('error', 'Member tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        $adminFee = max(0, (float) $this->request->getPost('admin_fee'));
        $notes = trim((string) $this->request->getPost('notes'));
        $targetStatus = $status === 'paid' ? WithdrawRequestModel::STATUS_PAID : WithdrawRequestModel::STATUS_REJECTED;

        if ($targetStatus === WithdrawRequestModel::STATUS_PAID && (float) $member['wallet_balance'] < (float) $withdrawal['amount']) {
            return redirect()->to('/admin/withdrawals')->with('error', 'Saldo wallet member sudah tidak mencukupi.');
        }

        try {
            if ($targetStatus === WithdrawRequestModel::STATUS_PAID) {
                (new WalletService())->debit($member, (float) $withdrawal['amount'], 'withdrawal', $withdrawal['id'], 'Pencairan withdraw member.');
            }

            $withdrawals->update($id, [
                'status'          => $targetStatus,
                'admin_fee'       => $adminFee,
                'amount_received' => max(0, (float) $withdrawal['amount'] - $adminFee),
                'processed_by'    => auth_user()['id'],
                'processed_at'    => date('Y-m-d H:i:s'),
                'notes'           => $notes,
            ]);
        } catch (\Throwable $exception) {
            return redirect()->to('/admin/withdrawals')->with('error', $exception->getMessage());
        }

        (new AuditService())->log('withdraw.process', 'Withdraw diproses admin.', [
            'withdraw_id' => $id,
            'status'      => $targetStatus,
            'admin_fee'   => $adminFee,
        ]);

        return redirect()->to('/admin/withdrawals')->with('success', 'Withdraw berhasil diproses.');
    }
}
