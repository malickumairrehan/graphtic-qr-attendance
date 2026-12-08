-- GraphTick Payroll & Salary Management — Phase 1+ schema extension (additive)
-- Creates only NEW tables. Column additions to existing tables are applied by
-- scripts/migrate.php using information_schema checks so this SQL is idempotent
-- where MySQL supports it, and the runner handles the rest.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS organizations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  code VARCHAR(40) NULL,
  description VARCHAR(255) NULL,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_organizations_name (name),
  UNIQUE KEY uq_organizations_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS salary_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  salary_structure_id BIGINT UNSIGNED NOT NULL,
  person_id BIGINT UNSIGNED NOT NULL,
  before_json JSON NULL,
  after_json JSON NULL,
  reason VARCHAR(500) NULL,
  changed_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_salary_revision_structure FOREIGN KEY (salary_structure_id) REFERENCES payroll_salary_structures(id) ON DELETE CASCADE,
  CONSTRAINT fk_salary_revision_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_salary_revision_user FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_salary_revision_person (person_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_leave_balances (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  leave_type_id INT UNSIGNED NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  entitled_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  used_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  pending_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  carried_forward DECIMAL(8,2) NOT NULL DEFAULT 0,
  balance DECIMAL(8,2) NOT NULL DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_leave_balance_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_leave_balance_type FOREIGN KEY (leave_type_id) REFERENCES payroll_leave_types(id) ON DELETE CASCADE,
  UNIQUE KEY uq_leave_balance (person_id, leave_type_id, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_periods (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id INT UNSIGNED NOT NULL,
  period_start DATE NOT NULL,
  period_end DATE NOT NULL,
  `month` TINYINT UNSIGNED NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  status ENUM('Open','Locked','Finalized','Paid') NOT NULL DEFAULT 'Open',
  payment_date DATE NULL,
  finalized_by INT UNSIGNED NULL,
  finalized_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_period_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_period_finalizer FOREIGN KEY (finalized_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_payroll_period_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY uq_payroll_period_org (organization_id, period_start, period_end),
  INDEX idx_payroll_period_month (organization_id, `year`, `month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_earnings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  payroll_item_id BIGINT UNSIGNED NOT NULL,
  earning_type VARCHAR(60) NOT NULL,
  label VARCHAR(150) NOT NULL,
  amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  source ENUM('auto','manual') NOT NULL DEFAULT 'auto',
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_earning_item FOREIGN KEY (payroll_item_id) REFERENCES payroll_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_earning_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_earning_item (payroll_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_deductions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  payroll_item_id BIGINT UNSIGNED NOT NULL,
  deduction_type VARCHAR(60) NOT NULL,
  label VARCHAR(150) NOT NULL,
  amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  reason VARCHAR(500) NULL,
  source ENUM('auto','manual') NOT NULL DEFAULT 'auto',
  approved TINYINT(1) NOT NULL DEFAULT 1,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_deduction_item FOREIGN KEY (payroll_item_id) REFERENCES payroll_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_deduction_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_deduction_item (payroll_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS salary_payments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  payroll_item_id BIGINT UNSIGNED NOT NULL,
  person_id BIGINT UNSIGNED NOT NULL,
  organization_id INT UNSIGNED NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_method ENUM('cash','bank_transfer','online','cheque','other') NOT NULL DEFAULT 'bank_transfer',
  transaction_ref VARCHAR(120) NULL,
  receipt_no VARCHAR(80) NULL,
  status ENUM('pending','completed','reversed') NOT NULL DEFAULT 'completed',
  notes VARCHAR(500) NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_salary_payment_item FOREIGN KEY (payroll_item_id) REFERENCES payroll_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_salary_payment_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_salary_payment_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT fk_salary_payment_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY uq_salary_payment_txn (transaction_ref),
  UNIQUE KEY uq_salary_payment_receipt (receipt_no),
  INDEX idx_salary_payment_item (payroll_item_id),
  INDEX idx_salary_payment_person (person_id, payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_salary_advances (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  organization_id INT UNSIGNED NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  issue_date DATE NOT NULL,
  recovery_start_period VARCHAR(7) NOT NULL,
  remaining_balance DECIMAL(14,2) NOT NULL,
  status ENUM('active','recovered','cleared') NOT NULL DEFAULT 'active',
  reason VARCHAR(500) NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_advance_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_advance_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT fk_advance_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_advance_person (person_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_loans (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  organization_id INT UNSIGNED NOT NULL,
  principal DECIMAL(14,2) NOT NULL,
  interest DECIMAL(14,2) NOT NULL DEFAULT 0,
  installment_amount DECIMAL(14,2) NOT NULL,
  total_installments INT UNSIGNED NOT NULL DEFAULT 1,
  start_period VARCHAR(7) NOT NULL,
  remaining_balance DECIMAL(14,2) NOT NULL,
  status ENUM('active','closed') NOT NULL DEFAULT 'active',
  reason VARCHAR(500) NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_loan_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_loan_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT fk_loan_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_loan_person (person_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_loan_installments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  loan_id BIGINT UNSIGNED NOT NULL,
  `period` VARCHAR(7) NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  status ENUM('pending','paid','skipped') NOT NULL DEFAULT 'pending',
  paid_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_loan_installment_loan FOREIGN KEY (loan_id) REFERENCES employee_loans(id) ON DELETE CASCADE,
  UNIQUE KEY uq_loan_installment (loan_id, `period`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payslip_records (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  payroll_item_id BIGINT UNSIGNED NOT NULL,
  payslip_no VARCHAR(80) NOT NULL,
  generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  generated_by INT UNSIGNED NULL,
  data_json JSON NULL,
  file_path VARCHAR(255) NULL,
  CONSTRAINT fk_payslip_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_payslip_item FOREIGN KEY (payroll_item_id) REFERENCES payroll_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_payslip_user FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY uq_payslip_no (payslip_no),
  INDEX idx_payslip_person (person_id, generated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (name, slug) VALUES
('Organization Admin','organization-admin'),
('HR Manager','hr-manager'),
('Accountant','accountant'),
('Employee','employee');

INSERT IGNORE INTO organizations (name, code, description, status) VALUES
('GraphTick','GRAPH','Default organization','Active');
