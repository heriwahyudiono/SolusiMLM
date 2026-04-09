<?php

namespace App\Libraries;

use App\Models\PaymentTransactionModel;

class GenericPaymentGatewayService implements PaymentGatewayServiceInterface
{
    public function normalize(array $payload): ?array
    {
        $reference = trim((string) ($payload['reference_no'] ?? ''));
        $status = strtolower(trim((string) ($payload['status'] ?? '')));

        if ($reference === '' || $status === '') {
            return null;
        }

        return [
            'reference_no' => $reference,
            'provider' => trim((string) ($payload['provider'] ?? 'generic')) ?: 'generic',
            'provider_status' => $status,
            'provider_reference' => trim((string) ($payload['gateway_reference'] ?? '')) ?: null,
            'signature_status' => 'not_applicable',
            'status' => match ($status) {
                'paid', 'settlement', 'capture', 'approve', 'approved' => PaymentTransactionModel::STATUS_PAID,
                'expire', 'expired' => PaymentTransactionModel::STATUS_EXPIRED,
                'deny', 'denyed', 'cancel', 'cancelled', 'rejected', 'reject' => PaymentTransactionModel::STATUS_REJECTED,
                default => PaymentTransactionModel::STATUS_PENDING,
            },
            'paid_at' => $status === 'paid' ? date('Y-m-d H:i:s') : null,
            'expires_at' => null,
            'metadata' => $payload,
        ];
    }
}
