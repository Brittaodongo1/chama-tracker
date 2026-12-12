CREATE TABLE IF NOT EXISTS contributions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_name VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  chama_name VARCHAR(80) NOT NULL,
  month_paid VARCHAR(12) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_method ENUM('M-Pesa','Cash','Bank') NOT NULL,
  mpesa_code VARCHAR(10) NULL,
  payment_date DATE NOT NULL,
  notes VARCHAR(200) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
