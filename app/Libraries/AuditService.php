<?php

namespace App\Libraries;

use App\Models\AuditLogModel;

class AuditService
{
    public function __construct(private readonly AuditLogModel $logs = new AuditLogModel())
    {
    }

    public function log(string $action, string $message, array $context = []): void
    {
        [$targetType, $targetId] = $this->inferTarget($context);
        $actor = auth_user();

        $this->logs->insert([
            'actor_user_id' => $actor['id'] ?? null,
            'actor_name' => $actor['username'] ?? 'system',
            'target_type' => $targetType,
            'target_id' => $targetId,
            'action' => $action,
            'message' => $message,
            'context' => json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function latest(int $limit = 50): array
    {
        $rows = $this->logs->orderBy('id', 'DESC')->findAll($limit);

        return array_map(static function (array $row): array {
            $row['context'] = ! empty($row['context']) ? json_decode((string) $row['context'], true) : [];

            return $row;
        }, $rows);
    }

    private function inferTarget(array $context): array
    {
        foreach ($context as $key => $value) {
            if (! str_ends_with((string) $key, '_id')) {
                continue;
            }

            $targetType = substr((string) $key, 0, -3);

            return [$targetType, is_numeric($value) ? (int) $value : null];
        }

        return [null, null];
    }
}
