CREATE TABLE contributions (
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

USE chama_tracker;

CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(100),
  role ENUM('Member','Chairperson','Secretary','Treasurer') NOT NULL DEFAULT 'Member',
  date_joined DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;