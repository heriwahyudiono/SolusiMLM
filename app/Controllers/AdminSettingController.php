<?php

namespace App\Controllers;

use App\Libraries\AuditService;
use App\Libraries\SettingService;
use App\Models\SettingModel;

class AdminSettingController extends BaseController
{
    public function index(): string
    {
        $settings = (new SettingModel())->orderBy('group_name', 'ASC')->orderBy('key_name', 'ASC')->findAll();

        return view('admin/settings', [
            'settings' => $settings,
            'settingValues' => (new SettingService())->all(),
            'auditLogs' => (new AuditService())->latest(30),
        ]);
    }

    public function save()
    {
        $settings = $this->request->getPost('settings');
        $settingService = new SettingService();

        if (is_array($settings) && $settings !== []) {
            $map = [
                'homepage_badge' => ['site', 'string'],
                'homepage_headline' => ['site', 'string'],
                'homepage_subheadline' => ['site', 'string'],
                'contact_whatsapp' => ['site', 'string'],
                'manual_payment_instructions' => ['payment', 'string'],
                'midtrans_server_key' => ['payment', 'string'],
                'midtrans_client_key' => ['payment', 'string'],
                'min_withdraw' => ['wallet', 'number'],
                'pair_volume' => ['bonus', 'number'],
                'pair_bonus' => ['bonus', 'number'],
                'matching_bonus_percent' => ['bonus', 'number'],
            ];

            foreach ($map as $key => [$group, $type]) {
                if (! array_key_exists($key, $settings)) {
                    continue;
                }

                $settingService->put($group, $key, trim((string) $settings[$key]), $type);
            }

            (new AuditService())->log('setting.bulk_save', 'Setting inti disimpan.', ['updated_keys' => array_keys($settings)]);

            return redirect()->to('/admin/settings')->with('success', 'Setting berhasil disimpan.');
        }

        $settingModel = new SettingModel();
        $key = trim((string) $this->request->getPost('key_name'));
        $existing = $settingModel->where('key_name', $key)->first();
        $data = [
            'group_name' => trim((string) $this->request->getPost('group_name')),
            'key_name'   => $key,
            'value'      => trim((string) $this->request->getPost('value')),
            'type'       => trim((string) ($this->request->getPost('type') ?: 'string')),
        ];

        if ($existing === null) {
            $settingModel->insert($data);
        } else {
            $settingModel->update($existing['id'], $data);
        }

        (new AuditService())->log('setting.save', 'Setting disimpan.', $data);

        return redirect()->to('/admin/settings')->with('success', 'Setting berhasil disimpan.');
    }
}
