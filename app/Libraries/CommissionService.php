<?php

namespace App\Libraries;

use App\Models\MemberModel;

class CommissionService
{
    public function __construct(
        private readonly MemberModel $members = new MemberModel(),
        private readonly SettingService $settings = new SettingService(),
        private readonly WalletService $wallets = new WalletService(),
    ) {
    }

    public function distributeBinaryVolume(array $member, float $volume): void
    {
        $current = $member;

        while (! empty($current['placement_parent_id'])) {
            $parent = $this->members->find((int) $current['placement_parent_id']);

            if ($parent === null) {
                break;
            }

            $field = ($current['placement_side'] ?? 'left') === 'right' ? 'right_volume' : 'left_volume';
            $newVolume = (float) ($parent[$field] ?? 0) + $volume;

            $this->members->update($parent['id'], [$field => $newVolume]);
            $this->processPairBonus((int) $parent['id']);

            $current = $parent;
        }
    }

    private function processPairBonus(int $memberId): void
    {
        $member = $this->members->find($memberId);

        if ($member === null) {
            return;
        }

        $pairVolume = max(1, (int) $this->settings->number('pair_volume', 100));
        $pairBonus = $this->settings->number('pair_bonus', 25000);
        $availablePairs = intdiv((int) min($member['left_volume'], $member['right_volume']), $pairVolume);
        $pendingPairs = $availablePairs - (int) ($member['total_pairs'] ?? 0);

        if ($pendingPairs <= 0) {
            return;
        }

        $bonusAmount = $pendingPairs * $pairBonus;

        $this->members->update($memberId, [
            'total_pairs'  => (int) $member['total_pairs'] + $pendingPairs,
            'pair_balance' => (float) ($member['pair_balance'] ?? 0) + $bonusAmount,
        ]);

        $updatedMember = $this->members->find($memberId);
        $this->wallets->credit($updatedMember, $bonusAmount, 'binary_pair', $memberId, 'Bonus pasangan binari.');
        $this->applyMatchingBonus($updatedMember, $bonusAmount);
    }

    private function applyMatchingBonus(array $member, float $pairBonus): void
    {
        $matchingPercent = $this->settings->number('matching_bonus_percent', 10);

        if ($matchingPercent <= 0 || empty($member['sponsor_member_id'])) {
            return;
        }

        $sponsor = $this->members->find((int) $member['sponsor_member_id']);

        if ($sponsor === null || ($sponsor['activation_status'] ?? null) !== MemberModel::STATUS_ACTIVE) {
            return;
        }

        $bonus = $pairBonus * ($matchingPercent / 100);

        if ($bonus <= 0) {
            return;
        }

        $this->wallets->credit($sponsor, $bonus, 'matching_bonus', (int) $member['id'], 'Matching bonus dari pair downline.');
    }
}
