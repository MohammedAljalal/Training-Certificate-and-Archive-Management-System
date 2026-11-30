<?php
// app/Services/CertificateService.php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\ActivityLog;

class CertificateService
{
    private Certificate  $certModel;
    private Enrollment   $enrollModel;
    private PDFService   $pdfService;
    private ActivityLog  $activityLog;

    public function __construct()
    {
        $this->certModel   = new Certificate();
        $this->enrollModel = new Enrollment();
        $this->pdfService  = new PDFService();
        $this->activityLog = new ActivityLog();
    }

    public function generate(int $enrollmentId, int $adminId): array
    {
        $enrollment = $this->enrollModel->findById($enrollmentId);

        if (! $enrollment) {
            return ['success' => false, 'error' => 'Enrollment not found.'];
        }

        if ($enrollment['status'] !== 'completed') {
            return ['success' => false, 'error' => 'Certificate can only be generated for completed enrollments.'];
        }

        if ($this->certModel->existsForEnrollment($enrollmentId)) {
            return ['success' => false, 'error' => 'A certificate has already been issued for this enrollment.'];
        }

        $certNumber = $this->certModel->generateUniqueNumber();

        // Insert cert record first (to get the ID)
        $certId = $this->certModel->create([
            'enrollment_id'     => $enrollmentId,
            'certificate_number'=> $certNumber,
            'completion_date'   => $enrollment['completed_at']
                ? date('Y-m-d', strtotime($enrollment['completed_at']))
                : date('Y-m-d'),
            'status'            => 'valid',
            'pdf_path'          => null,
            'created_by'        => $adminId,
        ]);

        // Build data for PDF
        $certData = $this->certModel->findById($certId);

        try {
            $pdfRelPath = $this->pdfService->generateCertificate($certData);
            $this->certModel->updatePdfPath($certId, $pdfRelPath);
        } catch (\Throwable $e) {
            log_error('PDF generation failed', ['certId' => $certId, 'error' => $e->getMessage()]);
            // Certificate DB record exists; PDF will be regenerated on-demand
        }

        $this->activityLog->log(
            $adminId, 'generate_certificate', 'certificate', $certId,
            "Generated certificate $certNumber for enrollment #$enrollmentId"
        );

        return ['success' => true, 'cert_id' => $certId, 'cert_number' => $certNumber];
    }
}
