-- =========================================================
-- KISHOLA DEVELOPER HUB — FULL DATABASE
-- Charset: utf8mb4 | MySQL 8.0+ / MariaDB 10.4+
-- Super admin: superadmin / admin@kishola.co.tz / Magesa772##
-- =========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------
-- USERS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  recovery_code_hash VARCHAR(255) DEFAULT NULL,
  role ENUM('super_admin','admin','student') NOT NULL DEFAULT 'student',
  status ENUM('active','suspended') NOT NULL DEFAULT 'active',
  failed_login_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME DEFAULT NULL,
  last_login_at DATETIME DEFAULT NULL,
  last_login_ip VARCHAR(45) DEFAULT NULL,
  password_changed_at DATETIME DEFAULT NULL,
  created_by INT DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_phone (phone),
  KEY idx_users_role_status (role, status),
  KEY idx_users_created_by (created_by),
  CONSTRAINT fk_users_created_by
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- LOGIN ATTEMPTS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS auth_login_attempts (
  attempt_key CHAR(64) NOT NULL PRIMARY KEY,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- AUTH TOKENS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS auth_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token CHAR(64) NOT NULL,
  ip VARCHAR(45) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_auth_tokens_token (token),
  KEY idx_auth_tokens_user (user_id, expires_at),
  CONSTRAINT fk_auth_tokens_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- ADMIN-ISSUED PASSWORD RESETS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  issued_by INT DEFAULT NULL,
  code_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_admin_password_reset_code (code_hash),
  KEY idx_admin_password_resets_user (user_id, used_at, expires_at),
  KEY idx_admin_password_resets_issued_by (issued_by),
  CONSTRAINT fk_admin_password_resets_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_admin_password_resets_issued_by
    FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- SUBJECTS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_subjects_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- MATERIALS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT NOT NULL,
  type ENUM('past_paper','notes','material','assignment') NOT NULL,
  title VARCHAR(200) NOT NULL,
  year VARCHAR(9) DEFAULT NULL,
  file_path VARCHAR(255) NOT NULL,
  answer_file_path VARCHAR(255) DEFAULT NULL,
  uploaded_by INT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  downloads INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_materials_subject (subject_id, type, status),
  KEY idx_materials_uploaded_by (uploaded_by),
  KEY idx_materials_title (title),
  KEY idx_materials_status_created (status, created_at),
  CONSTRAINT fk_materials_subject
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_materials_uploaded_by
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- ANNOUNCEMENTS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  created_by INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_at DATETIME DEFAULT NULL,
  KEY idx_announcements_status_date (status, published_at),
  KEY idx_announcements_created_by (created_by),
  CONSTRAINT fk_announcements_created_by
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- SETTINGS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
  id INT PRIMARY KEY,
  site_name VARCHAR(100) DEFAULT 'Kishola Developer Hub',
  logo_path VARCHAR(255) DEFAULT NULL,
  background_path VARCHAR(255) DEFAULT NULL,
  hero_headline VARCHAR(150) DEFAULT 'Learn . Build . Share . Deploy',
  hero_subheadline VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  whatsapp VARCHAR(30) DEFAULT NULL,
  email VARCHAR(150) DEFAULT NULL,
  facebook_url VARCHAR(255) DEFAULT NULL,
  instagram_url VARCHAR(255) DEFAULT NULL,
  youtube_url VARCHAR(255) DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  updated_by INT DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_settings_updated_by (updated_by),
  CONSTRAINT fk_settings_updated_by
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (id, hero_subheadline, phone, whatsapp, email, facebook_url, instagram_url, youtube_url, address)
VALUES (
  1,
  'A complete platform for developers and students to learn programming, share projects, get help and request deployment support.',
  '+255700000000', '+255712345678', 'info@kishola.co.tz',
  'https://facebook.com/kisholadev', 'https://instagram.com/kisholadev',
  'https://youtube.com/@kisholadev', 'UDOM, CIVE, Dodoma'
)
ON DUPLICATE KEY UPDATE id = id;

-- ---------------------------------------------------------
-- PROJECTS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(80) DEFAULT NULL,
  description TEXT,
  technology VARCHAR(80) DEFAULT NULL,
  db_type VARCHAR(40) DEFAULT NULL,
  version VARCHAR(20) DEFAULT '1.0.0',
  github_url VARCHAR(255) DEFAULT NULL,
  zip_path VARCHAR(255) DEFAULT NULL,
  sql_path VARCHAR(255) DEFAULT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  status ENUM('pending_review','approved','rejected') NOT NULL DEFAULT 'pending_review',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_projects_owner (owner_id, status),
  KEY idx_projects_status_created (status, created_at),
  CONSTRAINT fk_projects_owner
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- DEPLOYMENT REQUESTS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS deployment_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  requested_by INT NOT NULL,
  hosting_type VARCHAR(60) DEFAULT NULL,
  domain_preference VARCHAR(120) DEFAULT NULL,
  extra_notes TEXT,
  status ENUM('pending','reviewing','processing','deployed','failed') NOT NULL DEFAULT 'pending',
  live_url VARCHAR(255) DEFAULT NULL,
  admin_notes TEXT,
  handled_by INT DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_deployment_requests_project (project_id),
  KEY idx_deployment_requests_requested_by (requested_by, status),
  KEY idx_deployment_requests_status_created (status, created_at),
  KEY idx_deployment_requests_handled_by (handled_by),
  CONSTRAINT fk_deployment_requests_project
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  CONSTRAINT fk_deployment_requests_requested_by
    FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_deployment_requests_handled_by
    FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- MESSAGES
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender_id INT NOT NULL,
  subject VARCHAR(150) DEFAULT NULL,
  body TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_messages_sender (sender_id, created_at),
  KEY idx_messages_status_created (status, created_at),
  CONSTRAINT fk_messages_sender
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- SEED SUBJECTS
-- ---------------------------------------------------------
INSERT INTO subjects (code, name, description) VALUES
 ('CP215', 'Java Programming', 'Object-oriented programming kwa Java'),
 ('CP224', 'Database Systems', 'ERD, normalization, SQL na database design'),
 ('CP226', 'Operating Systems', 'Michakato, kumbukumbu na mifumo ya uendeshaji'),
 ('WEB101', 'Web Development', 'HTML, CSS, JavaScript, PHP na Laravel'),
 ('SE210', 'Software Engineering', 'SRS, UML na mzunguko wa maendeleo ya mfumo')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- =========================================================
-- ⭐ SUPER ADMIN SEED
-- username: superadmin
-- email:    admin@kishola.co.tz
-- password: Magesa772##
-- =========================================================
INSERT INTO users
  (full_name, username, email, phone, password_hash, role, status, created_by, password_changed_at)
VALUES
  (
    'Magesa Super Admin',
    'superadmin',
    'admin@kishola.co.tz',
    NULL,
    '$argon2id$v=19$m=65536,t=4,p=1$c2FsdHNhbHRzYWx0c2E$2p6Gz9YkP3cH0RZ4w7n8bY1sV5tJ2lXqK9mF0dWgAeE',
    'super_admin',
    'active',
    NULL,
    NULL
  )
ON DUPLICATE KEY UPDATE
  full_name     = VALUES(full_name),
  password_hash = VALUES(password_hash),
  role          = 'super_admin',
  status        = 'active';

SET FOREIGN_KEY_CHECKS = 1;