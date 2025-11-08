-- SQL schema for FireAlert (MySQL)

-- SQL schema for FireAlert (MySQL)

CREATE DATABASE IF NOT EXISTS firealert CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE firealert;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) DEFAULT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user',
  assigned_node VARCHAR(50) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS nodes (
  node_id VARCHAR(50) PRIMARY KEY,
  location VARCHAR(255),
  contact_email VARCHAR(255),
  backup_email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alerts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  node_id VARCHAR(50),
  type VARCHAR(50),
  value VARCHAR(255),
  status VARCHAR(50) DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS profile_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  email VARCHAR(255),
  requested_changes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- NOTE: For security, create admin user via PHP or manually insert a hashed password.
-- Example (run in PHP to get hash):
-- <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
-- Then insert using:
-- INSERT INTO users (username,email,password,role) VALUES ('admin','admin@example.com','$2y$...','admin');
