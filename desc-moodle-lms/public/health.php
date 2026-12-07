<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

try {
    $pdo = lms_db();
    $pdo->query('SELECT 1');
    http_response_code(200);
    echo json_encode(['status' => 'ok', 'service' => 'desc-moodle-lms', 'host' => gethostname() ?: 'unknown']);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode(['status' => 'degraded', 'service' => 'desc-moodle-lms']);
}
