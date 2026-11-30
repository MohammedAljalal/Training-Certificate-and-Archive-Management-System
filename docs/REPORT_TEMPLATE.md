# University Final Project Report Template

---

## A. Cover Page

- **Institution:** University of Tabuk
- **Faculty:** College of Computers & Information Technology
- **Department:** Department of Computer Science
- **Course Title:** Advanced Web Technology
- **Course ID:** CIT1303
- **Semester:** First Semester 2026/2027
- **Project Title:** CertiArchive — Training Certificate Management and Archive System
- **Section Number:** `[Insert Section Number, e.g., Section 101]`
- **Submission Date:** Tuesday 01 December 2026

### Student Group Members (4-5 Students):

| # | Student Full Name | Student ID | Academic Email |
| :--- | :--- | :--- | :--- |
| **1** | `[Student 1 Name]` | `[Student 1 ID]` | `[Student 1 Email]` |
| **2** | `[Student 2 Name]` | `[Student 2 ID]` | `[Student 2 Email]` |
| **3** | `[Student 3 Name]` | `[Student 3 ID]` | `[Student 3 Email]` |
| **4** | `[Student 4 Name]` | `[Student 4 ID]` | `[Student 4 Email]` |
| **5** | `[Student 5 Name]` | `[Student 5 ID]` | `[Student 5 Email]` |

---

## B. Group Contributions

A clear explanation of what each member contributed, implemented, and will present during discussion:

| Member Name | Assigned Tasks & Modules | Implemented Functionalities | Discussion Responsibility |
| :--- | :--- | :--- | :--- |
| `[Student 1 Name]` | System Architecture & Database Design | Created database schema (`schema.sql`), configured PDO connection, designed ERD, implemented database models (`Database.php`, `User.php`). | Explaining MySQL schema, normalization, foreign keys, and PDO prepared statements. |
| `[Student 2 Name]` | Authentication & Participant Module | Developed `AuthController`, `ParticipantController`, password hashing, role permissions, and user session management. | Demonstrating user authentication, access control (RBAC), and participant CRUD. |
| `[Student 3 Name]` | Training Course Management & Enrollments | Implemented `CourseController`, `EnrollmentController`, validation rules, duplicate enrollment prevention, and status workflows. | Explaining course lifecycle, relational integrity, and enrollment state transitions. |
| `[Student 4 Name]` | Certificate Generation & Dompdf Engine | Built `CertificateController`, `PDFService`, dynamic A4 landscape PDF layout, unique certificate number generation, and secure file streaming. | Demonstrating PDF certificate generation, cryptographic numbering, and print styling. |
| `[Student 5 Name]` | Verification Module & Responsive UI/UX | Created public certificate search/verification, archive restoration, CSS design system, responsive layouts, and activity logs. | Explaining public credential lookup, privacy protection, and responsive mobile adaptation. |

---

## C. Project Overview

### 1. Project Introduction
In modern academic and vocational institutions, managing training programs, tracking participant progress, generating credible completion certificates, and verifying credential validity are critical operational tasks. Traditional manual processes or paper-based archives are vulnerable to record loss, counterfeiting, and inefficient administrative overhead.

### 2. Objectives
- Develop an institutional web application utilizing PHP, MySQL, HTML, CSS, and vanilla JavaScript.
- Deliver automated, tamper-resistant PDF certificate generation upon confirmed course completion.
- Provide a public verification engine that allows employers, academic institutions, and participants to authenticate certificates instantly without login barriers.
- Maintain an immutable archival record protecting historical data integrity.

### 3. Main Purpose
CertiArchive bridges training administration and public credential verification through a secure, user-friendly, and mobile-responsive web platform developed specifically for the University of Tabuk's Advanced Web Technology curriculum.

---

## D. System Requirements

### 1. Functional Requirements
1. **Training Course Management:** Administrators can create, read, update, delete (soft delete), search, and filter training courses with codes, dates, titles, descriptions, and statuses.
2. **Participant Management:** Administrators can register participants, assign unique participant codes, edit details, archive profiles, and link participant accounts with secure authentication logins.
3. **Enrollment Management:** Prevent duplicate registrations via composite constraints (`participant_id + course_id`), update enrollment statuses, and register completion timestamps.
4. **Certificate Generation:** Server-side generation of downloadable A4 landscape PDF certificates with Dompdf containing participant name, course title, course code, completion date, unique serial number, issue date, and institutional signatures.
5. **Certificate Search & Verification:** Public lookup supporting certificate number or exact/partial participant name search with visual distinction between valid and revoked credentials.
6. **Certificate Archive & Revocation:** Dedicated administration section allowing certificates to be archived, unarchived, or revoked while maintaining complete historical integrity.
7. **Participant Portal:** Secure authenticated dashboard where participants can view personal profile details, enrolled courses, and download their earned certificates.

### 2. General Requirements
- Developed natively with PHP 8.2+, MySQL 10.4+, HTML5, CSS3, and JavaScript.
- User authentication with at least two distinct user roles (Administrator and Participant) with strict route permissions.
- Complete CRUD operations demonstrated across courses, participants, enrollments, and certificates.
- Relational database containing six normalized tables (`users`, `participants`, `courses`, `enrollments`, `certificates`, `activity_logs`).
- Comprehensive input validation on all forms with client and server-side checks.
- Mobile-first, fully responsive user interface compatible with smartphones, tablets, and desktops.

---

## E. Database Design

### 1. Database Overview
The relational database `certiarchive_db` uses the MySQL InnoDB storage engine with strict foreign key constraints (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`), foreign keys on relationships, and unique constraints enforcing business rules.

### 2. Entity Relationship Diagram (ERD)
`[Insert Mermaid Diagram or ERD Export Screenshot from docs/ERD.md]`

### 3. Database Table Structure & Screenshots

#### Table 1: `users`
- **Description:** Central authentication and account table for all system users (admins and participants).
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin / MySQL CLI showing users table structure]`

#### Table 2: `participants`
- **Description:** Stores participant profiles, institutional affiliations, contact info, and unique participant code.
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin showing participants table structure]`

#### Table 3: `courses`
- **Description:** Catalog of training courses with scheduling, codes, descriptions, and statuses.
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin showing courses table structure]`

#### Table 4: `enrollments`
- **Description:** Relational link between participants and courses with unique composite constraint.
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin showing enrollments table structure]`

#### Table 5: `certificates`
- **Description:** Official credentials issued for completed enrollments with unique certificate serial number.
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin showing certificates table structure]`

#### Table 6: `activity_logs`
- **Description:** Comprehensive administrative and security audit trail.
- **Screenshot Placeholder:** `[Screenshot of phpMyAdmin showing activity_logs table structure]`

---

## F. System Implementation

### 1. Main Interface Screenshots & Descriptions

#### Dashboard
- **Description:** The administrator dashboard displays real-time database-driven metrics (total courses, participants, enrollments, certificates, and archives) alongside recent activity and course progress.
- **Screenshot:** ![Admin Dashboard](screenshots/03_admin_dashboard.png)

#### Training Course Management
- **Description:** Interface showing course listing with search, filtering by status, creation form, and individual course details.
- **Screenshots:**
  - ![Courses Directory](screenshots/04_courses_list.png)
  - ![Create Course Form](screenshots/05_course_create.png)
  - ![Course Details](screenshots/06_course_details.png)

#### Participant Management
- **Description:** Participant directory showing registration form, participant code display, and detailed participant profile with course history.
- **Screenshots:**
  - ![Participants Directory](screenshots/07_participants_list.png)
  - ![Create Participant Form](screenshots/08_participant_create.png)
  - ![Participant Profile](screenshots/09_participant_details.png)

#### Enrollment Management
- **Description:** Enrollment workflow interface showing registration of participants into courses, status transitions, and completion confirmation.
- **Screenshots:**
  - ![Enrollment Management](screenshots/10_enrollments_list.png)
  - ![Enrollment Registration Form](screenshots/11_enrollment_create.png)

#### Certificate Generation & Management
- **Description:** One-click certificate generation for completed enrollments, unique serial assignment, archive management, and printable PDF document preview.
- **Screenshots:**
  - ![Certificates Management](screenshots/12_certificates_management.png)

#### Certificate Search & Public Verification
- **Description:** Public verification page allowing credential lookup by number or participant name with valid/revoked badges and PDF download.
- **Screenshots:**
  - ![Public Verification Search](screenshots/20_public_verification_search.png)
  - ![Valid Certificate Verification Result](screenshots/21_certificate_verification_valid.png)

#### Participant Portal (Full Student CRUD)
- **Description:** Participant self-service view showing enrolled courses, self-enrollment into training catalog, profile update with password change, and personal certificate downloads.
- **Screenshots:**
  - ![Student Dashboard](screenshots/14_student_dashboard.png)
  - ![Available Courses Catalog](screenshots/15_student_catalog.png)
  - ![Student Enrolled Courses](screenshots/16_student_courses.png)
  - ![Student Profile Edit](screenshots/18_student_profile_edit.png)
  - ![Student Earned Certificates](screenshots/19_student_certificates.png)

#### Responsive Mobile Adaptation
- **Description:** Full responsive adaptation tested across smartphones and tablets with collapsible off-canvas navigation and stacked responsive tables.
- **Screenshots:**
  - ![Mobile Navigation Menu](screenshots/42_mobile_admin_menu.png)
  - ![Mobile Student Dashboard](screenshots/43_mobile_student_dashboard.png)
  - ![Mobile Public Verification](screenshots/44_mobile_verification.png)

---

## G. Testing

### Test Case 1: Administrator Authentication and Role Access
- **Test ID:** TC-01
- **Expected Result:** Admin logs in successfully, redirected to `/admin/dashboard`, statistics populate from MySQL.
- **Actual Result:** Successful login and dashboard render.
- **Status:** **PASS**
- **Screenshot:** ![Admin Login & Dashboard](screenshots/03_admin_dashboard.png)

### Test Case 2: Course Enrollment and Duplicate Prevention
- **Test ID:** TC-06
- **Expected Result:** Attempting to enroll a participant in the same course twice is blocked with clear feedback.
- **Actual Result:** System caught duplicate submission, preserved input, and returned error message.
- **Status:** **PASS**
- **Screenshot:** ![Enrollments Management](screenshots/10_enrollments_list.png)

### Test Case 3: Public Certificate Verification & PDF Download
- **Test ID:** TC-10
- **Expected Result:** Public visitor searches certificate number and views verification details with download option.
- **Actual Result:** Verification page loaded certificate details, verified validity status, and served PDF download.
- **Status:** **PASS**
- **Screenshot:** ![Certificate Verification Result](screenshots/21_certificate_verification_valid.png)

---

## H. Hosting & Video Demonstration Details

- **Web Host Deployment Link:** `[Insert Live Web Host Link, e.g., https://certiarchive.example.com]`
- **Video Demonstration Link:** `[Insert Google Drive / YouTube Demonstration Video Link]`
  - *Video Part A:* Walkthrough of user and administrator perspectives.
  - *Video Part B:* Demonstration of CRUD operations and MySQL database integration.
