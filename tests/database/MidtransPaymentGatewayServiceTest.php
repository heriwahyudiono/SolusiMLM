<?php

use App\Database\Seeds\MlmSeeder;
use App\Libraries\MidtransPaymentGatewayService;
use App\Libraries\SettingService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class MidtransPaymentGatewayServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $seed = MlmSeeder::class;

    public function testInvalidSignatureReturnsNull(): void
    {
        (new SettingService())->put('payment', 'midtrans_server_key', 'server-key', 'string');
        $service = new MidtransPaymentGatewayService();

        $normalized = $service->normalize([
            'order_id' => 'PAY-001',
            'status_code' => '200',
            'gross_amount' => '250000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ]);

        $this->assertNull($normalized);
    }
}
