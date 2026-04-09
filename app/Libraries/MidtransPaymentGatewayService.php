<?php

namespace App\Libraries;

use App\Models\PaymentTransactionModel;

class MidtransPaymentGatewayService implements PaymentGatewayServiceInterface
{
    public function __construct(private readonly SettingService $settings = new SettingService())
    {
    }

    public function normalize(array $payload): ?array
    {
        $reference = trim((string) ($payload['order_id'] ?? ''));
        $transactionStatus = strtolower(trim((string) ($payload['transaction_status'] ?? '')));

        if ($reference === '' || $transactionStatus === '') {
            return null;
        }

        $signature = trim((string) ($payload['signature_key'] ?? ''));
        $serverKey = trim((string) $this->settings->get('midtrans_server_key', ''));
        $statusCode = trim((string) ($payload['status_code'] ?? ''));
        $grossAmount = trim((string) ($payload['gross_amount'] ?? ''));
        $expectedSignature = $serverKey !== '' ? hash('sha512', $reference . $statusCode . $grossAmount . $serverKey) : '';
        $signatureStatus = $serverKey === '' ? 'skipped' : ($signature !== '' && hash_equals($expectedSignature, $signature) ? 'valid' : 'invalid');

        if ($signatureStatus === 'invalid') {
            return null;
        }

        $mappedStatus = match ($transactionStatus) {
            'capture', 'settlement' => PaymentTransactionModel::STATUS_PAID,
            'expire' => PaymentTransactionModel::STATUS_EXPIRED,
            'deny', 'cancel' => PaymentTransactionModel::STATUS_REJECTED,
            default => PaymentTransactionModel::STATUS_PENDING,
        };

        return [
            'reference_no' => $reference,
            'provider' => 'midtrans',
            'provider_status' => $transactionStatus,
            'provider_reference' => trim((string) ($payload['transaction_id'] ?? '')) ?: null,
            'signature_status' => $signatureStatus,
            'status' => $mappedStatus,
            'paid_at' => $mappedStatus === PaymentTransactionModel::STATUS_PAID ? date('Y-m-d H:i:s') : null,
            'expires_at' => trim((string) ($payload['expiry_time'] ?? '')) ?: null,
            'metadata' => $payload,
        ];
    }
}
