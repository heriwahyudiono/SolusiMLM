<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class PaymentProofService
{
    public function store(?UploadedFile $file): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $directory = WRITEPATH . 'uploads/payment-proofs';

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $name = $file->getRandomName();
        $file->move($directory, $name);

        return 'payment-proofs/' . $name;
    }
}
