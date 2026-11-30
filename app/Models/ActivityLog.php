<?php
// app/Models/ActivityLog.php

namespace App\Models;

use PDO;

class ActivityLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function log(
        ?int   $userId,
        string $action,
        string $entityType = '',
        ?int   $entityId   = null,
        string $description = ''
    ): void {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $action,
                $entityType,
                $entityId,
                $description,
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (\Throwable $e) {
            log_error('Failed to write activity log', ['error' => $e->getMessage()]);
        }
    }

    public function getAll(int $limit = 50, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT al.*, u.full_name, u.email
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             ORDER BY al.created_at DESC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function totalCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn();
    }
}
