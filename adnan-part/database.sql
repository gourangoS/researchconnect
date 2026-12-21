-- ResearchConnect database (2 tables: users, co_researchers)
-- Import with:  mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS researchconnect CHARACTER SET utf8mb4;
USE researchconnect;

DROP TABLE IF EXISTS co_researchers;
DROP TABLE IF EXISTS users;

-- Table 1: people who can log in
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  role       ENUM('Participant','Researcher','Co-researcher','Admin') NOT NULL,
  email      VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: co-researchers added by a user (added_by points to users.id)
CREATE TABLE co_researchers (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL UNIQUE,
  study        VARCHAR(100) NOT NULL,
  access_level ENUM('View only','Edit','Full access') NOT NULL DEFAULT 'View only',
  note         TEXT,
  added_by     INT NULL,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Demo accounts: every password is  password123
INSERT INTO users (role, email, password) VALUES
('Admin',         'admin@example.com',        '$2y$10$OPhXcmvqZ9WK2phsh.Oq5.tnUaEaLfL9Ei4yjkkh0K1ETq7kzfk0e'),
('Researcher',    'researcher@example.com',   '$2y$10$OPhXcmvqZ9WK2phsh.Oq5.tnUaEaLfL9Ei4yjkkh0K1ETq7kzfk0e'),
('Co-researcher', 'coresearcher@example.com', '$2y$10$OPhXcmvqZ9WK2phsh.Oq5.tnUaEaLfL9Ei4yjkkh0K1ETq7kzfk0e'),
('Participant',   'participant@example.com',  '$2y$10$OPhXcmvqZ9WK2phsh.Oq5.tnUaEaLfL9Ei4yjkkh0K1ETq7kzfk0e');

INSERT INTO co_researchers (name, email, study, access_level, note, added_by) VALUES
('Rahim Uddin',  'rahim@example.com',  'Sleep and Memory Study', 'Edit',        'Helps with data collection.', 2),
('Nusrat Jahan', 'nusrat@example.com', 'Diet and Mood Study',    'View only',    'Reads survey results.',       2),
('Tanvir Ahmed', 'tanvir@example.com', 'Screen Time Survey',     'Full access',  'Runs the survey.',            2);
