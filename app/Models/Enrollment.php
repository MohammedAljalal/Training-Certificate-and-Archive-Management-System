<?php
// app/Models/Enrollment.php

namespace App\Models;

use PDO;

class Enrollment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where  = ['1=1'];
        $params = [];

        if (! empty($filters['status'])) {
            $where[]  = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (! empty($filters['course_id'])) {
            $where[]  = 'e.course_id = :course_id';
            $params[':course_id'] = $filters['course_id'];
        }
        if (! empty($filters['participant_id'])) {
            $where[]  = 'e.participant_id = :participant_id';
            $params[':participant_id'] = $filters['participant_id'];
        }
        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(u.full_name LIKE :search OR c.title LIKE :search2 OR c.course_code LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT e.*, u.full_name, u.email, p.participant_code, c.title as course_title,
                    c.course_code, c.start_date, c.end_date,
                    cert.certificate_number, cert.id as cert_id
             FROM enrollments e
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN certificates cert ON cert.enrollment_id = e.id
             WHERE $whereStr
             ORDER BY e.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $where  = ['1=1'];
        $params = [];

        if (! empty($filters['status'])) {
            $where[]  = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (! empty($filters['course_id'])) {
            $where[]  = 'e.course_id = :course_id';
            $params[':course_id'] = $filters['course_id'];
        }
        if (! empty($filters['participant_id'])) {
            $where[]  = 'e.participant_id = :participant_id';
            $params[':participant_id'] = $filters['participant_id'];
        }
        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(u.full_name LIKE :search OR c.title LIKE :search2 OR c.course_code LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM enrollments e
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             WHERE $whereStr"
        );
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, u.full_name, u.email, p.participant_code, p.organization, p.phone,
                    c.title as course_title, c.course_code, c.start_date, c.end_date, c.description as course_desc,
                    cert.id as cert_id, cert.certificate_number, cert.status as cert_status
             FROM enrollments e
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN certificates cert ON cert.enrollment_id = e.id
             WHERE e.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function exists(int $participantId, int $courseId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM enrollments WHERE participant_id = ? AND course_id = ? LIMIT 1'
        );
        $stmt->execute([$participantId, $courseId]);
        return (bool)$stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO enrollments (participant_id, course_id, status, enrolled_at)
             VALUES (:participant_id, :course_id, :status, NOW())'
        );
        $stmt->execute([
            ':participant_id' => $data['participant_id'],
            ':course_id'      => $data['course_id'],
            ':status'         => $data['status'] ?? 'registered',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status, ?string $completedAt = null): bool
    {
        if ($status === 'completed' && $completedAt) {
            $stmt = $this->db->prepare(
                'UPDATE enrollments SET status = :status, completed_at = :completed_at WHERE id = :id'
            );
            return $stmt->execute([':status' => $status, ':completed_at' => $completedAt, ':id' => $id]);
        }
        $stmt = $this->db->prepare('UPDATE enrollments SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function getByParticipant(int $participantId): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, c.title as course_title, c.course_code, c.start_date, c.end_date,
                    cert.id as cert_id, cert.certificate_number, cert.status as cert_status
             FROM enrollments e
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN certificates cert ON cert.enrollment_id = e.id
             WHERE e.participant_id = ?
             ORDER BY e.enrolled_at DESC'
        );
        $stmt->execute([$participantId]);
        return $stmt->fetchAll();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM enrollments WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function getByParticipantAndCourse(int $participantId, int $courseId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM enrollments WHERE participant_id = ? AND course_id = ? LIMIT 1');
        $stmt->execute([$participantId, $courseId]);
        return $stmt->fetch() ?: null;
    }

    public function totalCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM enrollments')->fetchColumn();
    }

    public function completedCount(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM enrollments WHERE status = 'completed'")->fetchColumn();
    }

    public function statusCounts(): array
    {
        $stmt = $this->db->query(
            'SELECT status, COUNT(*) as cnt FROM enrollments GROUP BY status'
        );
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['status']] = $row['cnt'];
        }
        return $result;
    }
}
