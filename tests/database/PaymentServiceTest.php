<?php

use App\Database\Seeds\MlmSeeder;
use App\Libraries\PaymentService;
use App\Models\MemberModel;
use App\Models\PackageModel;
use App\Models\PaymentTransactionModel;
use App\Models\UserModel;
use App\Models\WalletLedgerModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PaymentServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $seed = MlmSeeder::class;

    public function testGatewayCallbackActivatesOnlyOnce(): void
    {
        $users = new UserModel();
        $members = new MemberModel();
        $packages = new PackageModel();
        $payments = new PaymentTransactionModel();
        $ledgers = new WalletLedgerModel();

        $root = $members->findByCode('SOL-ROOT');
        $package = $packages->where('slug', 'starter')->first();

        $userId = $users->insert([
            'name' => 'Member Test',
            'username' => 'membertest',
            'email' => 'member@test.local',
            'phone' => '081111111111',
            'password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
            'role' => UserModel::ROLE_MEMBER,
            'is_active' => 1,
        ], true);

        $memberId = $members->insert([
            'user_id' => $userId,
            'member_code' => 'SOL-TST1',
            'sponsor_member_id' => $root['id'],
            'placement_parent_id' => $root['id'],
            'placement_side' => 'left',
            'package_id' => $package['id'],
            'activation_status' => MemberModel::STATUS_PENDING,
        ], true);

        $paymentId = $payments->insert([
            'user_id' => $userId,
            'member_id' => $memberId,
            'package_id' => $package['id'],
            'reference_no' => 'PAY-TST-001',
            'channel' => 'gateway',
            'provider' => 'midtrans',
            'amount' => $package['price'],
            'status' => PaymentTransactionModel::STATUS_PENDING,
        ], true);

        $service = new PaymentService();
        $notification = [
            'reference_no' => 'PAY-TST-001',
            'provider' => 'midtrans',
            'provider_status' => 'settlement',
            'provider_reference' => 'MID-123',
            'signature_status' => 'valid',
            'status' => PaymentTransactionModel::STATUS_PAID,
            'paid_at' => date('Y-m-d H:i:s'),
            'expires_at' => null,
            'metadata' => ['source' => 'test'],
        ];

        $first = $service->handleGatewayCallback($notification);
        $second = $service->handleGatewayCallback($notification);

        $payment = $payments->find($paymentId);
        $member = $members->find($memberId);
        $rootAfter = $members->find($root['id']);
        $sponsorLedgers = $ledgers->where('member_id', $root['id'])->where('source_type', 'sponsor_bonus')->findAll();

        $this->assertSame(200, $first['code']);
        $this->assertSame('ok', $first['message']);
        $this->assertSame(200, $second['code']);
        $this->assertSame('Already approved', $second['message']);
        $this->assertSame(MemberModel::STATUS_ACTIVE, $member['activation_status']);
        $this->assertSame(PaymentTransactionModel::STATUS_APPROVED, $payment['status']);
        $this->assertSame((float) $package['sponsor_bonus'], (float) $rootAfter['wallet_balance']);
        $this->assertCount(1, $sponsorLedgers);
    }
}
