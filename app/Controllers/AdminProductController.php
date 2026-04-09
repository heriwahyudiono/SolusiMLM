<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Models\ProductModel;

class AdminProductController extends BaseController
{
    public function index(): string
    {
        $products = (new ProductModel())->orderBy('id', 'DESC')->findAll();

        return view('admin/products', ['products' => $products]);
    }

    public function save()
    {
        $data = $this->payload();
        (new ProductModel())->insert($data);
        (new AuditService())->log('product.create', 'Produk dibuat.', $data);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dibuat.');
    }

    public function update(int $id)
    {
        $data = $this->payload();
        (new ProductModel())->update($id, $data);
        (new AuditService())->log('product.update', 'Produk diperbarui.', ['id' => $id] + $data);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    private function payload(): array
    {
        return [
            'sku'              => trim((string) $this->request->getPost('sku')),
            'name'             => trim((string) $this->request->getPost('name')),
            'price'            => (float) $this->request->getPost('price'),
            'stock'            => (int) $this->request->getPost('stock'),
            'commission_value' => (float) $this->request->getPost('commission_value'),
            'description'      => trim((string) $this->request->getPost('description')),
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }
}
