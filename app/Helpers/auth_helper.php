<?php

use App\Models\UserModel;

if (! function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return service('auth')->user();
    }
}

if (! function_exists('auth_member')) {
    function auth_member(): ?array
    {
        return service('auth')->member();
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return service('auth')->check();
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        $user = auth_user();

        return $user !== null && in_array($user['role'], [UserModel::ROLE_ADMIN, UserModel::ROLE_SUPER_ADMIN], true);
    }
}

if (! function_exists('currency_idr')) {
    function currency_idr(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

if (! function_exists('old_or_default')) {
    function old_or_default(string $field, mixed $default = ''): mixed
    {
        $old = old($field);

        return $old !== null ? $old : $default;
    }
}
