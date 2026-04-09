<?php

namespace App\Controllers;

use App\Libraries\ActivationService;
use App\Libraries\AuditService;
use App\Models\PaymentTransactionModel;

class AdminPaymentController extends BaseController
{
    public function index(): string
    {
        $payments = (new PaymentTransactionModel())
            ->select('payment_transactions.*, users.name, members.member_code, packages.name as package_name')
            ->join('users', 'users.id = payment_transactions.user_id')
            ->join('members', 'members.id = payment_transactions.member_id')
            ->join('packages', 'packages.id = payment_transactions.package_id')
            ->orderBy('payment_transactions.id', 'DESC')
            ->findAll();

        return view('admin/payments', ['payments' => $payments]);
    }

    public function approve(int $id)
    {
        if (! (new ActivationService())->activatePayment($id)) {
            return redirect()->to('/admin/payments')->with('error', 'Pembayaran tidak bisa diaktivasi atau sudah diproses.');
        }

        (new AuditService())->log('payment.approve', 'Pembayaran diapprove.', ['payment_id' => $id]);

        return redirect()->to('/admin/payments')->with('success', 'Pembayaran berhasil diaktivasi.');
    }

    public function reject(int $id)
    {
        $payments = new PaymentTransactionModel();
        $payment = $payments->find($id);

        if ($payment === null || $payment['status'] === PaymentTransactionModel::STATUS_APPROVED) {
            return redirect()->to('/admin/payments')->with('error', 'Pembayaran tidak bisa ditolak.');
        }

        $payments->update($id, [
            'status' => PaymentTransactionModel::STATUS_REJECTED,
            'provider_status' => 'manual_rejected',
        ]);
        (new AuditService())->log('payment.reject', 'Pembayaran ditolak.', ['payment_id' => $id]);

        return redirect()->to('/admin/payments')->with('success', 'Pembayaran ditandai ditolak.');
    }

    public function notes(int $id)
    {
        $notes = trim((string) $this->request->getPost('admin_notes'));
        (new PaymentTransactionModel())->update($id, ['admin_notes' => $notes]);
        (new AuditService())->log('payment.notes', 'Catatan pembayaran diperbarui.', ['payment_id' => $id]);

        return redirect()->to('/admin/payments')->with('success', 'Catatan pembayaran diperbarui.');
    }
}
