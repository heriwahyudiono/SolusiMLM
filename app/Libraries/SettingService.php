<?php

namespace App\Libraries;

use App\Models\SettingModel;

class SettingService
{
    public function __construct(private readonly SettingModel $settings = new SettingModel())
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings->getValue($key, $default);
    }

    public function number(string $key, float $default = 0): float
    {
        return (float) $this->get($key, $default);
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key, $default ? '1' : '0');

        return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
    }

    public function all(): array
    {
        $rows = $this->settings->findAll();
        $result = [];

        foreach ($rows as $row) {
            $result[$row['key_name']] = $row['value'];
        }

        return $result;
    }

    public function put(string $group, string $key, mixed $value, string $type = 'string'): void
    {
        $existing = $this->settings->where('key_name', $key)->first();
        $data = [
            'group_name' => $group,
            'key_name' => $key,
            'value' => is_scalar($value) || $value === null ? (string) ($value ?? '') : json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'type' => $type,
        ];

        if ($existing === null) {
            $this->settings->insert($data);

            return;
        }

        $this->settings->update($existing['id'], $data);
    }
}
