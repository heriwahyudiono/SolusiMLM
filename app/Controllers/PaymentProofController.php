<?php

namespace App\Controllers;

use App\Models\PaymentTransactionModel;

class PaymentProofController extends BaseController
{
    public function show(int $id)
    {
        $payment = (new PaymentTransactionModel())->find($id);

        if ($payment === null || empty($payment['proof_path'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $member = auth_member();

        if (! is_admin() && ($member === null || (int) $payment['member_id'] !== (int) $member['id'])) {
            return redirect()->to('/')->with('error', 'Anda tidak berhak melihat bukti ini.');
        }

        $path = WRITEPATH . 'uploads/' . $payment['proof_path'];

        if (! is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response->download($path, null, true);
    }
}
