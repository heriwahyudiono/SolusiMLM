<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\OrderService;
use App\Models\OrderModel;

class AdminOrderController extends BaseController
{
    public function index(): string
    {
        $orders = (new OrderModel())
            ->select('orders.*, users.name, members.member_code')
            ->join('users', 'users.id = orders.user_id')
            ->join('members', 'members.id = orders.member_id')
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        return view('admin/orders', ['orders' => $orders]);
    }

    public function markPaid(int $id)
    {
        if (! (new OrderService())->markPaid($id)) {
            return redirect()->to('/admin/orders')->with('error', 'Order tidak bisa ditandai lunas.');
        }

        (new AuditService())->log('order.mark_paid', 'Order ditandai lunas.', ['order_id' => $id]);

        return redirect()->to('/admin/orders')->with('success', 'Order ditandai lunas.');
    }
}
