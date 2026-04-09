<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Models\MemberModel;
use App\Models\OrderModel;
use App\Models\PaymentTransactionModel;
use App\Models\WalletLedgerModel;
use App\Models\WithdrawRequestModel;

class AdminMemberController extends BaseController
{
    public function index(): string
    {
        $members = (new MemberModel())
            ->select('members.*, users.name, users.email, users.phone, packages.name as package_name, sponsor.member_code as sponsor_code, parent.member_code as placement_parent_code')
            ->join('users', 'users.id = members.user_id')
            ->join('packages', 'packages.id = members.package_id', 'left')
            ->join('members sponsor', 'sponsor.id = members.sponsor_member_id', 'left')
            ->join('members parent', 'parent.id = members.placement_parent_id', 'left')
            ->orderBy('members.id', 'DESC')
            ->findAll();

        return view('admin/members', ['members' => $members]);
    }

    public function show(int $id): string
    {
        $memberModel = new MemberModel();
        $member = $memberModel
            ->select('members.*, users.name, users.email, users.phone, packages.name as package_name, sponsor.member_code as sponsor_code, parent.member_code as placement_parent_code')
            ->join('users', 'users.id = members.user_id')
            ->join('packages', 'packages.id = members.package_id', 'left')
            ->join('members sponsor', 'sponsor.id = members.sponsor_member_id', 'left')
            ->join('members parent', 'parent.id = members.placement_parent_id', 'left')
            ->where('members.id', $id)
            ->first();

        if ($member === null) {
            return view('admin/member_show', [
                'member'      => null,
                'downlines'   => [],
                'payments'    => [],
                'withdrawals' => [],
                'orders'      => [],
                'wallets'     => [],
                'placementLineage' => [],
            ]);
        }

        $placementLineage = [];
        $cursor = $member;

        while (! empty($cursor['placement_parent_id'])) {
            $cursor = $memberModel->find((int) $cursor['placement_parent_id']);

            if ($cursor === null) {
                break;
            }

            $placementLineage[] = $cursor;
        }

        return view('admin/member_show', [
            'member'      => $member,
            'downlines'   => $member ? (new MemberModel())->where('sponsor_member_id', $member['id'])->findAll() : [],
            'payments'    => $member ? (new PaymentTransactionModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(10) : [],
            'withdrawals' => $member ? (new WithdrawRequestModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(10) : [],
            'orders'      => $member ? (new OrderModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(10) : [],
            'wallets'     => $member ? (new WalletLedgerModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(10) : [],
            'placementLineage' => $placementLineage,
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('activation_status');
        $allowed = [MemberModel::STATUS_PENDING, MemberModel::STATUS_ACTIVE, MemberModel::STATUS_SUSPENDED];

        if (! in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        (new MemberModel())->update($id, [
            'activation_status' => $status,
            'activated_at'      => $status === MemberModel::STATUS_ACTIVE ? date('Y-m-d H:i:s') : null,
        ]);

        (new AuditService())->log('member.status', 'Status member diperbarui.', ['member_id' => $id, 'status' => $status]);

        return redirect()->to('/admin/members/' . $id)->with('success', 'Status member diperbarui.');
    }
}
