<?php
// app/Models/Course.php

namespace App\Models;

use PDO;

class Course
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where  = ['deleted_at IS NULL'];
        $params = [];

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(title LIKE :search OR course_code LIKE :search2)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
        }
        if (! empty($filters['status'])) {
            $where[]  = 'status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT * FROM courses WHERE $whereStr ORDER BY created_at DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $where  = ['deleted_at IS NULL'];
        $params = [];

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(title LIKE :search OR course_code LIKE :search2)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
        }
        if (! empty($filters['status'])) {
            $where[]  = 'status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM courses WHERE $whereStr");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM courses WHERE id = ? AND deleted_at IS NULL LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO courses (course_code, title, description, start_date, end_date, status)
             VALUES (:course_code, :title, :description, :start_date, :end_date, :status)'
        );
        $stmt->execute([
            ':course_code'  => $data['course_code'],
            ':title'        => $data['title'],
            ':description'  => $data['description'] ?? null,
            ':start_date'   => $data['start_date'],
            ':end_date'     => $data['end_date'],
            ':status'       => $data['status'] ?? 'upcoming',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE courses SET course_code=:course_code, title=:title, description=:description,
             start_date=:start_date, end_date=:end_date, status=:status WHERE id=:id'
        );
        return $stmt->execute([
            ':course_code'  => $data['course_code'],
            ':title'        => $data['title'],
            ':description'  => $data['description'] ?? null,
            ':start_date'   => $data['start_date'],
            ':end_date'     => $data['end_date'],
            ':status'       => $data['status'],
            ':id'           => $id,
        ]);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE courses SET deleted_at = NOW() WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function codeExists(string $code, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM courses WHERE course_code = ? AND id != ? AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$code, $excludeId]);
        return (bool)$stmt->fetch();
    }

    public function getEnrollmentCount(int $courseId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM enrollments WHERE course_id = ? AND status != "cancelled"');
        $stmt->execute([$courseId]);
        return (int)$stmt->fetchColumn();
    }

    public function getAvailableForParticipant(int $participantId): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id AND e.status != 'cancelled') as enrollment_count
             FROM courses c
             WHERE c.deleted_at IS NULL
               AND c.status IN ('upcoming', 'active')
               AND c.id NOT IN (
                   SELECT course_id FROM enrollments WHERE participant_id = ? AND status != 'cancelled'
               )
             ORDER BY c.start_date ASC"
        );
        $stmt->execute([$participantId]);
        return $stmt->fetchAll();
    }

    public function totalCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM courses WHERE deleted_at IS NULL')->fetchColumn();
    }

    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM courses WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT ?'
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
