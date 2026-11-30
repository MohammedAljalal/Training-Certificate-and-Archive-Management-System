# CertiArchive — Test Plan & Quality Assurance Report

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Training Certificate Management and Archive System  
**Institution:** University of Tabuk  

---

## 1. Testing Summary & Test Execution Matrix

| Test ID | Test Scenario | Verified Status |
| :--- | :--- | :--- |
| **TC-01** | Administrator Login & Logout | **PASS** |
| **TC-02** | Participant Login & Restricted Portal View | **PASS** |
| **TC-03** | Role-Based Access Control & Route Guarding | **PASS** |
| **TC-04** | Training Course CRUD Lifecycle | **PASS** |
| **TC-05** | Participant Registration & Soft Archiving | **PASS** |
| **TC-06** | Duplicate Course Enrollment Prevention | **PASS** |
| **TC-07** | Course Completion State Progression | **PASS** |
| **TC-08** | PDF Certificate Generation with Dompdf | **PASS** |
| **TC-09** | Certificate Number Uniqueness & Database Constraint | **PASS** |
| **TC-10** | Public Certificate Verification by Serial Number | **PASS** |
| **TC-11** | Public Certificate Verification by Participant Name (Exact & Partial) | **PASS** |
| **TC-12** | Certificate Archiving & Historical Record Preservation | **PASS** |
| **TC-13** | Revocation Workflow & Revoked Verification State | **PASS** |
| **TC-14** | Server-Side Input Validation & CSRF Protection | **PASS** |
| **TC-15** | Responsive Viewport Adaptation (Mobile, Tablet, Desktop) | **PASS** |

---

## 2. Detailed Test Cases

### TC-01: Administrator Login and Logout
- **Preconditions:** Seed administrator exists (`admin@certiarchive.test` / `Admin@2026`).
- **Steps:**
  1. Navigate to `http://localhost/certiarchive/public/login`.
  2. Input valid admin credentials and submit form.
  3. Verify redirection to `/admin/dashboard`.
  4. Click Logout link in navigation sidebar.
- **Expected Result:** Login succeeds, session initializes with `role: admin`, dashboard statistics render, logout terminates session and redirects to login with flash notice.
- **Actual Result:** Successful login, session created with role `admin`, dashboard statistics rendered accurately from MySQL, and session destroyed upon logout.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-01: Admin Login and Dashboard View]`

---

### TC-02: Participant Login & Portal
- **Preconditions:** Participant account exists (`ahmed.rashidi@example.com` / `Pass@2026`).
- **Steps:**
  1. Navigate to `/login`.
  2. Enter participant credentials and submit.
  3. Verify redirection to `/participant/dashboard`.
  4. Verify that participant sees only their personal courses and certificates.
- **Expected Result:** User is directed to participant portal, only their own records are visible.
- **Actual Result:** Ahmed Al-Rashidi logged in, redirected to `/participant/dashboard`, personal certificates and courses displayed.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-02: Participant Dashboard and Enrolled Courses]`

---

### TC-03: Role-Based Access Restrictions
- **Preconditions:** Participant is logged in.
- **Steps:**
  1. Attempt to directly access `http://localhost/certiarchive/public/admin/dashboard`.
  2. Attempt to directly access `http://localhost/certiarchive/public/admin/courses`.
- **Expected Result:** Application blocks request with HTTP 403 Forbidden and displays custom error view.
- **Actual Result:** HTTP 403 Forbidden page rendered with access denial message. Unauthorized access prevented.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-03: 403 Forbidden on Unauthorized Route Attempt]`

---

### TC-04: Course CRUD Operations
- **Preconditions:** Admin is logged in.
- **Steps:**
  1. Navigate to `/admin/courses/create`.
  2. Fill form with Course Code: `CRS-2026-TEST`, Title: `Cloud Architecture`, Start: `2026-10-01`, End: `2026-12-01`.
  3. Submit and verify insertion.
  4. Edit the course title to `Cloud Architecture & DevOps`.
  5. Verify updated details in course view.
  6. Delete the newly created course (which has 0 enrollments).
- **Expected Result:** Course creates, displays in table, updates successfully, and safely deletes.
- **Actual Result:** Record inserted, updated, and soft-deleted without error.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-04: Course Creation and Listing Table]`

---

### TC-05: Participant Registration and Archiving
- **Preconditions:** Admin is logged in.
- **Steps:**
  1. Open `/admin/participants/create`.
  2. Register "Mona Al-Shehri" (`mona.shehri@example.com`).
  3. Verify automatic participant code generation (`PART-2026-0006`).
  4. Perform archiving action on participant.
- **Expected Result:** Participant user and profile created with automatic code. Archiving deactivates account without destroying database records.
- **Actual Result:** Created with code `PART-2026-0006`, linked 1:1 with user, and archived cleanly with `deleted_at` timestamp.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-05: Participant Profile and Action Controls]`

---

### TC-06: Duplicate Course Enrollment Prevention
- **Preconditions:** Participant #1 is already enrolled in Course #1.
- **Steps:**
  1. Navigate to `/admin/enrollments/create`.
  2. Select Participant #1 and Course #1.
  3. Submit the enrollment form.
- **Expected Result:** The system rejects the submission with validation error "This participant is already enrolled in that course." Database rejects duplicates via unique key `uq_enrollments_participant_course`.
- **Actual Result:** Duplicate prevented both at controller validation level and database constraint level.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-06: Duplicate Enrollment Error Notice]`

---

### TC-07: Course Completion Workflow
- **Preconditions:** An enrollment exists with status `registered`.
- **Steps:**
  1. Open enrollment details page.
  2. Change status to `in_progress` and save.
  3. Change status to `completed` with completion date.
- **Expected Result:** Status transitions appropriately, setting completion timestamp and unlocking certificate generation.
- **Actual Result:** Status updated to `completed`, completion timestamp recorded, "Generate Certificate" button activated.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-07: Completed Enrollment and Generate Certificate Action]`

---

### TC-08: Certificate PDF Generation
- **Preconditions:** Completed enrollment exists without an issued certificate.
- **Steps:**
  1. Click "Generate Certificate" on the completed enrollment.
  2. Inspect generated certificate record.
  3. Verify physical PDF creation in `storage/certificates/`.
- **Expected Result:** Real PDF created in A4 landscape format with institution header, student name, course details, unique certificate code, and signature lines.
- **Actual Result:** PDF generated and stored with size ~23KB, verified readable and properly formatted.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-08: Generated PDF Certificate Document]`

---

### TC-09: Certificate Number Uniqueness
- **Preconditions:** Seed certificates generated.
- **Steps:**
  1. Query database for certificate number format and uniqueness.
  2. Verify database constraint `uq_certificates_certificate_number`.
- **Expected Result:** All certificates have unique identifiers matching `CERT-YYYY-XXXXXX`.
- **Actual Result:** All 5 seeded certificates have distinct random hashes and unique keys enforced.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-09: Database Unique Constraint Verification]`

---

### TC-10: Public Certificate Lookup by Number
- **Preconditions:** Certificate `CERT-2026-A1B2C3` exists and is valid.
- **Steps:**
  1. Open public verification page `/verify` (logged out).
  2. Enter `CERT-2026-A1B2C3` in the search box.
  3. Submit search.
- **Expected Result:** Certificate details page displayed with green "Official Valid Certificate" badge and PDF download link. No sensitive contact info exposed.
- **Actual Result:** Certificate matched, displayed valid status, institution name, completion date, and download button.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-10: Public Verification Match by Number]`

---

### TC-11: Public Certificate Lookup by Participant Name
- **Preconditions:** Participant "Ahmed Al-Rashidi" holds certificates.
- **Steps:**
  1. Open `/verify`.
  2. Search for "Ahmed" (partial search).
  3. Submit search.
- **Expected Result:** Results table lists all certificates issued to participants matching "Ahmed".
- **Actual Result:** Successfully matched and listed Ahmed Al-Rashidi's valid certificates with view/download actions.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-11: Public Name Search Results Table]`

---

### TC-12: Certificate Archiving
- **Preconditions:** An active certificate exists in the system.
- **Steps:**
  1. Admin opens certificate details view.
  2. Click "Move to Archive".
  3. Verify certificate is listed under `/admin/certificates/archive`.
  4. Verify certificate still verifies publicly.
- **Expected Result:** Certificate is tagged with `archived_at` timestamp without destroying historical issuance data.
- **Actual Result:** Certificate moved to archive list, validity retained, historical data fully intact.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-12: Certificate Archive Listing]`

---

### TC-13: Revocation Workflow
- **Preconditions:** Valid certificate exists.
- **Steps:**
  1. Admin navigates to certificate view and clicks "Revoke Certificate".
  2. Navigate to public verification page `/verify/{number}`.
  3. Attempt to download revoked certificate.
- **Expected Result:** Certificate status changes to `revoked`. Public verification displays prominent red warning. Public download is disabled with HTTP 403.
- **Actual Result:** Status updated to `revoked`. Public verification shows red "Revoked" alert banner and blocks download.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-13: Revoked Certificate Alert on Public Page]`

---

### TC-14: Form Validation & Security Protection
- **Preconditions:** Any authenticated or unauthenticated form.
- **Steps:**
  1. Submit course creation form with blank title and invalid dates (`end_date < start_date`).
  2. Submit form with invalid/missing CSRF token.
- **Expected Result:** Validation errors highlighted adjacent to fields; invalid CSRF token returns 403 Forbidden.
- **Actual Result:** Server-side validation catches invalid dates and required fields; CSRF validator rejects tampered submissions.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-14: Server-Side Form Validation Feedback]`

---

### TC-15: Responsive Layout Adaptation
- **Preconditions:** Application pages loaded in modern browser.
- **Steps:**
  1. Test dashboard and tables at 1440px (Desktop).
  2. Test at 1024px and 768px (Tablet view).
  3. Test at 375px (Mobile smartphone view).
- **Expected Result:** Sidebar collapses into toggleable mobile drawer, data tables provide smooth horizontal scroll, stat cards re-arrange from 6-column to 2-column and 1-column layouts with no page-wide overflow.
- **Actual Result:** Fully fluid responsive layout with mobile drawer navigation and touch-friendly controls.
- **Status:** **PASS**
- **Screenshot Placeholder:** `[Screenshot TC-15: Mobile and Tablet Responsive Views]`
