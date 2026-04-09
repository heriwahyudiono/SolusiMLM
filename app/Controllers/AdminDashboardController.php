<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\OrderModel;
use App\Models\PaymentTransactionModel;
use App\Models\ProductModel;
use App\Models\WithdrawRequestModel;

class AdminDashboardController extends BaseController
{
    public function index(): string
    {
        $members = new MemberModel();
        $payments = new PaymentTransactionModel();
        $withdrawals = new WithdrawRequestModel();
        $orders = new OrderModel();
        $products = new ProductModel();

        return view('admin/dashboard', [
            'stats' => [
                'members'           => $members->countAllResults(),
                'active_members'    => $members->where('activation_status', MemberModel::STATUS_ACTIVE)->countAllResults(),
                'pending_payments'  => $payments->where('status', PaymentTransactionModel::STATUS_PENDING)->countAllResults(),
                'pending_withdraws' => $withdrawals->where('status', WithdrawRequestModel::STATUS_PENDING)->countAllResults(),
                'paid_orders'       => $orders->where('status', OrderModel::STATUS_PAID)->countAllResults(),
                'active_products'   => $products->where('is_active', 1)->countAllResults(),
            ],
            'recentMembers'   => $members->orderBy('id', 'DESC')->findAll(8),
            'recentPayments'  => $payments->orderBy('id', 'DESC')->findAll(8),
            'recentWithdraws' => $withdrawals->orderBy('id', 'DESC')->findAll(8),
        ]);
    }
}
