CREATE DATABASE IF NOT EXISTS fleetfix_pro
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE fleetfix_pro;

CREATE TABLE IF NOT EXISTS app_users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(32) NOT NULL,
    display_name VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    user_role ENUM('Admin', 'Staff', 'Owner') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_app_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS app_state (
    id TINYINT UNSIGNED NOT NULL,
    state_json LONGTEXT NOT NULL,
    revision INT UNSIGNED NOT NULL DEFAULT 0,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT chk_app_state_singleton CHECK (id = 1)
) ENGINE=InnoDB;

INSERT IGNORE INTO app_state (id, state_json, revision) VALUES (1, '{}', 0);
