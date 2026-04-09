<?php

namespace App\Controllers;

use App\Models\MemberModel;

class MemberNetworkController extends BaseController
{
    public function index(): string
    {
        $member = auth_member();
        $members = new MemberModel();

        $direct = $member ? $members->where('sponsor_member_id', $member['id'])->findAll() : [];
        $left = $member ? $members->where('placement_parent_id', $member['id'])->where('placement_side', 'left')->first() : null;
        $right = $member ? $members->where('placement_parent_id', $member['id'])->where('placement_side', 'right')->first() : null;
        $lineage = [];
        $cursor = $member;

        while ($cursor !== null && ! empty($cursor['placement_parent_id'])) {
            $cursor = $members->find((int) $cursor['placement_parent_id']);

            if ($cursor === null) {
                break;
            }

            $lineage[] = $cursor;
        }

        return view('member/network', [
            'member' => $member,
            'direct' => $direct,
            'left'   => $left,
            'right'  => $right,
            'lineage' => $lineage,
        ]);
    }
}
