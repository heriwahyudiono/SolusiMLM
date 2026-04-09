<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\OrderModel;
use App\Models\PaymentTransactionModel;
use App\Models\WalletLedgerModel;
use App\Models\WithdrawRequestModel;

class AdminReportController extends BaseController
{
    public function index(): string
    {
        $payments = new PaymentTransactionModel();
        $withdrawals = new WithdrawRequestModel();
        $ledgers = new WalletLedgerModel();
        $members = new MemberModel();
        $orders = new OrderModel();

        return view('admin/reports', [
            'metrics' => [
                'total_members' => $members->countAllResults(),
                'active_members' => $members->where('activation_status', MemberModel::STATUS_ACTIVE)->countAllResults(),
                'total_sales'   => $this->sumAmount($orders->where('status', OrderModel::STATUS_PAID)->findAll(), 'total_amount'),
                'total_topup'   => $this->sumAmount($payments->whereIn('status', [PaymentTransactionModel::STATUS_APPROVED, PaymentTransactionModel::STATUS_PAID])->findAll(), 'amount'),
                'total_withdraw'=> $this->sumAmount($withdrawals->where('status', WithdrawRequestModel::STATUS_PAID)->findAll(), 'amount'),
                'wallet_credit' => $this->sumAmount($ledgers->where('direction', 'credit')->findAll(), 'amount'),
                'wallet_debit'  => $this->sumAmount((new WalletLedgerModel())->where('direction', 'debit')->findAll(), 'amount'),
                'pending_approvals' => (new PaymentTransactionModel())->where('status', PaymentTransactionModel::STATUS_PENDING)->countAllResults(),
            ],
            'payments'    => $payments->orderBy('id', 'DESC')->findAll(20),
            'withdrawals' => $withdrawals->orderBy('id', 'DESC')->findAll(20),
            'topMembers' => (new MemberModel())->orderBy('total_pairs', 'DESC')->findAll(10),
        ]);
    }

    private function sumAmount(array $rows, string $field): float
    {
        return array_reduce($rows, static fn (float $carry, array $row): float => $carry + (float) ($row[$field] ?? 0), 0.0);
    }
}
