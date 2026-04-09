<?php

namespace App\Libraries;

use App\Models\PaymentTransactionModel;

class PaymentService
{
    public function __construct(
        private readonly PaymentTransactionModel $payments = new PaymentTransactionModel(),
        private readonly ActivationService $activations = new ActivationService(),
    ) {
    }

    public function handleGatewayCallback(array $notification): array
    {
        $payment = $this->payments->where('reference_no', $notification['reference_no'])->first();

        if ($payment === null) {
            return ['ok' => false, 'code' => 404, 'message' => 'Payment not found'];
        }

        $update = [
            'provider' => $notification['provider'],
            'provider_status' => $notification['provider_status'],
            'provider_reference' => $notification['provider_reference'],
            'gateway_reference' => $notification['provider_reference'],
            'signature_status' => $notification['signature_status'],
            'metadata' => json_encode($notification['metadata'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];

        if (! empty($notification['expires_at'])) {
            $update['expires_at'] = $notification['expires_at'];
        }

        if ($payment['status'] === PaymentTransactionModel::STATUS_APPROVED) {
            $this->payments->update($payment['id'], $update);

            return ['ok' => true, 'code' => 200, 'message' => 'Already approved'];
        }

        if ($notification['status'] !== PaymentTransactionModel::STATUS_PAID) {
            $update['status'] = $notification['status'];
            $this->payments->update($payment['id'], $update);

            return ['ok' => true, 'code' => 200, 'message' => 'Ignored'];
        }

        $update['status'] = PaymentTransactionModel::STATUS_PAID;
        $update['paid_at'] = $notification['paid_at'] ?? date('Y-m-d H:i:s');
        $this->payments->update($payment['id'], $update);

        $activated = $this->activations->activatePayment((int) $payment['id']);

        return [
            'ok' => $activated,
            'code' => $activated ? 200 : 422,
            'message' => $activated ? 'ok' : 'Activation failed',
        ];
    }
}
