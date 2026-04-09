<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Models\PackageModel;

class AdminPackageController extends BaseController
{
    public function index(): string
    {
        return view('admin/packages', [
            'packages' => (new PackageModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function save()
    {
        $data = $this->collectPayload();
        (new PackageModel())->insert($data);
        (new AuditService())->log('package.create', 'Paket baru dibuat.', $data);

        return redirect()->to('/admin/packages')->with('success', 'Paket berhasil dibuat.');
    }

    public function update(int $id)
    {
        $data = $this->collectPayload();
        (new PackageModel())->update($id, $data);
        (new AuditService())->log('package.update', 'Paket diperbarui.', ['id' => $id] + $data);

        return redirect()->to('/admin/packages')->with('success', 'Paket berhasil diperbarui.');
    }

    private function collectPayload(): array
    {
        return [
            'name'          => trim((string) $this->request->getPost('name')),
            'slug'          => trim((string) $this->request->getPost('slug')),
            'price'         => (float) $this->request->getPost('price'),
            'bv'            => (int) $this->request->getPost('bv'),
            'sponsor_bonus' => (float) $this->request->getPost('sponsor_bonus'),
            'pairing_bonus' => (float) $this->request->getPost('pairing_bonus'),
            'description'   => trim((string) $this->request->getPost('description')),
            'sort_order'    => (int) $this->request->getPost('sort_order'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }
}
