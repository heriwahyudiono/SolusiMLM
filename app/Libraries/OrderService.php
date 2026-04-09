<?php

namespace App\Libraries;

use App\Models\MemberModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class OrderService
{
    public function __construct(
        private readonly OrderModel $orders = new OrderModel(),
        private readonly OrderItemModel $items = new OrderItemModel(),
        private readonly ProductModel $products = new ProductModel(),
        private readonly MemberModel $members = new MemberModel(),
        private readonly WalletService $wallets = new WalletService(),
    ) {
    }

    public function create(array $member, array $payload): int
    {
        $product = $this->products->find((int) $payload['product_id']);

        if ($product === null || (int) $product['stock'] <= 0) {
            throw new \RuntimeException('Produk tidak tersedia.');
        }

        $qty = max(1, (int) ($payload['qty'] ?? 1));
        $total = $qty * (float) $product['price'];
        $db = db_connect();
        $db->transStart();

        $orderId = $this->orders->insert([
            'order_no'       => 'ORD-' . strtoupper(bin2hex(random_bytes(4))),
            'user_id'        => $member['user_id'],
            'member_id'      => $member['id'],
            'total_amount'   => $total,
            'status'         => OrderModel::STATUS_PENDING,
            'payment_status' => 'pending',
            'notes'          => trim((string) ($payload['notes'] ?? '')),
        ], true);

        $this->items->insert([
            'order_id'         => $orderId,
            'product_id'       => $product['id'],
            'product_name'     => $product['name'],
            'qty'              => $qty,
            'unit_price'       => $product['price'],
            'subtotal'         => $total,
            'commission_value' => ((float) $product['commission_value']) * $qty,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            throw new \RuntimeException('Order gagal disimpan.');
        }

        return (int) $orderId;
    }

    public function markPaid(int $orderId): bool
    {
        $order = $this->orders->find($orderId);

        if ($order === null || $order['status'] === OrderModel::STATUS_PAID) {
            return false;
        }

        $item = $this->items->where('order_id', $orderId)->first();
        $product = $item ? $this->products->find((int) $item['product_id']) : null;
        $member = $this->members->find((int) $order['member_id']);

        if ($item === null || $product === null || $member === null) {
            return false;
        }

        $db = db_connect();
        $db->transStart();

        $this->orders->update($orderId, [
            'status'         => OrderModel::STATUS_PAID,
            'payment_status' => 'paid',
            'paid_at'        => date('Y-m-d H:i:s'),
        ]);

        $this->products->update($product['id'], [
            'stock' => max(0, (int) $product['stock'] - (int) $item['qty']),
        ]);

        if ((float) $item['commission_value'] > 0) {
            $this->wallets->credit($member, (float) $item['commission_value'], 'order_cashback', $orderId, 'Cashback pembelian produk.');
        }

        $db->transComplete();

        return $db->transStatus();
    }
}
