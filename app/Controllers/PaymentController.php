<?php

namespace App\Controllers;

use App\Libraries\GenericPaymentGatewayService;
use App\Libraries\MidtransPaymentGatewayService;
use App\Libraries\PaymentGatewayServiceInterface;
use App\Libraries\PaymentService;

class PaymentController extends BaseController
{
    public function callback(string $provider = 'generic')
    {
        $gateway = $this->gateway($provider);
        $normalized = $gateway->normalize($this->request->getPost());

        if ($normalized === null) {
            return $this->response->setJSON(['message' => 'Invalid callback'])->setStatusCode(400);
        }

        $result = (new PaymentService())->handleGatewayCallback($normalized);

        return $this->response->setJSON(['message' => $result['message']])->setStatusCode($result['code']);
    }

    private function gateway(string $provider): PaymentGatewayServiceInterface
    {
        return strtolower($provider) === 'midtrans'
            ? new MidtransPaymentGatewayService()
            : new GenericPaymentGatewayService();
    }
}
