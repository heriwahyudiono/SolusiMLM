<?php

namespace App\Libraries;

use App\Models\MemberModel;

class MemberPlacementService
{
    public function __construct(private readonly MemberModel $members = new MemberModel())
    {
    }

    public function resolveParent(int $sponsorMemberId, string $preferredSide): array
    {
        $preferredSide = strtolower($preferredSide) === 'right' ? 'right' : 'left';
        $queue = [$sponsorMemberId];

        while ($queue !== []) {
            $candidateId = array_shift($queue);
            $children = $this->members
                ->select('id, placement_side')
                ->where('placement_parent_id', $candidateId)
                ->findAll();

            $occupied = array_column($children, 'id', 'placement_side');

            if (! isset($occupied[$preferredSide])) {
                return [
                    'placement_parent_id' => $candidateId,
                    'placement_side'      => $preferredSide,
                ];
            }

            foreach ([$preferredSide, $preferredSide === 'left' ? 'right' : 'left'] as $side) {
                if (isset($occupied[$side])) {
                    $queue[] = $occupied[$side];
                }
            }
        }

        return [
            'placement_parent_id' => $sponsorMemberId,
            'placement_side'      => $preferredSide,
        ];
    }
}
