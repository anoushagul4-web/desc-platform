<?php
declare(strict_types=1);

function lms_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $host = getenv('MOODLE_DB_HOST') ?: 'desc-db';
    $name = getenv('MOODLE_DB_NAME') ?: 'moodle';
    $user = getenv('MOODLE_DB_USER') ?: 'moodle_user';
    $pass = getenv('MOODLE_DB_PASS') ?: '';

    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name),
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 3,
        ] + (getenv('DB_SSL') === 'true' ? [
            PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt',
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        ] : [])
    );
    return $pdo;
}

function ensure_lms_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mdl_courses (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(24) NOT NULL UNIQUE,
            title VARCHAR(150) NOT NULL,
            instructor VARCHAR(100) NOT NULL,
            enrolled_count INT UNSIGNED NOT NULL DEFAULT 0,
            status ENUM('Open','In Progress','Archived') NOT NULL DEFAULT 'Open'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $count = (int)$pdo->query('SELECT COUNT(*) FROM mdl_courses')->fetchColumn();
    if ($count === 0) {
        $pdo->exec("
            INSERT INTO mdl_courses (code, title, instructor, enrolled_count, status) VALUES
            ('CND-101', 'Linux Administration & Shell Scripting', 'Lab Instructor A', 40, 'In Progress'),
            ('CND-201', 'Docker & Containerization Fundamentals', 'Lab Instructor B', 40, 'In Progress'),
            ('CND-301', 'Kubernetes (K3s) Cluster Operations', 'Lab Instructor A', 40, 'Open'),
            ('CND-401', 'AWS Cloud Foundations & Governance', 'Lab Instructor C', 40, 'Open');
        ");
    }
}
