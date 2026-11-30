# CertiArchive — Implementation Plan & Technical Architecture

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Training Certificate Management and Archive System  
**Institution:** University of Tabuk  
**Academic Year:** 2026/2027  

---

## 1. Project Overview

CertiArchive is an enterprise-grade web application built to fulfill all requirements of the University of Tabuk's CIT1303 final project. The application manages the entire training lifecycle: from training course creation, participant registration, and course enrollment, through automated downloadable PDF certificate generation, certificate archiving, revocation, and instant public online verification.

---

## 2. Technology Stack

- **Server-Side Language:** PHP 8.2+ (strict types, PDO MySQL driver, object-oriented design)
- **Database:** MySQL / MariaDB 10.4+ (InnoDB engine, foreign key constraints, indexes)
- **Architecture:** Custom Model-View-Controller (MVC) Pattern with Front Controller
- **PDF Engine:** Dompdf 2.0 (Vector printable rendering in A4 landscape format)
- **Frontend:** Semantic HTML5, CSS3 Custom Properties (Design System), Vanilla JavaScript (ES6+)
- **Security:** CSRF Tokens, Bcrypt (Cost 12), Prepared Statements, Session Hardening, XSS Sanitization

---

## 3. Database Entity Relationship Overview

| Table | Purpose | Relationships |
| :--- | :--- | :--- |
| `users` | Unified authentication & role management | Parent of `participants`, `certificates` (`created_by`), `activity_logs` |
| `participants` | Participant identity & institutional profile | Belongs to `users` (1:1), Parent of `enrollments` |
| `courses` | Training course catalog & scheduling | Parent of `enrollments` |
| `enrollments` | Course enrollment state machine | Belongs to `participants` & `courses`, Parent of `certificates` |
| `certificates` | Issued credentials & archive tracking | Belongs to `enrollments` (1:1 unique), references `users` |
| `activity_logs` | Audit trail for security & administrative accountability | References `users` |

---

## 4. Implementation Phases & Milestones

### Phase 1: Environment & Project Foundation (Completed)
- Directory structure scaffolding and Composer configuration (`vlucas/phpdotenv`, `dompdf/dompdf`).
- Environment configuration (`.env`, `.env.example`, `config/app.php`, `config/database.php`).
- PDO Database Singleton connection handler with error encapsulation.

### Phase 2: Relational Database Schema & Seeding (Completed)
- InnoDB normalized schema design (`database/schema.sql`) with referential integrity.
- Production-grade demo seeds (`database/seed.sql`) containing realistic institutions, courses, participants, and certificates.
- Automated migration and seeding scripts (`scripts/seed_demo.php`, `scripts/create_admin.php`).

### Phase 3: Core MVC Architecture & Security Layer (Completed)
- Front Controller pattern (`public/index.php`) with URL rewriting (`public/.htaccess`).
- Secure Authentication Service (`app/Services/AuthService.php`) featuring Bcrypt hashing and session fixation mitigation.
- Role-based Access Control (RBAC) middleware verifying Admin and Participant roles.
- CSRF protection helper and validation engine (`app/Services/ValidationService.php`).

### Phase 4: Business Workflows (Completed)
1. **Course Management:** Full CRUD with input validation, duplicate code prevention, and foreign-key check protections.
2. **Participant Management:** Registration with automated code assignment (`PART-YYYY-NNNN`), credential management, and soft archiving.
3. **Enrollment Workflow:** Duplicate registration prevention (`participant_id + course_id` unique constraint), progression through Registered &rarr; In Progress &rarr; Completed / Cancelled.
4. **Certificate Generation:** Server-side unique certificate code generator (`CERT-YYYY-XXXXXX`), Dompdf A4 landscape certificate compilation, and protected storage.
5. **Archive & Revocation:** Independent archiving state (`archived_at`) preserving historical integrity, combined with revocation toggles.
6. **Public Verification:** Zero-auth public search supporting exact certificate code or exact/partial participant name search with status badge and PDF download.
7. **Participant Portal:** Dedicated view for enrolled courses, completion statuses, and direct PDF downloads.

### Phase 5: Testing, Quality Assurance & Handover (In Progress)
- Execution of syntax validation and end-to-end user journeys.
- Documentation creation (`README.md`, `ERD.md`, `SYSTEM_DOCUMENTATION.md`, `TEST_PLAN.md`, `REPORT_TEMPLATE.md`, `DEPLOYMENT.md`).
