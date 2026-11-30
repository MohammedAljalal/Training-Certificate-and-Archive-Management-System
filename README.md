# CertiArchive — Training Certificate Management and Archive System

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Final Project (Project 1: Training Certificate Management and Archive System)  
**Institution:** University of Tabuk — College of Computers & Information Technology  
**Academic Term:** 2026/2027  

---

## 1. Project Overview

**CertiArchive** is a comprehensive, production-grade web application engineered to manage the complete lifecycle of institutional training programs and credential issuance. The system provides course curriculum management, participant directory administration, course enrollment workflows, automated PDF certificate generation with Dompdf, an immutable certificate archive, and an instant public verification engine.

---

## 2. Objectives

- **Training Program Delivery:** Facilitate streamlined course creation, scheduling, and participant registration.
- **Accreditation & Certification:** Deliver tamper-resistant digital certificates upon verified course completion.
- **Credential Verification:** Provide instant public lookup supporting exact certificate numbers and participant names.
- **Historical Integrity:** Maintain an immutable archive ensuring certificates remain verifiable throughout their institutional lifecycle.
- **Academic Rigor:** Strictly fulfill all mandatory and general requirements established by the University of Tabuk for CIT1303.

---

## 3. Technology Stack

- **Backend Language:** PHP 8.1+ / 8.2+ (OOP, Strict Types, PDO Driver)
- **Database:** MySQL 5.7+ / 8.0+ or MariaDB 10.4+ (InnoDB Engine)
- **Architecture:** Clean Custom MVC (Model-View-Controller) with Front Controller
- **PDF Generation Engine:** Dompdf 2.0 (Vector printable output, A4 Landscape)
- **Frontend Layer:** HTML5, CSS3 Custom Properties (Design System), Vanilla JavaScript (ES6+)
- **Security Protocols:** Bcrypt Password Hashing, CSRF Tokens, Prepared Statements, Output Escaping, Strict RBAC

---

## 4. Key System Features

### A. Training Course Management (Requirement 1)
- Add new training courses with course code, title, description, start date, end date, and status.
- View course catalog with real-time text search and status filters (`upcoming`, `active`, `completed`, `cancelled`).
- Course details view showing duration, active enrollments, and enrolled participants.
- Edit existing courses with validation preventing invalid chronological dates.
- Soft-deletion safeguarding historical enrollments against orphaned foreign keys.

### B. Participant Management (Requirement 2)
- Participant registration with automated unique participant codes (`PART-YYYY-NNNN`).
- 1:1 linked authentication accounts for participant portal access.
- Participant profile view detailing enrolled courses, completion statuses, and issued certificates.
- Edit participant details and account status (active/inactive).
- Safe archiving preserving enrollment records and credential history.

### C. Course Enrollment Workflow
- Register participants in available training courses.
- **Duplicate Prevention:** Database composite unique constraint `(participant_id, course_id)` prevents accidental or duplicate registrations.
- Status state machine: `registered` &rarr; `in_progress` &rarr; `completed` / `cancelled`.
- Enforces completion date recording prior to certificate generation.

### D. Automated PDF Certificate Generation (Requirement 3)
- Real, downloadable vector PDF certificates compiled via Dompdf in **A4 Landscape** format.
- Professional institutional styling with elegant borders, official typography, verification URLs, and authorized signature lines.
- Cryptographically unique certificate numbers generated server-side (`CERT-YYYY-XXXXXX`).
- Enforced uniqueness constraint preventing duplicate certificate issuance for the same enrollment.
- Secure storage in protected directory with authorized download streaming.

### E. Public Certificate Search & Verification (Requirement 4)
- Dedicated public verification portal accessible without login.
- Search by **Unique Certificate Number** or **Participant Name** (supports both exact and partial name matching).
- Clear visual indicators distinguishing **Valid** credentials from **Revoked** certificates.
- Direct PDF download enabled for valid certificates.
- Strict data privacy: participant phone numbers, passwords, and private account data are never exposed publicly.

### F. Certificate Archive & Revocation
- Dedicated administrator archive section.
- Independent archive status (`archived_at`) maintaining full historical traceability.
- Revocation toggle updating public verification status with prominent warning badges.
- Ability to restore archived certificates.

---

## 5. User Roles and Access Matrix

| Feature / Capability | Public Visitor | Participant | Administrator |
| :--- | :---: | :---: | :---: |
| Homepage & System Information | Yes | Yes | Yes |
| Public Certificate Verification | Yes | Yes | Yes |
| Public Certificate PDF Download | Yes (Valid only) | Yes | Yes |
| Personal Account Login | No | Yes | Yes |
| View Personal Dashboard | No | Yes | No |
| View Enrolled Courses & Progress | No | Yes | No |
| Download Personal Certificates | No | Yes | Yes |
| Access Administrator Dashboard | No | No | Yes |
| Full Course CRUD Management | No | No | Yes |
| Full Participant Management | No | No | Yes |
| Manage Enrollments & Statuses | No | No | Yes |
| Generate Official Certificates | No | No | Yes |
| Archive & Revoke Certificates | No | No | Yes |
| View System Activity Audit Logs | No | No | Yes |

---

## 6. Directory Structure

```text
CertiArchive/
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php              # Login, logout, session management
│   │   ├── DashboardController.php         # Admin & Participant dashboard metrics
│   │   ├── CourseController.php            # Training course CRUD operations
│   │   ├── ParticipantController.php       # Participant registration & management
│   │   ├── EnrollmentController.php        # Enrollment workflow & status machine
│   │   ├── CertificateController.php       # Generation, archive & revocation
│   │   ├── VerificationController.php      # Public search & verification engine
│   │   └── ParticipantPortalController.php # Participant self-service portal
│   │
│   ├── Models/
│   │   ├── Database.php                    # PDO Singleton database connection
│   │   ├── User.php                        # User authentication accounts model
│   │   ├── Course.php                      # Training course data model
│   │   ├── Participant.php                 # Participant profile data model
│   │   ├── Enrollment.php                  # Relational enrollment data model
│   │   ├── Certificate.php                 # Issued credentials data model
│   │   └── ActivityLog.php                 # Audit trail logging model
│   │
│   ├── Services/
│   │   ├── AuthService.php                 # Authentication logic & session hardening
│   │   ├── CertificateService.php          # Certificate generation coordinator
│   │   ├── PDFService.php                  # Dompdf compilation & A4 layout engine
│   │   └── ValidationService.php           # Form validation & error handling
│   │
│   ├── Views/
│   │   ├── layouts/                        # Base layouts (admin, participant, public)
│   │   ├── auth/                           # Login view
│   │   ├── dashboard/                      # Admin dashboard & activity logs views
│   │   ├── courses/                        # Course index, create, edit, show views
│   │   ├── participants/                   # Participant index, create, edit, show views
│   │   ├── enrollments/                    # Enrollment index, create, show views
│   │   ├── certificates/                   # Certificate index, archive, show views
│   │   ├── verification/                   # Public search, verification details, 404
│   │   ├── participant/                    # Portal dashboard, courses, certificates
│   │   ├── public/                         # Public landing page
│   │   └── errors/                         # Custom 403, 404, 500 error pages
│   │
│   └── Helpers/
│       ├── functions.php                   # Global utility, routing, formatting helpers
│       └── security.php                    # CSRF, XSS escaping, auth guard helpers
│
├── config/
│   ├── app.php                             # Application metadata & storage config
│   └── database.php                        # PDO connection parameters
│
├── database/
│   ├── schema.sql                          # MySQL InnoDB table schema
│   └── seed.sql                            # Realistic demonstration seed data
│
├── public/
│   ├── index.php                           # Application Front Controller
│   ├── .htaccess                           # URL rewriting & access controls
│   └── assets/
│       ├── css/ (app.css, responsive.css)  # Institutional design system
│       └── js/ (app.js)                    # Vanilla JavaScript UI interactions
│
├── storage/
│   ├── certificates/                       # Generated downloadable PDF files
│   ├── logs/                               # System error and runtime logs
│   └── cache/                              # Temporary rendering cache
│
├── scripts/
│   ├── create_admin.php                    # Interactive CLI admin account generator
│   └── seed_demo.php                       # Database reset & PDF generation script
│
├── docs/
│   ├── IMPLEMENTATION_PLAN.md              # Technical implementation milestones
│   ├── ERD.md                              # Entity Relationship Diagram & specs
│   ├── SYSTEM_DOCUMENTATION.md             # In-depth architectural documentation
│   ├── TEST_PLAN.md                        # Comprehensive 15-case test suite
│   ├── REPORT_TEMPLATE.md                  # University project submission template
│   └── DEPLOYMENT.md                       # Production & shared hosting guide
│
├── .env.example                            # Template environment configuration
├── .gitignore                              # Git exclusion rules
├── composer.json                           # Composer dependencies definition
└── README.md                               # Project documentation
```

---

## 7. Installation & Local Development Setup

### Prerequisites
- PHP 8.1 or higher (with `pdo_mysql`, `mbstring`, `gd` extensions enabled).
- MySQL / MariaDB (via XAMPP, WAMP, or standalone).
- Composer installed.

### Step 1: Clone or Copy Repository
Ensure the project is placed in your local web directory (e.g., `C:\xampp\htdocs\certiarchive` or your custom workspace).

### Step 2: Install Composer Dependencies
Open PowerShell or Terminal in the project root:
```bash
composer install --no-security-blocking
```

### Step 3: Environment Configuration
Copy `.env.example` to `.env`:
```bash
copy .env.example .env
```
Ensure your database parameters in `.env` match your local MySQL configuration:
```ini
APP_NAME="CertiArchive"
APP_ENV=local
APP_URL=http://localhost/certiarchive/public
APP_DEBUG=true

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=certiarchive_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Initialize Database & Generate Demo Certificates
Run the automated initialization script:
```bash
php scripts/seed_demo.php
```
This script will:
1. Create all 6 relational tables with InnoDB constraints.
2. Insert demonstration courses, participants, enrollments, and activity logs.
3. Automatically compile and save official PDF certificates for all completed demo enrollments in `storage/certificates/`.

### Step 5: Start Local Web Server
You can run the built-in PHP development server pointing directly to the `public/` directory:
```bash
php -S localhost:8000 -t public
```
Or serve via XAMPP Apache by placing the project in `htdocs` and accessing `http://localhost/certiarchive/public/`.

---

## 8. Demonstration Credentials

The application is pre-seeded with ready-to-test accounts:

### Administrator Account
- **URL:** `http://localhost:8000/login`
- **Email:** `admin@certiarchive.test`
- **Password:** `Admin@2026`
- **Role:** Administrator (Full administrative privileges)

### Participant Account
- **URL:** `http://localhost:8000/login`
- **Email:** `ahmed.rashidi@example.com`
- **Password:** `Pass@2026`
- **Role:** Participant (Portal access, personal courses, certificates)

### Pre-Seeded Certificates for Public Verification
Navigate to `http://localhost:8000/verify` (no login required):
- `CERT-2026-A1B2C3` (Valid — Ahmed Al-Rashidi)
- `CERT-2026-D4E5F6` (Valid — Sara Al-Zahrani)
- `CERT-2026-G7H8I9` (Valid — Mohammed Al-Otaibi)
- `CERT-2026-M3N4O5` (Revoked & Archived — Fatima Al-Ghamdi)

---

## 9. Creating Additional Administrator Accounts

Use the included safe CLI utility:
```bash
php scripts/create_admin.php "Admin Name" "newadmin@example.com" "SecurePassword123"
```

---

## 10. Verification of End-to-End Business Workflow

To verify the complete required institutional workflow:
1. **Admin Login:** Log in as `admin@certiarchive.test`.
2. **Create Course:** Go to **Training Courses** &rarr; **Add Course** &rarr; create a new course.
3. **Register Participant:** Go to **Participants** &rarr; **Register Participant** &rarr; fill details.
4. **Create Enrollment:** Go to **Enrollments** &rarr; **New Enrollment** &rarr; link participant to the course.
5. **Update Status:** Open the enrollment and update status to **In Progress**, then **Completed**.
6. **Generate Certificate:** Click **Generate Certificate**. The system generates a unique number, compiles the Dompdf document, and stores the PDF.
7. **Participant Login:** Log in with the participant's credentials. Open **My Certificates** and download the PDF.
8. **Public Verification:** Open `/verify` in a private window. Search the certificate number to confirm the validity badge and download link.
9. **Revocation & Archiving:** Return to admin, open the certificate, and test **Revoke** or **Move to Archive**. Verify the public verification page updates instantly.

---

## 11. University Submission Guidelines Compliance

- **Course Code:** CIT1303 (Advanced Web Technology)
- **Institution:** University of Tabuk
- **Deliverables Included:**
  - Full PHP, MySQL, HTML5, CSS3, JavaScript codebase.
  - Exported MySQL schema and seed data in `database/`.
  - Comprehensive report template in `docs/REPORT_TEMPLATE.md`.
  - Entity-Relationship Diagram in `docs/ERD.md`.
  - 15-case testing documentation in `docs/TEST_PLAN.md`.
  - Production deployment guidelines in `docs/DEPLOYMENT.md`.
  - Pre-configured ZIP-ready project layout.
