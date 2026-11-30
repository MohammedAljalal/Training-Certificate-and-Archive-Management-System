# CertiArchive — System Documentation & Architecture Guide

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Training Certificate Management and Archive System  
**Institution:** University of Tabuk  

---

## 1. System Architecture

CertiArchive is built following a clean, decoupled **Model-View-Controller (MVC)** architectural pattern using PHP 8.2+ and MySQL. The architecture is engineered without monolithic framework overhead to ensure transparency, security, and high performance suitable for academic review and production deployment.

```
                          ┌───────────────────────┐
                          │   HTTP Request        │
                          └──────────┬────────────┘
                                     │
                                     ▼
                          ┌───────────────────────┐
                          │   public/index.php    │
                          │   (Front Controller)  │
                          └──────────┬────────────┘
                                     │
           ┌─────────────────────────┼─────────────────────────┐
           │                         │                         │
           ▼                         ▼                         ▼
   ┌───────────────┐         ┌───────────────┐         ┌───────────────┐
   │ Security      │         │ Routing &     │         │ Session /     │
   │ Headers       │         │ URI Dispatch  │         │ Environment   │
   └───────────────┘         └───────┬───────┘         └───────────────┘
                                     │
                                     ▼
                          ┌───────────────────────┐
                          │     Controllers       │
                          │  (Auth, Course, etc.) │
                          └──────┬─────────┬──────┘
                                 │         │
                 ┌───────────────┘         └───────────────┐
                 ▼                                         ▼
      ┌─────────────────────┐                   ┌─────────────────────┐
      │   Services & Logic  │                   │     Views / UI      │
      │  - Validation       │                   │  - Admin Layout     │
      │  - PDF Engine       │                   │  - Participant      │
      │  - Auth Service     │                   │  - Public Verify    │
      └──────────┬──────────┘                   └─────────────────────┘
                 │
                 ▼
      ┌─────────────────────┐
      │   Database Models   │
      │  (PDO Prepared SQL) │
      └──────────┬──────────┘
                 │
                 ▼
      ┌─────────────────────┐
      │   MySQL (InnoDB)    │
      └─────────────────────┘
```

---

## 2. Main System Modules

### 2.1 Course Management Module (`CourseController.php`, `Course.php`)
- **Creation & Validation:** Enforces non-empty title, unique course code format, valid dates, and chronological consistency (`end_date > start_date`).
- **Listing & Filtering:** Supports text searching across course title and code, combined with status filters (`upcoming`, `active`, `completed`, `cancelled`).
- **Referential Integrity:** Prevents accidental deletion of courses that contain active participant enrollments.

### 2.2 Participant Management Module (`ParticipantController.php`, `Participant.php`)
- **Automated Identifier Generation:** System automatically issues unique participant codes (`PART-YYYY-0001`).
- **Account Linking:** Every participant is linked 1:1 with a record in the `users` table for authentication.
- **Soft Archiving:** When a participant is archived, their user account is deactivated, while their enrollment history and certificates remain safely preserved in the database.

### 2.3 Enrollment Management Module (`EnrollmentController.php`, `Enrollment.php`)
- **Registration Safeguard:** Enforces a database-level composite unique constraint on `(participant_id, course_id)` to mathematically eliminate duplicate course registrations.
- **Lifecycle Tracking:** Allows updating enrollment state from `registered` to `in_progress`, `completed`, or `cancelled`.
- **Precondition for Certification:** Certificates can strictly only be issued for enrollments in the `completed` state with a valid completion date.

### 2.4 Certificate Generation & PDF Engine (`CertificateService.php`, `PDFService.php`)
- **Cryptographic Uniqueness:** Generates unique certificates formatted as `CERT-YYYY-XXXXXX` using secure random byte generation and database uniqueness verification.
- **PDF Compilation:** Utilizes Dompdf to build A4 landscape vector documents featuring institutional borders, formal typography, verification URLs, and authorized signature lines.
- **Protected Storage:** PDF assets are stored in `storage/certificates/` outside direct web root access and served via controlled streaming endpoints.

### 2.5 Public Verification Module (`VerificationController.php`)
- **Universal Search:** Public visitors can look up certificates using either exact certificate numbers or partial/exact participant names without logging in.
- **Privacy Enforcement:** Sensitive participant data (passwords, phone numbers, email addresses) is withheld from the public interface.
- **Status Differentiation:** Explicit visual indicators differentiate valid credentials from revoked ones. Direct PDF download is restricted to valid certificates.

### 2.6 Certificate Archive & Revocation Module (`CertificateController.php`)
- **Decoupled Archiving:** Archiving is tracked via `archived_at` independently of validity status (`valid` vs `revoked`).
- **Audit Traceability:** Archiving and revoking actions are logged in `activity_logs`.

---

## 3. Security Implementation

1. **SQL Injection Defense:** 100% of database queries execute through PDO prepared statements with parameterized inputs.
2. **Password Cryptography:** Secure one-way hashing with PHP `password_hash()` utilizing the Bcrypt algorithm at cost 12.
3. **Cross-Site Request Forgery (CSRF):** Cryptographic random tokens (`csrf_token()`) validated via `require_csrf()` on all state-changing POST and DELETE requests.
4. **Cross-Site Scripting (XSS) Prevention:** Output escaping helper `e()` invokes `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` across all views.
5. **Session Hardening:** Session ID regeneration upon login via `session_regenerate_id(true)`, `HttpOnly`, `SameSite=Lax`, and inactivity expiration.
6. **HTTP Security Headers:** Integrated headers: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`.
