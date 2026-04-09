<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\PaymentProofService;
use App\Libraries\SettingService;
use App\Models\PaymentTransactionModel;

class MemberPaymentController extends BaseController
{
    public function index(): string
    {
        $member = auth_member();

        return view('member/payments', [
            'member'   => $member,
            'payments' => $member ? (new PaymentTransactionModel())->where('member_id', $member['id'])->orderBy('id', 'DESC')->findAll() : [],
            'manualPaymentInstructions' => (string) (new SettingService())->get('manual_payment_instructions', ''),
        ]);
    }

    public function uploadProof(int $id)
    {
        $member = auth_member();

        if ($member === null) {
            return redirect()->to('/login');
        }

        $payments = new PaymentTransactionModel();
        $payment = $payments
            ->where('member_id', $member['id'])
            ->where('id', $id)
            ->first();

        if ($payment === null) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($payment['status'] === PaymentTransactionModel::STATUS_APPROVED) {
            return redirect()->back()->with('error', 'Pembayaran yang sudah diapprove tidak bisa diubah lagi.');
        }

        $proofPath = (new PaymentProofService())->store($this->request->getFile('proof_file'));

        $payments->update($id, [
            'proof_notes' => trim((string) $this->request->getPost('proof_notes')),
            'proof_path'  => $proofPath ?: $payment['proof_path'],
            'status'      => PaymentTransactionModel::STATUS_PENDING,
        ]);

        (new AuditService())->log('payment.proof_upload', 'Bukti pembayaran diunggah member.', ['payment_id' => $id, 'member_id' => $member['id']]);

        return redirect()->to('/member/payments')->with('success', 'Bukti pembayaran berhasil dikirim.');
    }
}
