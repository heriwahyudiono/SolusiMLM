<?php

use App\Database\Seeds\MlmSeeder;
use App\Libraries\MemberPlacementService;
use App\Libraries\OrderService;
use App\Models\MemberModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Models\WalletLedgerModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PlacementAndOrderServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $seed = MlmSeeder::class;

    public function testPlacementServiceFallsThroughPreferredSide(): void
    {
        $users = new UserModel();
        $members = new MemberModel();
        $root = $members->findByCode('SOL-ROOT');

        $leftUser = $users->insert([
            'name' => 'Left',
            'username' => 'leftuser',
            'email' => 'left@test.local',
            'phone' => '081000000001',
            'password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
            'role' => UserModel::ROLE_MEMBER,
            'is_active' => 1,
        ], true);
        $leftMember = $members->insert([
            'user_id' => $leftUser,
            'member_code' => 'SOL-LFT1',
            'placement_parent_id' => $root['id'],
            'placement_side' => 'left',
            'activation_status' => MemberModel::STATUS_ACTIVE,
        ], true);

        $leftLeftUser = $users->insert([
            'name' => 'Left Left',
            'username' => 'leftleft',
            'email' => 'leftleft@test.local',
            'phone' => '081000000002',
            'password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
            'role' => UserModel::ROLE_MEMBER,
            'is_active' => 1,
        ], true);
        $members->insert([
            'user_id' => $leftLeftUser,
            'member_code' => 'SOL-LFT2',
            'placement_parent_id' => $leftMember,
            'placement_side' => 'left',
            'activation_status' => MemberModel::STATUS_ACTIVE,
        ]);

        $placement = (new MemberPlacementService())->resolveParent((int) $root['id'], 'left');

        $leftLeft = $members->where('member_code', 'SOL-LFT2')->first();

        $this->assertSame($leftLeft['id'], $placement['placement_parent_id']);
        $this->assertSame('left', $placement['placement_side']);
    }

    public function testMarkPaidOnlyCreditsAndCutsStockOnce(): void
    {
        $users = new UserModel();
        $members = new MemberModel();
        $products = new ProductModel();
        $orders = new OrderModel();
        $items = new OrderItemModel();
        $ledgers = new WalletLedgerModel();

        $userId = $users->insert([
            'name' => 'Buyer',
            'username' => 'buyer1',
            'email' => 'buyer@test.local',
            'phone' => '081222222222',
            'password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
            'role' => UserModel::ROLE_MEMBER,
            'is_active' => 1,
        ], true);

        $memberId = $members->insert([
            'user_id' => $userId,
            'member_code' => 'SOL-BUY1',
            'activation_status' => MemberModel::STATUS_ACTIVE,
        ], true);

        $product = $products->where('sku', 'PRD-BEAUTY-01')->first();

        $orderId = $orders->insert([
            'order_no' => 'ORD-TST-001',
            'user_id' => $userId,
            'member_id' => $memberId,
            'total_amount' => $product['price'],
            'status' => OrderModel::STATUS_PENDING,
            'payment_status' => 'pending',
        ], true);

        $items->insert([
            'order_id' => $orderId,
            'product_id' => $product['id'],
            'product_name' => $product['name'],
            'qty' => 1,
            'unit_price' => $product['price'],
            'subtotal' => $product['price'],
            'commission_value' => $product['commission_value'],
        ]);

        $service = new OrderService();

        $this->assertTrue($service->markPaid($orderId));
        $this->assertFalse($service->markPaid($orderId));

        $updatedProduct = $products->find($product['id']);
        $updatedMember = $members->find($memberId);
        $cashbackLedgers = $ledgers->where('member_id', $memberId)->where('source_type', 'order_cashback')->findAll();

        $this->assertSame((int) $product['stock'] - 1, (int) $updatedProduct['stock']);
        $this->assertSame((float) $product['commission_value'], (float) $updatedMember['wallet_balance']);
        $this->assertCount(1, $cashbackLedgers);
    }
}
