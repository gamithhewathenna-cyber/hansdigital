-- =========================================================
-- Hans Wickramasinghe website — MySQL / MariaDB database
-- Import this file in cPanel > phpMyAdmin > (your database) > Import
-- Works with MySQL 5.7+ and MariaDB 10.3+
-- =========================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ---------------------------------------------------------
-- Performance audit leads (one row per submitted audit)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_leads` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference`     CHAR(36)     NOT NULL,                 -- public reference ID (UUID)
  `name`          VARCHAR(120) NOT NULL,
  `email`         VARCHAR(254) NOT NULL,
  `phone`         VARCHAR(60)  NOT NULL DEFAULT '',

  -- Audit answers (questions 1–8)
  `business_type` VARCHAR(200) NOT NULL,
  `objective`     VARCHAR(200) NOT NULL,
  `channels`      TEXT         NOT NULL,                 -- JSON array (multi-select)
  `budget`        VARCHAR(200) NOT NULL,
  `challenge`     VARCHAR(200) NOT NULL,
  `tracking`      VARCHAR(200) NOT NULL,
  `website`       VARCHAR(1000) NOT NULL DEFAULT '',
  `goals`         TEXT         NULL,

  -- Campaign attribution
  `landing_page`  VARCHAR(300) NOT NULL DEFAULT '',
  `referrer`      VARCHAR(300) NOT NULL DEFAULT '',
  `utm_source`    VARCHAR(300) NOT NULL DEFAULT '',
  `utm_medium`    VARCHAR(300) NOT NULL DEFAULT '',
  `utm_campaign`  VARCHAR(300) NOT NULL DEFAULT '',
  `utm_content`   VARCHAR(300) NOT NULL DEFAULT '',
  `utm_term`      VARCHAR(300) NOT NULL DEFAULT '',

  -- Admin workflow
  `status`        ENUM('new','contacted','in_progress','won','closed') NOT NULL DEFAULT 'new',
  `notes`         TEXT         NULL,
  `email_sent`    TINYINT(1)   NOT NULL DEFAULT 0,        -- 1 = both emails sent OK

  `ip_hash`       CHAR(64)     NOT NULL DEFAULT '',       -- hashed IP (no raw IP stored)
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reference` (`reference`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Admin users (first account is created at /admin/setup.php)
-- Passwords are stored as bcrypt hashes, never plain text.
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(60)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login`    DATETIME     NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Public site settings (edited in Admin > Settings)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key`   VARCHAR(60)   NOT NULL,
  `setting_value` VARCHAR(1000) NOT NULL DEFAULT '',
  `updated_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`) VALUES
  ('photo',       ''),   -- e.g. assets/hans.jpg
  ('booking_url', ''),   -- e.g. https://calendly.com/your-name/30min
  ('email',       ''),
  ('linkedin',    ''),
  ('instagram',   ''),
  ('gtm_id',      ''),   -- e.g. GTM-XXXXXXX
  ('site_url',    '');   -- e.g. https://hanswickramasinghe.com.au

-- ---------------------------------------------------------
-- Rate limiting (audit form + admin login attempts)
-- Old rows are cleaned up automatically by the PHP code.
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `request_log` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `action`     VARCHAR(20) NOT NULL,          -- 'audit' or 'login'
  `ip_hash`    CHAR(64)    NOT NULL,
  `created_at` DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_action_ip_time` (`action`, `ip_hash`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
