<?php
// scripts/seed_demo.php
// Safe CLI script to populate/reset demo data and generate real PDF certificates

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

if (file_exists(dirname(__DIR__) . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

require_once dirname(__DIR__) . '/app/Helpers/functions.php';
require_once dirname(__DIR__) . '/app/Helpers/security.php';

use App\Models\Database;
use App\Models\Certificate;
use App\Services\PDFService;

echo "====================================================\n";
echo " CertiArchive - Database Migration & Demo Seeder\n";
echo "====================================================\n\n";

$db = Database::getInstance();

$schemaFile = dirname(__DIR__) . '/database/schema.sql';
$seedFile   = dirname(__DIR__) . '/database/seed.sql';

if (! file_exists($schemaFile) || ! file_exists($seedFile)) {
    die("Error: schema.sql or seed.sql not found.\n");
}

echo "1. Resetting database and applying schema...\n";
$db->exec("SET FOREIGN_KEY_CHECKS = 0;");
$tables = ['activity_logs', 'certificates', 'enrollments', 'courses', 'participants', 'users'];
foreach ($tables as $t) {
    $db->exec("DROP TABLE IF EXISTS `$t`;");
}
$db->exec("SET FOREIGN_KEY_CHECKS = 1;");

$schemaSql = file_get_contents($schemaFile);
$db->exec($schemaSql);
echo "   Schema applied successfully.\n\n";

echo "2. Applying seed data...\n";
$seedSql = file_get_contents($seedFile);
$db->exec($seedSql);
echo "   Demo seed applied successfully.\n\n";

echo "3. Generating actual PDF files for seeded certificates...\n";
$certModel = new Certificate();
$pdfService = new PDFService();

$certs = $certModel->getAll([], 100, 0);
$generated = 0;

foreach ($certs as $c) {
    try {
        $certData = $certModel->findById((int)$c['id']);
        if ($certData) {
            $path = $pdfService->generateCertificate($certData);
            $certModel->updatePdfPath((int)$c['id'], $path);
            echo "   [OK] Generated PDF for {$c['certificate_number']} -> $path\n";
            $generated++;
        }
    } catch (\Throwable $e) {
        echo "   [ERR] Failed for {$c['certificate_number']}: " . $e->getMessage() . "\n";
    }
}

echo "\n====================================================\n";
echo " Database initialization complete!\n";
echo " Total certificates generated as PDF: $generated\n";
echo " Demo Admin Login: admin@certiarchive.test / Admin@2026\n";
echo " Demo Participant: ahmed.rashidi@example.com / Pass@2026\n";
echo "====================================================\n";
