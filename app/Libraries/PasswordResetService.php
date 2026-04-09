<?php

namespace App\Libraries;

use App\Models\PasswordResetModel;
use App\Models\UserModel;

class PasswordResetService
{
    public function __construct(
        private readonly UserModel $users = new UserModel(),
        private readonly PasswordResetModel $resets = new PasswordResetModel(),
    ) {
    }

    public function create(string $email): ?array
    {
        $email = trim(strtolower($email));
        $user = $this->users->where('email', $email)->first();

        if ($user === null || ! (bool) $user['is_active']) {
            return null;
        }

        $token = bin2hex(random_bytes(24));
        $hash = password_hash($token, PASSWORD_DEFAULT);

        $this->resets
            ->where('email', $email)
            ->where('used_at', null)
            ->set(['used_at' => date('Y-m-d H:i:s')])
            ->update();

        $id = $this->resets->insert([
            'user_id' => $user['id'],
            'email' => $email,
            'token_hash' => $hash,
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ], true);

        return [
            'id' => $id,
            'token' => $token,
            'user' => $user,
        ];
    }

    public function verify(string $token): ?array
    {
        $token = trim($token);

        if ($token === '') {
            return null;
        }

        $records = $this->resets
            ->where('used_at', null)
            ->orderBy('id', 'DESC')
            ->findAll();

        $now = date('Y-m-d H:i:s');

        foreach ($records as $record) {
            if ($record['expires_at'] < $now) {
                continue;
            }

            if (password_verify($token, $record['token_hash'])) {
                return $record;
            }
        }

        return null;
    }

    public function reset(string $token, string $password): bool
    {
        $record = $this->verify($token);

        if ($record === null) {
            return false;
        }

        $db = db_connect();
        $db->transStart();

        $this->users->update((int) $record['user_id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $this->resets->update((int) $record['id'], [
            'used_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        return $db->transStatus();
    }
}
