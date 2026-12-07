CREATE DATABASE IF NOT EXISTS desc_sis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS moodle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS wordpress CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE desc_sis;

CREATE TABLE IF NOT EXISTS trainees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(24) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    track VARCHAR(100) NOT NULL,
    batch VARCHAR(24) NOT NULL DEFAULT 'Fall-2026',
    status ENUM('Active', 'Completed', 'Withdrawn') NOT NULL DEFAULT 'Active',
    enrolled_on DATE NOT NULL DEFAULT CURRENT_DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO trainees (roll_no, full_name, track, batch, status) VALUES
('DESC-26-001', 'Sample Trainee 01', 'Cloud Native & DevOps', 'Fall-2026', 'Active'),
('DESC-26-002', 'Sample Trainee 02', 'Cloud Native & DevOps', 'Fall-2026', 'Active'),
('DESC-26-003', 'Sample Trainee 03', 'Network Administration', 'Fall-2026', 'Active'),
('DESC-26-004', 'Sample Trainee 04', 'Web Engineering', 'Fall-2026', 'Completed');
