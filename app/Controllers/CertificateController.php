<?php
// app/Controllers/CertificateController.php

namespace App\Controllers;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\ActivityLog;
use App\Services\CertificateService;
use App\Services\PDFService;

class CertificateController
{
    private Certificate        $model;
    private ActivityLog        $log;
    private CertificateService $certService;

    public function __construct()
    {
        require_admin();
        $this->model       = new Certificate();
        $this->log         = new ActivityLog();
        $this->certService = new CertificateService();
    }

    public function index(): void
    {
        $perPage = 15;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search'   => sanitize_string($_GET['search'] ?? ''),
            'status'   => sanitize_string($_GET['status'] ?? ''),
            'archived' => false,
        ];

        $total        = $this->model->count($filters);
        $paging       = paginate($total, $perPage, $page);
        $certificates = $this->model->getAll($filters, $perPage, $paging['offset']);

        view('certificates.index', compact('certificates', 'filters', 'paging'));
    }

    public function archive(): void
    {
        $perPage = 15;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search'   => sanitize_string($_GET['search'] ?? ''),
            'status'   => sanitize_string($_GET['status'] ?? ''),
            'archived' => true,
        ];

        $total        = $this->model->count($filters);
        $paging       = paginate($total, $perPage, $page);
        $certificates = $this->model->getAll($filters, $perPage, $paging['offset']);

        view('certificates.archive', compact('certificates', 'filters', 'paging'));
    }

    public function generate(int $enrollmentId): void
    {
        require_csrf();
        $result = $this->certService->generate($enrollmentId, auth_id());

        if ($result['success']) {
            flash_set('success', 'Certificate ' . $result['cert_number'] . ' generated successfully.');
            redirect('admin/certificates/' . $result['cert_id']);
        } else {
            flash_set('error', $result['error']);
            redirect('admin/enrollments/' . $enrollmentId);
        }
    }

    public function show(int $id): void
    {
        $certificate = $this->model->findById($id);
        if (! $certificate) { $this->notFound(); return; }
        view('certificates.show', compact('certificate'));
    }

    public function download(int $id): void
    {
        $certificate = $this->model->findById($id);
        if (! $certificate) { $this->notFound(); return; }

        $this->servePdf($certificate);
    }

    public function doArchive(int $id): void
    {
        require_csrf();
        $certificate = $this->model->findById($id);
        if (! $certificate) { $this->notFound(); return; }

        $this->model->archive($id);
        $this->log->log(auth_id(), 'archive', 'certificate', $id, 'Archived certificate: ' . $certificate['certificate_number']);
        flash_set('success', 'Certificate archived.');
        redirect('admin/certificates/' . $id);
    }

    public function doUnarchive(int $id): void
    {
        require_csrf();
        $this->model->unarchive($id);
        $this->log->log(auth_id(), 'unarchive', 'certificate', $id, 'Restored certificate #' . $id);
        flash_set('success', 'Certificate restored from archive.');
        redirect('admin/certificates/' . $id);
    }

    public function revoke(int $id): void
    {
        require_csrf();
        $certificate = $this->model->findById($id);
        if (! $certificate) { $this->notFound(); return; }

        $this->model->revoke($id);
        $this->log->log(auth_id(), 'revoke', 'certificate', $id, 'Revoked certificate: ' . $certificate['certificate_number']);
        flash_set('success', 'Certificate revoked.');
        redirect('admin/certificates/' . $id);
    }

    public function reinstate(int $id): void
    {
        require_csrf();
        $this->model->reinstate($id);
        $this->log->log(auth_id(), 'reinstate', 'certificate', $id, 'Reinstated certificate #' . $id);
        flash_set('success', 'Certificate reinstated as valid.');
        redirect('admin/certificates/' . $id);
    }

    private function servePdf(array $certificate): void
    {
        $pdfService = new PDFService();

        // If PDF doesn't exist, regenerate it
        if (empty($certificate['pdf_path'])) {
            $pdfPath = $pdfService->generateCertificate($certificate);
            $this->model->updatePdfPath($certificate['id'], $pdfPath);
            $certificate['pdf_path'] = $pdfPath;
        }

        $filePath = $pdfService->getFilePath($certificate['pdf_path']);

        if (! file_exists($filePath)) {
            // Regenerate
            $pdfPath = $pdfService->generateCertificate($certificate);
            $this->model->updatePdfPath($certificate['id'], $pdfPath);
            $filePath = $pdfService->getFilePath($pdfPath);
        }

        $filename = $certificate['certificate_number'] . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: private');
        readfile($filePath);
        exit;
    }

    private function notFound(): void
    {
        http_response_code(404);
        view('errors.404', ['message' => 'Certificate not found.']);
    }
}
