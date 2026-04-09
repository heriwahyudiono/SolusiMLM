<?php

namespace App\Libraries;

use App\Models\MemberModel;
use App\Models\PackageModel;
use App\Models\PaymentTransactionModel;

class ActivationService
{
    public function __construct(
        private readonly MemberModel $members = new MemberModel(),
        private readonly PackageModel $packages = new PackageModel(),
        private readonly PaymentTransactionModel $payments = new PaymentTransactionModel(),
        private readonly WalletService $wallets = new WalletService(),
        private readonly CommissionService $commissions = new CommissionService(),
    ) {
    }

    public function activatePayment(int $paymentId): bool
    {
        $payment = $this->payments->find($paymentId);

        if ($payment === null) {
            return false;
        }

        if (in_array($payment['status'], [PaymentTransactionModel::STATUS_APPROVED], true)) {
            return false;
        }

        $member = $this->members->find((int) $payment['member_id']);
        $package = $this->packages->find((int) $payment['package_id']);

        if ($member === null || $package === null) {
            return false;
        }

        $db = db_connect();
        $db->transStart();

        $this->payments->update($paymentId, [
            'status'      => PaymentTransactionModel::STATUS_APPROVED,
            'approved_at' => date('Y-m-d H:i:s'),
            'paid_at'     => $payment['paid_at'] ?: date('Y-m-d H:i:s'),
        ]);

        $wasActive = ($member['activation_status'] ?? null) === MemberModel::STATUS_ACTIVE;

        $this->members->update($member['id'], [
            'package_id'        => $package['id'],
            'activation_status' => MemberModel::STATUS_ACTIVE,
            'activated_at'      => date('Y-m-d H:i:s'),
        ]);

        if (! $wasActive && ! empty($member['sponsor_member_id']) && (float) $package['sponsor_bonus'] > 0) {
            $sponsor = $this->members->find((int) $member['sponsor_member_id']);

            if ($sponsor !== null) {
                $this->wallets->credit($sponsor, (float) $package['sponsor_bonus'], 'sponsor_bonus', $member['id'], 'Bonus sponsor langsung.');
            }
        }

        if (! $wasActive) {
            $member = $this->members->find($member['id']);
            $this->commissions->distributeBinaryVolume($member, (float) $package['bv']);
        }

        $db->transComplete();

        return $db->transStatus();
    }
}
