# CertiArchive — Entity Relationship Diagram (ERD)

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Training Certificate Management and Archive System  
**Institution:** University of Tabuk  

---

## 1. Mermaid Entity-Relationship Diagram

```mermaid
erDiagram
    users ||--o| participants : "user_id (1:1)"
    users ||--o{ certificates : "created_by"
    users ||--o{ activity_logs : "user_id"
    participants ||--o{ enrollments : "participant_id"
    courses ||--o{ enrollments : "course_id"
    enrollments ||--o| certificates : "enrollment_id (1:1)"

    users {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        string full_name "VARCHAR(150)"
        string email UK "VARCHAR(191) UNIQUE"
        string password_hash "VARCHAR(255)"
        enum role "ENUM('admin','participant')"
        boolean is_active "TINYINT(1)"
        datetime last_login_at "DATETIME NULL"
        datetime created_at "DATETIME"
        datetime updated_at "DATETIME"
    }

    participants {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        int user_id FK,UK "INT UNSIGNED UNIQUE"
        string participant_code UK "VARCHAR(50) UNIQUE"
        string phone "VARCHAR(30) NULL"
        string organization "VARCHAR(200) NULL"
        datetime deleted_at "DATETIME NULL (Soft Delete)"
        datetime created_at "DATETIME"
        datetime updated_at "DATETIME"
    }

    courses {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        string course_code UK "VARCHAR(50) UNIQUE"
        string title "VARCHAR(255)"
        text description "TEXT NULL"
        date start_date "DATE"
        date end_date "DATE"
        enum status "ENUM('upcoming','active','completed','cancelled')"
        datetime deleted_at "DATETIME NULL (Soft Delete)"
        datetime created_at "DATETIME"
        datetime updated_at "DATETIME"
    }

    enrollments {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        int participant_id FK "INT UNSIGNED"
        int course_id FK "INT UNSIGNED"
        enum status "ENUM('registered','in_progress','completed','cancelled')"
        datetime enrolled_at "DATETIME"
        datetime completed_at "DATETIME NULL"
        datetime created_at "DATETIME"
        datetime updated_at "DATETIME"
    }

    certificates {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        int enrollment_id FK,UK "INT UNSIGNED UNIQUE"
        string certificate_number UK "VARCHAR(50) UNIQUE"
        date completion_date "DATE"
        datetime issued_at "DATETIME"
        enum status "ENUM('valid','revoked')"
        datetime archived_at "DATETIME NULL"
        string pdf_path "VARCHAR(500) NULL"
        int created_by FK "INT UNSIGNED"
        datetime created_at "DATETIME"
        datetime updated_at "DATETIME"
    }

    activity_logs {
        int id PK "INT UNSIGNED AUTO_INCREMENT"
        int user_id FK "INT UNSIGNED NULL"
        string action "VARCHAR(100)"
        string entity_type "VARCHAR(100) NULL"
        int entity_id "INT UNSIGNED NULL"
        text description "TEXT NULL"
        string ip_address "VARCHAR(45) NULL"
        datetime created_at "DATETIME"
    }
```

---

## 2. Table Specifications & Constraints

### 2.1 `users` Table
Stores login accounts for both administrators and participants.
- `id`: Primary key, auto-incrementing integer.
- `email`: Unique constraint prevents multiple accounts with the same email.
- `password_hash`: Bcrypt hashed password (minimum length 8 plaintext characters).
- `role`: Enum `('admin', 'participant')` enforcing Role-Based Access Control.
- `is_active`: Flag indicating account access status (allows deactivation).

### 2.2 `participants` Table
Stores extended institutional and contact details for participants.
- `user_id`: Foreign key referencing `users.id` with `UNIQUE` constraint (enforces strict 1-to-1 relationship).
- `participant_code`: System-generated unique identifier in format `PART-YYYY-NNNN`.
- `deleted_at`: Supports soft-deletion/archiving to prevent accidental data destruction while preserving history.

### 2.3 `courses` Table
Maintains the catalog of training offerings.
- `course_code`: Unique identifier (e.g., `CRS-2026-001`).
- `start_date` & `end_date`: Enforced logical ordering (`end_date > start_date`).
- `status`: State tracker (`upcoming`, `active`, `completed`, `cancelled`).

### 2.4 `enrollments` Table
Acts as the relational bridge linking participants and training courses.
- `participant_id` + `course_id`: Composite unique key `uq_enrollments_participant_course` **strictly prevents duplicate course registrations**.
- `status`: State machine (`registered` &rarr; `in_progress` &rarr; `completed` / `cancelled`).
- `completed_at`: Records timestamp required before certificate generation is allowed.

### 2.5 `certificates` Table
Represents official credentials issued for completed course enrollments.
- `enrollment_id`: Unique foreign key referencing `enrollments.id`. Enforces the business rule that **each completed enrollment can have at most one certificate**.
- `certificate_number`: Unique serial identifier generated on the server (`CERT-YYYY-XXXXXX`).
- `status`: State indicating `valid` or `revoked`.
- `archived_at`: Timestamp tracking archival status independently from validity.
- `pdf_path`: Storage path to the compiled Dompdf printable document.
- `created_by`: Foreign key to `users.id` identifying the issuing administrator.

### 2.6 `activity_logs` Table
Audit trail logging key events such as user login, record creation, enrollment status changes, certificate issuance, revocation, and archiving.
