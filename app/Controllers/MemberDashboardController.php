<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\OrderModel;
use App\Models\PackageModel;
use App\Models\PaymentTransactionModel;
use App\Models\WalletLedgerModel;
use App\Models\WithdrawRequestModel;

class MemberDashboardController extends BaseController
{
    public function index(): string
    {
        $member = auth_member();
        $package = $member ? (new PackageModel())->find($member['package_id']) : null;
        $downlines = $member ? (new MemberModel())->directDownlines((int) $member['id']) : [];

        return view('member/dashboard', [
            'member'          => $member,
            'package'         => $package,
            'downlines'       => $downlines,
            'recentPayments'  => $member ? (new PaymentTransactionModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(5) : [],
            'recentWallets'   => $member ? (new WalletLedgerModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(5) : [],
            'recentWithdraws' => $member ? (new WithdrawRequestModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll(5) : [],
            'orderCount'      => $member ? (new OrderModel())->where('member_id', $member['id'])->countAllResults() : 0,
        ]);
    }
}
