<?php
// app/Services/PDFService.php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

class PDFService
{
    private string $storageDir;

    public function __construct()
    {
        $this->storageDir = dirname(__DIR__, 2) . '/storage/certificates';
        if (! is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0755, true);
        }
    }

    public function generateCertificate(array $certData): string
    {
        $html = $this->buildCertificateHtml($certData);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('defaultPaperSize', 'A4');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename  = $certData['certificate_number'] . '.pdf';
        $filepath  = $this->storageDir . DIRECTORY_SEPARATOR . $filename;
        $pdfOutput = $dompdf->output();

        file_put_contents($filepath, $pdfOutput);

        return 'storage/certificates/' . $filename;
    }

    public function getFilePath(string $relativePath): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    }

    private function buildCertificateHtml(array $d): string
    {
        $institution  = e(app_config('institution', 'University of Tabuk'));
        $systemName   = e(app_config('system_name', 'CertiArchive'));
        $certNumber   = e($d['certificate_number']);
        $participantName = e($d['full_name']);
        $courseTitle  = e($d['course_title']);
        $courseCode   = e($d['course_code']);
        $completionDate = e(format_date($d['completion_date'], 'F j, Y'));
        $issueDate    = e(format_date($d['issued_at'], 'F j, Y'));
        $verifyUrl    = e(rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/') . '/verify?q=' . $certNumber);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  @page { margin: 0; }
  body {
    font-family: "DejaVu Sans", Arial, sans-serif;
    background: #fff;
    width: 297mm;
    height: 210mm;
    overflow: hidden;
  }
  .cert-wrap {
    width: 297mm;
    height: 210mm;
    position: relative;
    background: #FDFCF9;
    display: table;
  }
  .outer-border {
    position: absolute;
    top: 10mm;
    left: 10mm;
    right: 10mm;
    bottom: 10mm;
    border: 2.5pt solid #193448;
  }
  .inner-border {
    position: absolute;
    top: 13mm;
    left: 13mm;
    right: 13mm;
    bottom: 13mm;
    border: 0.75pt solid #2F716C;
  }
  .content {
    position: absolute;
    top: 16mm;
    left: 16mm;
    right: 16mm;
    bottom: 16mm;
    display: table-cell;
    text-align: center;
    vertical-align: middle;
    padding: 8mm 20mm;
  }
  .header-line {
    font-size: 10pt;
    color: #71808A;
    letter-spacing: 2.5pt;
    text-transform: uppercase;
    margin-bottom: 3mm;
  }
  .institution {
    font-size: 13pt;
    color: #193448;
    font-weight: bold;
    letter-spacing: 1pt;
    margin-bottom: 5mm;
  }
  .divider {
    width: 60mm;
    height: 1pt;
    background: #2F716C;
    margin: 0 auto 6mm;
  }
  .cert-title {
    font-size: 26pt;
    color: #193448;
    font-weight: bold;
    letter-spacing: 1pt;
    margin-bottom: 4mm;
  }
  .cert-subtitle {
    font-size: 10pt;
    color: #71808A;
    margin-bottom: 7mm;
  }
  .participant-label {
    font-size: 10pt;
    color: #71808A;
    margin-bottom: 2mm;
  }
  .participant-name {
    font-size: 22pt;
    color: #2F716C;
    font-weight: bold;
    margin-bottom: 5mm;
    border-bottom: 1pt solid #E1E8E6;
    padding-bottom: 3mm;
    display: inline-block;
    min-width: 120mm;
  }
  .completion-text {
    font-size: 10pt;
    color: #263640;
    margin-bottom: 2mm;
  }
  .course-title {
    font-size: 14pt;
    color: #193448;
    font-weight: bold;
    margin-bottom: 2mm;
  }
  .course-code {
    font-size: 9pt;
    color: #71808A;
    margin-bottom: 7mm;
  }
  .footer-row {
    margin-top: 6mm;
    display: block;
  }
  .footer-col {
    display: inline-block;
    width: 48%;
    text-align: center;
    vertical-align: top;
  }
  .signature-line {
    width: 50mm;
    height: 0.5pt;
    background: #263640;
    margin: 0 auto 2mm;
  }
  .signature-label {
    font-size: 8pt;
    color: #71808A;
    text-transform: uppercase;
    letter-spacing: 1pt;
  }
  .cert-info {
    margin-top: 5mm;
    font-size: 7pt;
    color: #71808A;
    text-align: center;
  }
  .corner-ornament {
    position: absolute;
    width: 10mm;
    height: 10mm;
    border-color: #2F716C;
    border-style: solid;
    border-width: 0;
  }
  .corner-tl { top: 14mm; left: 14mm; border-top-width: 1.5pt; border-left-width: 1.5pt; }
  .corner-tr { top: 14mm; right: 14mm; border-top-width: 1.5pt; border-right-width: 1.5pt; }
  .corner-bl { bottom: 14mm; left: 14mm; border-bottom-width: 1.5pt; border-left-width: 1.5pt; }
  .corner-br { bottom: 14mm; right: 14mm; border-bottom-width: 1.5pt; border-right-width: 1.5pt; }
</style>
</head>
<body>
<div class="cert-wrap">
  <div class="outer-border"></div>
  <div class="inner-border"></div>
  <div class="corner-ornament corner-tl"></div>
  <div class="corner-ornament corner-tr"></div>
  <div class="corner-ornament corner-bl"></div>
  <div class="corner-ornament corner-br"></div>

  <div class="content">
    <div class="header-line">Certificate of Completion</div>
    <div class="institution">{$institution}</div>
    <div class="divider"></div>

    <div class="cert-title">Certificate of Achievement</div>
    <div class="cert-subtitle">This is to certify that</div>

    <div class="participant-label">the following participant has successfully completed</div>
    <div class="participant-name">{$participantName}</div>

    <div class="completion-text">has successfully completed the training course</div>
    <div class="course-title">{$courseTitle}</div>
    <div class="course-code">Course Code: {$courseCode} &nbsp;|&nbsp; Completion Date: {$completionDate}</div>

    <div class="footer-row">
      <div class="footer-col">
        <div class="signature-line"></div>
        <div class="signature-label">Authorized Signature</div>
      </div>
      <div class="footer-col">
        <div class="signature-line"></div>
        <div class="signature-label">Training Director</div>
      </div>
    </div>

    <div class="cert-info">
      Certificate No: <strong>{$certNumber}</strong> &nbsp;|&nbsp;
      Issue Date: {$issueDate} &nbsp;|&nbsp;
      Verify at: {$verifyUrl}
    </div>
  </div>
</div>
</body>
</html>
HTML;
    }
}
