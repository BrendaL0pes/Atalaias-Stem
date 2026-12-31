-- Atalaia STEM - Migração não destrutiva 001 (evolução para o MVP)
-- Aplicar apenas em bancos já criados com a versão inicial de database/schema.sql.
-- Não contém comandos destrutivos (DROP/TRUNCATE/DELETE).

ALTER TABLE users
  MODIFY COLUMN user_type ENUM('professional','company','admin') NOT NULL,
  ADD COLUMN phone VARCHAR(30) NULL AFTER password_hash,
  ADD COLUMN terms_accepted_at DATETIME NULL AFTER user_type,
  ADD COLUMN privacy_accepted_at DATETIME NULL AFTER terms_accepted_at;

CREATE TABLE IF NOT EXISTS account_recovery_tokens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  channel ENUM('email') NOT NULL DEFAULT 'email',
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  invalidated_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_recovery_user_expires (user_id, expires_at),
  INDEX idx_recovery_token_hash (token_hash),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE professionals
  ADD COLUMN avatar_url VARCHAR(255) NULL AFTER user_id,
  ADD COLUMN accepts_remote BOOLEAN NOT NULL DEFAULT FALSE AFTER work_mode,
  ADD COLUMN accepts_hybrid BOOLEAN NOT NULL DEFAULT FALSE AFTER accepts_remote,
  ADD COLUMN accepts_onsite BOOLEAN NOT NULL DEFAULT FALSE AFTER accepts_hybrid,
  ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER visible_to_companies;

CREATE TABLE IF NOT EXISTS professional_work_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  city VARCHAR(120) NOT NULL,
  state CHAR(2) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_work_location (professional_id, city, state),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_areas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  name VARCHAR(80) NOT NULL,
  area_type ENUM('practice','interest') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_area (professional_id, name, area_type),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_education (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  institution VARCHAR(150) NOT NULL,
  course VARCHAR(150) NOT NULL,
  degree_level VARCHAR(60) NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  is_current BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_certifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  issuer VARCHAR(150) NULL,
  issued_at DATE NULL,
  credential_url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_experiences (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  company_name VARCHAR(150) NOT NULL,
  role_title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  is_current BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_extracurriculars (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  organization VARCHAR(150) NULL,
  description TEXT NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_links (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  platform VARCHAR(60) NOT NULL,
  url VARCHAR(255) NOT NULL,
  is_public BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS professional_languages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  language VARCHAR(80) NOT NULL,
  proficiency_level VARCHAR(40) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_language (professional_id, language),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE jobs
  ADD COLUMN city VARCHAR(120) NULL AFTER location,
  ADD COLUMN state CHAR(2) NULL AFTER city,
  ADD COLUMN country_restriction VARCHAR(100) NULL AFTER state,
  ADD COLUMN origin ENUM('company','external') NOT NULL DEFAULT 'company' AFTER application_url,
  ADD COLUMN verification_status ENUM('unverified','verified','rejected') NOT NULL DEFAULT 'unverified' AFTER origin,
  ADD COLUMN verified_by INT UNSIGNED NULL AFTER verification_status,
  ADD COLUMN verified_at DATETIME NULL AFTER verified_by,
  ADD COLUMN external_source VARCHAR(80) NULL AFTER status,
  ADD COLUMN external_id VARCHAR(150) NULL AFTER external_source,
  ADD COLUMN claim_status ENUM('none','pending','claimed') NOT NULL DEFAULT 'none' AFTER external_id,
  ADD COLUMN claimed_at DATETIME NULL AFTER claim_status,
  ADD INDEX idx_jobs_status_verification (status, verification_status),
  ADD CONSTRAINT fk_jobs_verified_by FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE interactions
  ADD COLUMN suppressed_until DATETIME NULL AFTER interaction_type,
  ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

CREATE TABLE IF NOT EXISTS interaction_history (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  previous_type ENUM('interested','not_now','not_interested') NULL,
  new_type ENUM('interested','not_now','not_interested') NOT NULL,
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_interaction_history_prof_job (professional_id, job_id, changed_at),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_consents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  contact_type ENUM('email','phone') NOT NULL,
  consent_status ENUM('granted','denied') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_contact_consent (professional_id, job_id, contact_type),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_consent_history (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  consent_id INT UNSIGNED NOT NULL,
  previous_status ENUM('granted','denied') NULL,
  new_status ENUM('granted','denied') NOT NULL,
  notice_version VARCHAR(40) NOT NULL,
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_consent_history_consent (consent_id, changed_at),
  FOREIGN KEY (consent_id) REFERENCES contact_consents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
