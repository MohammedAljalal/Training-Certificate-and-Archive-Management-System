<?php
// app/Models/Participant.php

namespace App\Models;

use PDO;

class Participant
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where  = ['p.deleted_at IS NULL'];
        $params = [];

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(u.full_name LIKE :search OR u.email LIKE :search2 OR p.participant_code LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }
        if (! empty($filters['status'])) {
            $where[]  = 'u.is_active = :is_active';
            $params[':is_active'] = ($filters['status'] === 'active') ? 1 : 0;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT p.*, u.full_name, u.email, u.is_active, u.last_login_at
             FROM participants p
             JOIN users u ON p.user_id = u.id
             WHERE $whereStr
             ORDER BY p.created_at DESC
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
        $where  = ['p.deleted_at IS NULL'];
        $params = [];

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(u.full_name LIKE :search OR u.email LIKE :search2 OR p.participant_code LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }
        if (! empty($filters['status'])) {
            $where[]  = 'u.is_active = :is_active';
            $params[':is_active'] = ($filters['status'] === 'active') ? 1 : 0;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM participants p JOIN users u ON p.user_id = u.id WHERE $whereStr"
        );
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.full_name, u.email, u.is_active, u.last_login_at, u.created_at as user_created_at
             FROM participants p
             JOIN users u ON p.user_id = u.id
             WHERE p.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.full_name, u.email, u.is_active
             FROM participants p
             JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ? LIMIT 1'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO participants (user_id, participant_code, phone, organization)
             VALUES (:user_id, :participant_code, :phone, :organization)'
        );
        $stmt->execute([
            ':user_id'          => $userId,
            ':participant_code' => $data['participant_code'],
            ':phone'            => $data['phone'] ?? null,
            ':organization'     => $data['organization'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];
        foreach (['phone', 'organization'] as $f) {
            if (array_key_exists($f, $data)) {
                $fields[] = "$f = :$f";
                $params[":$f"] = $data[$f];
            }
        }
        if (empty($fields)) return false;
        $params[':id'] = $id;
        $stmt = $this->db->prepare('UPDATE participants SET ' . implode(', ', $fields) . ' WHERE id = :id');
        return $stmt->execute($params);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE participants SET deleted_at = NOW() WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE participants SET deleted_at = NULL WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function codeExists(string $code, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM participants WHERE participant_code = ? AND id != ? LIMIT 1');
        $stmt->execute([$code, $excludeId]);
        return (bool)$stmt->fetch();
    }

    public function generateCode(): string
    {
        $year = date('Y');
        $stmt = $this->db->prepare(
            "SELECT participant_code FROM participants WHERE participant_code LIKE :prefix ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([':prefix' => "PART-$year-%"]);
        $last = $stmt->fetchColumn();
        if ($last) {
            $num = (int)substr($last, -4) + 1;
        } else {
            $num = 1;
        }
        return sprintf('PART-%s-%04d', $year, $num);
    }

    public function totalCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM participants WHERE deleted_at IS NULL')->fetchColumn();
    }
}
