<?php

namespace App\Libraries;

interface PaymentGatewayServiceInterface
{
    public function normalize(array $payload): ?array;
}
