
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  recovery_code_hash VARCHAR(255) DEFAULT NULL,   -- badala ya email-token reset
  role ENUM('super_admin','admin','student') NOT NULL DEFAULT 'student',
  status ENUM('active','suspended') NOT NULL DEFAULT 'active',
  created_by INT DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_users_role_status ON users (role, status);
CREATE INDEX idx_users_status ON users (status);

-- ---------------------------------------------------------
-- LOGIN ATTEMPTS (3 failures per identifier and client IP)
-- ---------------------------------------------------------
CREATE TABLE auth_login_attempts (
  attempt_key CHAR(64) PRIMARY KEY,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- AUTH TOKENS  (bearer-token session store)
-- ---------------------------------------------------------
CREATE TABLE auth_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- ADMIN-ISSUED PASSWORD RESET CODES (one-time, hashed, expiring)
-- ---------------------------------------------------------
CREATE TABLE admin_password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  issued_by INT DEFAULT NULL,
  code_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_admin_password_reset_code (code_hash),
  INDEX idx_admin_password_resets_user (user_id, used_at, expires_at),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- SUBJECTS / COURSE CODES  (mfano: CP224 — Database Systems)
-- ---------------------------------------------------------
CREATE TABLE subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- MATERIALS  (past papers + majibu, notes, materials — PUBLIC)
-- ---------------------------------------------------------
CREATE TABLE materials (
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
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_materials_title ON materials (title);

-- ---------------------------------------------------------
-- ANNOUNCEMENTS (taarifa zinazoonyeshwa kwenye ukurasa wa nyumbani)
-- ---------------------------------------------------------
CREATE TABLE announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  created_by INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_at DATETIME DEFAULT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_announcements_status_date ON announcements (status, published_at);

-- ---------------------------------------------------------
-- SITE SETTINGS  (safu moja tu: branding + mawasiliano)
-- ---------------------------------------------------------
CREATE TABLE settings (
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
  FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO settings (id, hero_subheadline, phone, whatsapp, email, facebook_url, instagram_url, youtube_url, address)
VALUES (
  1,
  'A complete platform for developers and students to learn programming, share projects, get help and request deployment support.',
  '+255700000000', '+255712345678', 'info@kishola.co.tz',
  'https://facebook.com/kisholadev', 'https://instagram.com/kisholadev',
  'https://youtube.com/@kisholadev', 'UDOM, CIVE, Dodoma'
);

-- ---------------------------------------------------------
-- PROJECTS  (deployment — LAZIMA umeingia)
-- ---------------------------------------------------------
CREATE TABLE projects (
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
  FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- DEPLOYMENT REQUESTS
-- ---------------------------------------------------------
CREATE TABLE deployment_requests (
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
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- MESSAGES  (mawasiliano — LAZIMA umeingia kutuma)
-- ---------------------------------------------------------
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender_id INT NOT NULL,
  subject VARCHAR(150) DEFAULT NULL,
  body TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Seed data: masomo ya awali (akaunti za watumiaji zinatengenezwa
-- na api/seed.php, sio hapa — bcrypt hash zinahitaji PHP)
-- ---------------------------------------------------------
INSERT INTO subjects (code, name, description) VALUES
 ('CP215', 'Java Programming', 'Object-oriented programming kwa Java'),
 ('CP224', 'Database Systems', 'ERD, normalization, SQL na database design'),
 ('CP226', 'Operating Systems', 'Michakato, kumbukumbu na mifumo ya uendeshaji'),
 ('WEB101', 'Web Development', 'HTML, CSS, JavaScript, PHP na Laravel'),
 ('SE210', 'Software Engineering', 'SRS, UML na mzunguko wa maendeleo ya mfumo');
CREATE TABLE IF NOT EXISTS auth_login_attempts (
  attempt_key CHAR(64) PRIMARY KEY,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  created_by INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_at DATETIME DEFAULT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_announcements_status_date (status, published_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admin_password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  issued_by INT DEFAULT NULL,
  code_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_admin_password_reset_code (code_hash),
  INDEX idx_admin_password_resets_user (user_id, used_at, expires_at),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
