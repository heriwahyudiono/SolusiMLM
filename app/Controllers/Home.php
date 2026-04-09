<?php

namespace App\Controllers;

use App\Libraries\SettingService;
use App\Models\PackageModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $packages = [];
        $products = [];

        try {
            $packages = (new PackageModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
            $products = (new ProductModel())->where('is_active', 1)->findAll(3);
        } catch (\Throwable) {
            // Halaman publik tetap tampil walau DB belum disiapkan.
        }

        $settings = new SettingService();

        return view('home/index', [
            'packages' => $packages,
            'products' => $products,
            'site' => [
                'badge' => (string) $settings->get('homepage_badge', 'Platform bisnis jaringan terpercaya'),
                'headline' => (string) $settings->get('homepage_headline', 'Bangun jaringan penjualan yang profesional dan berkembang bersama tim Anda.'),
                'subheadline' => (string) $settings->get('homepage_subheadline', 'Dirancang untuk mendukung pertumbuhan tim, bonus jaringan, dan penjualan produk dalam satu sistem yang rapi dan mudah dipantau.'),
                'contact_whatsapp' => (string) $settings->get('contact_whatsapp', '081234567890'),
                'manual_payment_instructions' => (string) $settings->get('manual_payment_instructions', ''),
            ],
        ]);
    }
}
