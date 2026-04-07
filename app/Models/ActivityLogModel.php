<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'user_id', 'action', 'target_type', 'target_id', 'created_at',
    ];

    /**
     * Log an activity.
     */
    public function log(int $userId, string $action, ?string $targetType = null, ?int $targetId = null): void
    {
        $this->insert([
            'user_id'     => $userId,
            'action'      => $action,
            'target_type' => $targetType,
            'target_id'   => $targetId,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get recent activity for admin dashboard.
     */
    public function getRecent(int $limit = 10): array
    {
        return $this->select('activity_log.*, users.full_name as user_name')
                    ->join('users', 'users.id = activity_log.user_id', 'left')
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->findAll($limit);
    }
}
