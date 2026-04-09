<?php

namespace App\Libraries;

use App\Models\MemberModel;
use App\Models\UserModel;

class AuthService
{
    private const SESSION_KEY = 'auth_user_id';

    public function __construct(
        private readonly UserModel $users = new UserModel(),
        private readonly MemberModel $members = new MemberModel(),
    ) {
    }

    public function attempt(string $identity, string $password): bool
    {
        $user = $this->users
            ->groupStart()
                ->where('email', $identity)
                ->orWhere('username', $identity)
            ->groupEnd()
            ->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return false;
        }

        if (! (bool) $user['is_active']) {
            return false;
        }

        session()->regenerate();
        session()->set(self::SESSION_KEY, (int) $user['id']);

        $this->users->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return true;
    }

    public function loginById(int $userId): void
    {
        session()->regenerate();
        session()->set(self::SESSION_KEY, $userId);
        $this->users->update($userId, ['last_login_at' => date('Y-m-d H:i:s')]);
    }

    public function logout(): void
    {
        session()->remove(self::SESSION_KEY);
        session()->regenerate();
    }

    public function id(): ?int
    {
        $userId = session()->get(self::SESSION_KEY);

        return $userId !== null ? (int) $userId : null;
    }

    public function user(): ?array
    {
        $userId = $this->id();

        if ($userId === null) {
            return null;
        }

        return $this->users->find($userId);
    }

    public function member(): ?array
    {
        $userId = $this->id();

        if ($userId === null) {
            return null;
        }

        return $this->members->where('user_id', $userId)->first();
    }

    public function check(): bool
    {
        return $this->id() !== null;
    }
}
