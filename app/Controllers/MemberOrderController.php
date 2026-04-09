<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\OrderModel;
use App\Models\ProductModel;

class MemberOrderController extends BaseController
{
    public function products(): string
    {
        $member = auth_member();

        return view('member/products', [
            'member'   => $member,
            'products' => (new ProductModel())->where('is_active', 1)->orderBy('id', 'DESC')->findAll(),
            'orders'   => $member ? (new OrderModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll() : [],
        ]);
    }

    public function store()
    {
        $member = auth_member();

        if ($member === null) {
            return redirect()->to('/login');
        }

        try {
            (new OrderService())->create($member, $this->request->getPost());
        } catch (\Throwable $exception) {
            return redirect()->back()->with('error', $exception->getMessage());
        }

        return redirect()->to('/member/products')->with('success', 'Order berhasil dibuat dan menunggu pembayaran.');
    }
}
