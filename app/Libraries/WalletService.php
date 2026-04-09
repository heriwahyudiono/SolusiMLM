<?php

namespace App\Libraries;

use App\Models\MemberModel;
use App\Models\WalletLedgerModel;

class WalletService
{
    public function __construct(
        private readonly MemberModel $members = new MemberModel(),
        private readonly WalletLedgerModel $ledgers = new WalletLedgerModel(),
    ) {
    }

    public function credit(array $member, float $amount, string $sourceType, int $sourceId, string $description): void
    {
        $this->post($member, abs($amount), 'credit', $sourceType, $sourceId, $description);
    }

    public function debit(array $member, float $amount, string $sourceType, int $sourceId, string $description): void
    {
        $this->post($member, abs($amount), 'debit', $sourceType, $sourceId, $description);
    }

    private function post(array $member, float $amount, string $direction, string $sourceType, int $sourceId, string $description): void
    {
        $db = db_connect();
        $db->transStart();

        $freshMember = $this->members->find($member['id']);
        if ($freshMember === null) {
            throw new \RuntimeException('Member wallet tidak ditemukan.');
        }

        $before = (float) ($freshMember['wallet_balance'] ?? 0);
        $after = $direction === 'credit' ? $before + $amount : $before - $amount;

        if ($direction === 'debit' && $after < 0) {
            throw new \RuntimeException('Saldo wallet tidak mencukupi.');
        }

        $this->members->update($member['id'], ['wallet_balance' => $after]);

        $this->ledgers->insert([
            'user_id'        => $freshMember['user_id'],
            'member_id'      => $freshMember['id'],
            'direction'      => $direction,
            'source_type'    => $sourceType,
            'source_id'      => $sourceId,
            'amount'         => $amount,
            'balance_before' => $before,
            'balance_after'  => $after,
            'description'    => $description,
            'status'         => 'posted',
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            throw new \RuntimeException('Posting wallet gagal diproses.');
        }
    }
}
