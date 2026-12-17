-- In Hostinger phpMyAdmin, select your new database, open the SQL tab,
-- paste this file's contents and click Go.
CREATE TABLE IF NOT EXISTS registrations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(254) NULL,
    community VARCHAR(100) NULL,
    hub VARCHAR(80) NOT NULL,
    involvement VARCHAR(80) NOT NULL,
    province VARCHAR(40) NULL,
    parish VARCHAR(120) NULL,
    other_details VARCHAR(100) NULL,
    recommended_by VARCHAR(100) NULL,
    age_bracket VARCHAR(10) NULL,
    gender VARCHAR(30) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY registrations_email_unique (email),
    KEY registrations_created_at (created_at),
    KEY registrations_hub (hub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS updates (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(140) NOT NULL,
    body MEDIUMTEXT NOT NULL,
    image_path VARCHAR(255) NULL,
    published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY updates_published_created (published, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
