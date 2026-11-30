<?php
// app/Models/Database.php — PDO singleton with Auto-Migration for Cloud Deployments

namespace App\Models;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $cfg = require dirname(__DIR__, 2) . '/config/database.php';
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $cfg['charset']
            );
            try {
                self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);
                self::autoInitialize(self::$instance);
            } catch (PDOException $e) {
                log_error('Database connection failed', ['message' => $e->getMessage()]);
                http_response_code(503);
                $details = sprintf('Host: %s | Port: %s | Database: %s | User: %s', $cfg['host'], $cfg['port'], $cfg['database'], $cfg['username']);
                echo '<h1>Service Unavailable</h1>';
                echo '<p>Unable to connect to the database. Please check your configuration.</p>';
                echo '<p><small style="color:#888">' . htmlspecialchars($details) . '<br>Error: ' . htmlspecialchars($e->getMessage()) . '</small></p>';
                exit;
            }
        }
        return self::$instance;
    }

    /**
     * Automatically initializes database schema and seed data if the tables don't exist.
     * Ensures smooth zero-config deployment on Railway, Docker, or fresh MySQL instances.
     */
    private static function autoInitialize(PDO $db): void
    {
        try {
            $tableExists = $db->query("SHOW TABLES LIKE 'users'")->fetch();
            if (! $tableExists) {
                $schemaFile = dirname(__DIR__, 2) . '/database/schema.sql';
                $seedFile   = dirname(__DIR__, 2) . '/database/seed.sql';

                if (file_exists($schemaFile)) {
                    $sql = file_get_contents($schemaFile);
                    // Strip CREATE DATABASE / USE to adapt to the cloud-assigned database name
                    $sql = preg_replace('/CREATE DATABASE[^;]+;/i', '', $sql);
                    $sql = preg_replace('/USE `?[a-zA-Z0-9_]+`?;/i', '', $sql);
                    $db->exec($sql);
                }

                if (file_exists($seedFile)) {
                    $seedSql = file_get_contents($seedFile);
                    $seedSql = preg_replace('/USE `?[a-zA-Z0-9_]+`?;/i', '', $seedSql);
                    $db->exec($seedSql);
                }
            }
        } catch (\Throwable $e) {
            log_error('Auto-initialization notice', ['message' => $e->getMessage()]);
        }
    }
}
