<?php

use App\Database\Seeds\MlmSeeder;
use App\Libraries\PasswordResetService;
use App\Models\PasswordResetModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PasswordResetServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $seed = MlmSeeder::class;

    public function testCreateAndResetPasswordFlow(): void
    {
        $service = new PasswordResetService();
        $result = $service->create('admin@solusimlm.local');

        $this->assertNotNull($result);
        $this->assertArrayHasKey('token', $result);
        $this->assertNotNull($service->verify($result['token']));
        $this->assertTrue($service->reset($result['token'], 'new-admin-pass'));
        $this->assertNull($service->verify($result['token']));

        $admin = (new UserModel())->where('email', 'admin@solusimlm.local')->first();
        $resetRow = (new PasswordResetModel())->where('email', 'admin@solusimlm.local')->first();

        $this->assertNotNull($admin);
        $this->assertNotNull($resetRow);
        $this->assertTrue(password_verify('new-admin-pass', $admin['password_hash']));
        $this->assertNotNull($resetRow['used_at']);
    }
}
