-- Atalaia STEM - MySQL (InnoDB, utf8mb4)
-- Importar pelo phpMyAdmin com o banco já selecionado.
-- Sem credenciais administrativas ou seeds sensíveis neste arquivo.

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NULL,
  user_type ENUM('professional','company','admin') NOT NULL,
  terms_accepted_at DATETIME NULL,
  privacy_accepted_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE account_recovery_tokens (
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

CREATE TABLE professionals (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  avatar_url VARCHAR(255) NULL,
  bio TEXT NULL,
  area VARCHAR(80) NULL,
  experience_level VARCHAR(30) NULL,
  work_mode VARCHAR(30) NULL,
  accepts_remote BOOLEAN NOT NULL DEFAULT FALSE,
  accepts_hybrid BOOLEAN NOT NULL DEFAULT FALSE,
  accepts_onsite BOOLEAN NOT NULL DEFAULT FALSE,
  location VARCHAR(120) NULL,
  portfolio_url VARCHAR(255) NULL,
  visible_to_companies BOOLEAN NOT NULL DEFAULT FALSE,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_work_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  city VARCHAR(120) NOT NULL,
  state CHAR(2) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_work_location (professional_id, city, state),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_areas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  name VARCHAR(80) NOT NULL,
  area_type ENUM('practice','interest') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_area (professional_id, name, area_type),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_education (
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

CREATE TABLE professional_projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_certifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  issuer VARCHAR(150) NULL,
  issued_at DATE NULL,
  credential_url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_experiences (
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

CREATE TABLE professional_extracurriculars (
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

CREATE TABLE professional_links (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  platform VARCHAR(60) NOT NULL,
  url VARCHAR(255) NOT NULL,
  is_public BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_languages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  professional_id INT UNSIGNED NOT NULL,
  language VARCHAR(80) NOT NULL,
  proficiency_level VARCHAR(40) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_prof_language (professional_id, language),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE companies (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  website VARCHAR(255) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE skills (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  category VARCHAR(60) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE professional_skills (
  professional_id INT UNSIGNED NOT NULL,
  skill_id INT UNSIGNED NOT NULL,
  proficiency_level VARCHAR(30) NULL,
  evidence_url VARCHAR(255) NULL,
  PRIMARY KEY (professional_id, skill_id),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id INT UNSIGNED NULL,
  company_name VARCHAR(150) NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  area VARCHAR(80) NULL,
  experience_level VARCHAR(30) NULL,
  work_mode VARCHAR(30) NULL,
  location VARCHAR(120) NULL,
  city VARCHAR(120) NULL,
  state CHAR(2) NULL,
  country_restriction VARCHAR(100) NULL,
  application_url VARCHAR(500) NULL,
  origin ENUM('company','external') NOT NULL DEFAULT 'company',
  verification_status ENUM('unverified','verified','rejected') NOT NULL DEFAULT 'unverified',
  verified_by INT UNSIGNED NULL,
  verified_at DATETIME NULL,
  status ENUM('active','closed') NOT NULL DEFAULT 'active',
  external_source VARCHAR(80) NULL,
  external_id VARCHAR(150) NULL,
  claim_status ENUM('none','pending','claimed') NOT NULL DEFAULT 'none',
  claimed_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_jobs_status_verification (status, verification_status),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
  FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE job_skills (
  job_id INT UNSIGNED NOT NULL,
  skill_id INT UNSIGNED NOT NULL,
  requirement_type ENUM('required','desired') NOT NULL,
  PRIMARY KEY (job_id, skill_id),
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE interactions (
  professional_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  interaction_type ENUM('interested','not_now','not_interested') NOT NULL,
  suppressed_until DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (professional_id, job_id),
  FOREIGN KEY (professional_id) REFERENCES professionals(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE interaction_history (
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

CREATE TABLE contact_consents (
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

CREATE TABLE contact_consent_history (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  consent_id INT UNSIGNED NOT NULL,
  previous_status ENUM('granted','denied') NULL,
  new_status ENUM('granted','denied') NOT NULL,
  notice_version VARCHAR(40) NOT NULL,
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_consent_history_consent (consent_id, changed_at),
  FOREIGN KEY (consent_id) REFERENCES contact_consents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO skills (name, category) VALUES
  ('PHP','backend'), ('MySQL','dados'), ('React','frontend'),
  ('TypeScript','frontend'), ('Python','backend'), ('Git','ferramentas'),
  ('Docker','infraestrutura');
