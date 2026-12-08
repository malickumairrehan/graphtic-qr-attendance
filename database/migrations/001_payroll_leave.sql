-- GraphTick Payroll & Leave module (additive migration)
-- Review and back up before applying. This script does not alter existing tables.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS payroll_salary_structures (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  method ENUM('monthly','daily','hourly') NOT NULL DEFAULT 'monthly',
  basic_salary DECIMAL(14,2) NOT NULL DEFAULT 0,
  daily_rate DECIMAL(14,2) NOT NULL DEFAULT 0,
  hourly_rate DECIMAL(14,2) NOT NULL DEFAULT 0,
  working_days DECIMAL(8,2) NOT NULL DEFAULT 26,
  working_hours DECIMAL(8,2) NOT NULL DEFAULT 8,
  overtime_eligible TINYINT(1) NOT NULL DEFAULT 0,
  overtime_multiplier DECIMAL(8,4) NOT NULL DEFAULT 1.5,
  effective_from DATE NOT NULL,
  effective_to DATE NULL,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_salary_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_salary_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_salary_effective (person_id,effective_from,effective_to)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_leave_types (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  annual_allowance DECIMAL(8,2) NOT NULL DEFAULT 0,
  paid TINYINT(1) NOT NULL DEFAULT 1,
  accrual_method ENUM('annual','monthly','manual') NOT NULL DEFAULT 'annual',
  max_consecutive_days DECIMAL(8,2) NULL,
  carry_forward TINYINT(1) NOT NULL DEFAULT 0,
  max_carry_forward DECIMAL(8,2) NULL,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_leave_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  leave_type_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  days DECIMAL(8,2) NOT NULL,
  reason VARCHAR(500) NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  approved_by INT UNSIGNED NULL,
  approved_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_leave_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_leave_type FOREIGN KEY (leave_type_id) REFERENCES payroll_leave_types(id),
  CONSTRAINT fk_payroll_leave_approver FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_payroll_leave_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_leave_period (start_date,end_date,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_batches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_start DATE NOT NULL,
  period_end DATE NOT NULL,
  payment_date DATE NULL,
  status ENUM('Draft','Calculated','Needs Review','Approved','Finalized','Paid') NOT NULL DEFAULT 'Draft',
  currency VARCHAR(12) NOT NULL DEFAULT 'SAR',
  rule_snapshot JSON NULL,
  gross_total DECIMAL(16,2) NOT NULL DEFAULT 0,
  deduction_total DECIMAL(16,2) NOT NULL DEFAULT 0,
  net_total DECIMAL(16,2) NOT NULL DEFAULT 0,
  created_by INT UNSIGNED NULL,
  finalized_by INT UNSIGNED NULL,
  finalized_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_payroll_period (period_start,period_end),
  CONSTRAINT fk_payroll_batch_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_payroll_batch_finalizer FOREIGN KEY (finalized_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  batch_id BIGINT UNSIGNED NOT NULL,
  person_id BIGINT UNSIGNED NOT NULL,
  method VARCHAR(20) NOT NULL,
  basic_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  payable_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  payable_hours DECIMAL(8,2) NOT NULL DEFAULT 0,
  paid_leave_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  unpaid_leave_days DECIMAL(8,2) NOT NULL DEFAULT 0,
  overtime_hours DECIMAL(8,2) NOT NULL DEFAULT 0,
  earnings_json JSON NULL,
  deductions_json JSON NULL,
  gross_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  deduction_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  net_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  warnings_json JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_item_batch FOREIGN KEY (batch_id) REFERENCES payroll_batches(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_item_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  UNIQUE KEY uq_payroll_item_person (batch_id,person_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_adjustments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  person_id BIGINT UNSIGNED NOT NULL,
  type ENUM('allowance','deduction','bonus','commission','advance','loan','tax') NOT NULL,
  label VARCHAR(150) NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  effective_from DATE NOT NULL,
  effective_to DATE NULL,
  approved TINYINT(1) NOT NULL DEFAULT 0,
  reason VARCHAR(500) NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_adjust_person FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
  CONSTRAINT fk_payroll_adjust_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_adjust_period (person_id,effective_from,effective_to,approved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll_audit_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  batch_id BIGINT UNSIGNED NULL,
  actor_id INT UNSIGNED NULL,
  action VARCHAR(120) NOT NULL,
  reason VARCHAR(500) NULL,
  before_json JSON NULL,
  after_json JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_audit_batch FOREIGN KEY (batch_id) REFERENCES payroll_batches(id) ON DELETE SET NULL,
  CONSTRAINT fk_payroll_audit_actor FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_payroll_audit_batch (batch_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO payroll_leave_types (name,annual_allowance,paid,accrual_method,status) VALUES
('Casual Leave',0,1,'annual','Active'),
('Sick Leave',0,1,'annual','Active'),
('Annual Leave',0,1,'annual','Active'),
('Unpaid Leave',0,0,'manual','Active');

INSERT IGNORE INTO settings (`key`,`value`,group_name) VALUES
('payroll_enabled','0','payroll'),
('payroll_cycle','monthly','payroll'),
('payroll_method','monthly','payroll'),
('payroll_divisor_type','fixed30','payroll'),
('payroll_custom_divisor','30','payroll'),
('payroll_currency','SAR','payroll'),
('payroll_rounding','2','payroll'),
('payroll_late_policy','warning','payroll'),
('payroll_late_grace_minutes','0','payroll'),
('payroll_late_per_minute','0','payroll'),
('payroll_absence_policy','review','payroll'),
('payroll_overtime_enabled','0','payroll'),
('payroll_overtime_multiplier','1.5','payroll'),
('payroll_require_approval','1','payroll');
