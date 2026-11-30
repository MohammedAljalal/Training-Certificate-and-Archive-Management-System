<?php
// app/Models/Certificate.php

namespace App\Models;

use PDO;

class Certificate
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
            $where[]  = 'cert.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (isset($filters['archived'])) {
            if ($filters['archived']) {
                $where[] = 'cert.archived_at IS NOT NULL';
            } else {
                $where[] = 'cert.archived_at IS NULL';
            }
        }
        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(cert.certificate_number LIKE :search OR u.full_name LIKE :search2 OR c.title LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT cert.*, u.full_name, p.participant_code, c.title as course_title,
                    c.course_code, e.status as enrollment_status,
                    au.full_name as issued_by_name
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN users au ON cert.created_by = au.id
             WHERE $whereStr
             ORDER BY cert.issued_at DESC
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
            $where[]  = 'cert.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (isset($filters['archived'])) {
            $where[] = $filters['archived'] ? 'cert.archived_at IS NOT NULL' : 'cert.archived_at IS NULL';
        }
        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $where[]  = '(cert.certificate_number LIKE :search OR u.full_name LIKE :search2 OR c.title LIKE :search3)';
            $params[':search']  = $s;
            $params[':search2'] = $s;
            $params[':search3'] = $s;
        }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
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
            'SELECT cert.*, u.full_name, p.participant_code, p.organization, p.phone,
                    c.title as course_title, c.course_code, c.description as course_desc,
                    c.start_date, c.end_date,
                    e.status as enrollment_status, e.enrolled_at,
                    au.full_name as issued_by_name
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN users au ON cert.created_by = au.id
             WHERE cert.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByNumber(string $number): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT cert.*, u.full_name, p.participant_code,
                    c.title as course_title, c.course_code,
                    e.status as enrollment_status
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             WHERE cert.certificate_number = ? LIMIT 1'
        );
        $stmt->execute([$number]);
        return $stmt->fetch() ?: null;
    }

    public function search(string $query): array
    {
        $s = '%' . $query . '%';
        $stmt = $this->db->prepare(
            'SELECT cert.*, u.full_name, p.participant_code,
                    c.title as course_title, c.course_code
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
             JOIN participants p ON e.participant_id = p.id
             JOIN users u ON p.user_id = u.id
             JOIN courses c ON e.course_id = c.id
             WHERE cert.certificate_number LIKE :s OR u.full_name LIKE :s2
             ORDER BY cert.issued_at DESC
             LIMIT 50'
        );
        $stmt->execute([':s' => $s, ':s2' => $s]);
        return $stmt->fetchAll();
    }

    public function existsForEnrollment(int $enrollmentId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM certificates WHERE enrollment_id = ? LIMIT 1');
        $stmt->execute([$enrollmentId]);
        return (bool)$stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO certificates
             (enrollment_id, certificate_number, completion_date, issued_at, status, pdf_path, created_by)
             VALUES
             (:enrollment_id, :certificate_number, :completion_date, NOW(), :status, :pdf_path, :created_by)'
        );
        $stmt->execute([
            ':enrollment_id'     => $data['enrollment_id'],
            ':certificate_number'=> $data['certificate_number'],
            ':completion_date'   => $data['completion_date'],
            ':status'            => $data['status'] ?? 'valid',
            ':pdf_path'          => $data['pdf_path'] ?? null,
            ':created_by'        => $data['created_by'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updatePdfPath(int $id, string $pdfPath): bool
    {
        $stmt = $this->db->prepare('UPDATE certificates SET pdf_path = ? WHERE id = ?');
        return $stmt->execute([$pdfPath, $id]);
    }

    public function revoke(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE certificates SET status = 'revoked' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function reinstate(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE certificates SET status = 'valid' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function archive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE certificates SET archived_at = NOW() WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function unarchive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE certificates SET archived_at = NULL WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function totalCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM certificates')->fetchColumn();
    }

    public function archivedCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM certificates WHERE archived_at IS NOT NULL')->fetchColumn();
    }

    public function getByParticipant(int $participantId): array
    {
        $stmt = $this->db->prepare(
            'SELECT cert.*, c.title as course_title, c.course_code
             FROM certificates cert
             JOIN enrollments e ON cert.enrollment_id = e.id
             JOIN courses c ON e.course_id = c.id
             WHERE e.participant_id = ?
             ORDER BY cert.issued_at DESC'
        );
        $stmt->execute([$participantId]);
        return $stmt->fetchAll();
    }

    public function numberExists(string $number): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM certificates WHERE certificate_number = ? LIMIT 1');
        $stmt->execute([$number]);
        return (bool)$stmt->fetch();
    }

    public function generateUniqueNumber(): string
    {
        $year = date('Y');
        do {
            $random = strtoupper(bin2hex(random_bytes(3)));
            $number = "CERT-{$year}-{$random}";
        } while ($this->numberExists($number));
        return $number;
    }
}
