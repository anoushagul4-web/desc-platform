<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

try {
    $pdo = get_db_connection();
    $pdo->query('SELECT 1');
    http_response_code(200);
    echo json_encode([
        'status'  => 'ok',
        'service' => 'desc-sis-app',
        'env'     => getenv('APP_ENV') ?: 'development',
        'host'    => gethostname() ?: 'unknown',
    ]);
} catch (Throwable $e) {
    error_log('[desc-sis] Health check failed: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['status' => 'degraded', 'service' => 'desc-sis-app']);
}
