<?php
// app/Controllers/VerificationController.php

namespace App\Controllers;

use App\Models\Certificate;

class VerificationController
{
    private Certificate $model;

    public function __construct()
    {
        $this->model = new Certificate();
    }

    public function index(): void
    {
        $query   = sanitize_string($_GET['q'] ?? '');
        $results = [];
        $searched = false;

        if ($query !== '') {
            $searched = true;
            $results  = $this->model->search($query);
        }

        view('verification.index', compact('query', 'results', 'searched'));
    }

    public function show(string $certNumber): void
    {
        $certificate = $this->model->findByNumber($certNumber);
        if (! $certificate) {
            view('verification.not_found', ['certNumber' => e($certNumber)]);
            return;
        }
        view('verification.show', compact('certificate'));
    }

    public function download(string $certNumber): void
    {
        $certificate = $this->model->findByNumber($certNumber);
        if (! $certificate) {
            http_response_code(404);
            echo 'Certificate not found.';
            exit;
        }

        // Public download only for valid, non-revoked certificates
        if ($certificate['status'] === 'revoked') {
            http_response_code(403);
            view('errors.403', ['message' => 'This certificate has been revoked and cannot be downloaded.']);
            exit;
        }

        $pdfService = new \App\Services\PDFService();
        $certModel  = $this->model;

        if (empty($certificate['pdf_path'])) {
            $pdfPath = $pdfService->generateCertificate($certificate);
            $certModel->updatePdfPath($certificate['id'], $pdfPath);
            $certificate['pdf_path'] = $pdfPath;
        }

        $filePath = $pdfService->getFilePath($certificate['pdf_path']);

        if (! file_exists($filePath)) {
            $pdfPath  = $pdfService->generateCertificate($certificate);
            $certModel->updatePdfPath($certificate['id'], $pdfPath);
            $filePath = $pdfService->getFilePath($pdfPath);
        }

        $filename = $certificate['certificate_number'] . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
