CREATE DATABASE IF NOT EXISTS chama_tracker;
USE chama_tracker;

CREATE TABLE IF NOT EXISTS members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(100),
  password_hash VARCHAR(255) NULL,
  role ENUM('Member','Chairperson','Secretary','Treasurer') NOT NULL DEFAULT 'Member',
  date_joined DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contributions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  contribution_type ENUM('Monthly Savings','Welfare','Fine','Other') NOT NULL,
  payment_method ENUM('M-Pesa','Cash','Bank') NOT NULL,
  mpesa_code VARCHAR(15) NULL,
  contribution_date DATE NOT NULL,
  notes VARCHAR(255),
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_member
    FOREIGN KEY (member_id) REFERENCES members(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS loans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  interest_rate DECIMAL(5,2) NOT NULL,
  repayment_months INT NOT NULL,
  total_repayable DECIMAL(10,2) NOT NULL,
  purpose VARCHAR(255) NOT NULL,
  application_date DATE NOT NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_loan_member
    FOREIGN KEY (member_id) REFERENCES members(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;
