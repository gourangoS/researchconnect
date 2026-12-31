-- Adnan's part (login, researcher dashboard, co-researchers, study details)
-- Run AFTER researchconnect_all.sql:   mysql -u root < adnan_part.sql
-- It adds 2 NEW tables. It does not change any table your teammates made.

USE researchconnect;

-- New table 1: co-researchers of a study (Forms 3 and 4)
--   study_id -> studies.id          (teammates' table)
--   added_by -> registerdinfo.email (teammates' table)
CREATE TABLE IF NOT EXISTS study_coresearchers (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  study_id     INT NOT NULL,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL,
  access_level ENUM('View only','Edit','Full access') NOT NULL DEFAULT 'View only',
  note         TEXT NOT NULL,
  change_reason VARCHAR(255) NULL,
  added_by     VARCHAR(100) NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_person_per_study (study_id, email),
  FOREIGN KEY (study_id) REFERENCES studies(id) ON DELETE CASCADE,
  FOREIGN KEY (added_by) REFERENCES registerdinfo(email) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- New table 2: messages a researcher schedules for a study's participants (Form 5)
CREATE TABLE IF NOT EXISTS study_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  study_id   INT NOT NULL,
  subject    VARCHAR(150) NOT NULL,
  message    TEXT NOT NULL,
  send_date  DATE NOT NULL,
  sent_by    VARCHAR(100) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (study_id) REFERENCES studies(id) ON DELETE CASCADE,
  FOREIGN KEY (sent_by) REFERENCES registerdinfo(email) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- OPTIONAL test accounts for the login page (password for all: password123)
INSERT IGNORE INTO registerdinfo (email, firstName, lastName, role, organization, password, confirmPassword) VALUES
('admin@example.com',        'Demo', 'Admin',        'admin',        'AIUB', '$2y$10$2x/dDCcy.j4k6unCRZ3B4.C9jxswSm6d.bVv3y8Exmo7l3OcJLJa2', ''),
('researcher@example.com',   'Demo', 'Researcher',   'researcher',   'AIUB', '$2y$10$2x/dDCcy.j4k6unCRZ3B4.C9jxswSm6d.bVv3y8Exmo7l3OcJLJa2', ''),
('coresearcher@example.com', 'Demo', 'Coresearcher', 'coresearcher', 'AIUB', '$2y$10$2x/dDCcy.j4k6unCRZ3B4.C9jxswSm6d.bVv3y8Exmo7l3OcJLJa2', ''),
('participant@example.com',  'Demo', 'Participant',  'participant',  'AIUB', '$2y$10$2x/dDCcy.j4k6unCRZ3B4.C9jxswSm6d.bVv3y8Exmo7l3OcJLJa2', '');

-- OPTIONAL: one real study so the pages have something to show
INSERT INTO studies (researcher_id, title, category, description, eligibility, duration, participants_needed, compensation, location, mode, start_date, end_date, lead_researcher, contact_email, approval)
SELECT 1, 'Sleep and Memory Study', 'Psychology', 'How sleep affects memory.', 'Age 18-30', '4 weeks', 12, '1000 BDT', 'Dhaka, Bangladesh', 'In person', '2027-01-10', '2027-02-07', 'Demo Researcher', 'researcher@example.com', 'approved'
WHERE NOT EXISTS (SELECT 1 FROM studies WHERE title = 'Sleep and Memory Study');
