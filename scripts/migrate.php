<?php
declare(strict_types=1);

// Applies the additive payroll & salary migration (database/migrations/002_payroll_full.sql)
// plus conditional column additions to existing tables and data backfill.
//
// Prerequisites: base schema (database/schema.sql) and 001_payroll_leave.sql must
// already be applied. This script is idempotent.
//
// Usage: php scripts/migrate.php

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$pdo = Database::connection();

function hasColumn(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    $stmt->execute([$table, $column]);
    return (bool) $stmt->fetch();
}

function ensureColumn(PDO $pdo, string $table, string $column, string $alterSql): void
{
    if (!hasColumn($pdo, $table, $column)) {
        $pdo->exec('ALTER TABLE `' . str_replace('`', '', $table) . '` ' . $alterSql);
    }
}

function ensureColumns(PDO $pdo, string $table, array $defs): void
{
    foreach ($defs as $column => $alterSql) {
        ensureColumn($pdo, $table, $column, $alterSql);
    }
}

function hasIndex(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?'
    );
    $stmt->execute([$table, $index]);
    return (bool) $stmt->fetch();
}

// 1. Apply the additive SQL (new tables + seeds).
$sqlFile = dirname(__DIR__) . '/database/migrations/002_payroll_full.sql';
$sql = file_get_contents($sqlFile);
if ($sql === false) {
    throw new RuntimeException('Migration file could not be read: ' . $sqlFile);
}
$statements = preg_split('/;\s*(?=\r?\n|$)/', $sql) ?: [];
$applied = 0;
foreach ($statements as $statement) {
    $statement = trim($statement);
    if ($statement === '' || str_starts_with($statement, '--')) {
        continue;
    }
    $pdo->exec($statement);
    $applied++;
}

// 2. Conditional column additions for existing tables.
ensureColumn($pdo, 'departments', 'organization_id',
    'ADD COLUMN organization_id INT UNSIGNED NULL, '
    . 'ADD INDEX idx_departments_org (organization_id), '
    . 'ADD CONSTRAINT fk_departments_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL'
);

ensureColumns($pdo, 'people', [
    'organization_id' => 'ADD COLUMN organization_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_people_org (organization_id), '
        . 'ADD CONSTRAINT fk_people_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL',
    'user_id' => 'ADD COLUMN user_id INT UNSIGNED NULL, '
        . 'ADD UNIQUE KEY uq_people_user (user_id), '
        . 'ADD CONSTRAINT fk_people_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL',
]);

// Extend salary method enum to support contract salaries.
$methodCol = $pdo->query("SHOW COLUMNS FROM `payroll_salary_structures` LIKE 'method'")->fetch();
if ($methodCol && !str_contains((string) $methodCol['Type'], 'contract')) {
    $pdo->exec("ALTER TABLE `payroll_salary_structures` MODIFY COLUMN method ENUM('monthly','daily','hourly','contract') NOT NULL DEFAULT 'monthly'");
}

ensureColumns($pdo, 'payroll_salary_structures', [
    'house_rent_allowance' => 'ADD COLUMN house_rent_allowance DECIMAL(14,2) NOT NULL DEFAULT 0',
    'medical_allowance' => 'ADD COLUMN medical_allowance DECIMAL(14,2) NOT NULL DEFAULT 0',
    'transport_allowance' => 'ADD COLUMN transport_allowance DECIMAL(14,2) NOT NULL DEFAULT 0',
    'other_allowances' => 'ADD COLUMN other_allowances DECIMAL(14,2) NOT NULL DEFAULT 0',
    'overtime_rate' => 'ADD COLUMN overtime_rate DECIMAL(14,2) NOT NULL DEFAULT 0',
    'tax_deduction' => 'ADD COLUMN tax_deduction DECIMAL(14,2) NOT NULL DEFAULT 0',
    'other_deductions' => 'ADD COLUMN other_deductions DECIMAL(14,2) NOT NULL DEFAULT 0',
    'revision_no' => 'ADD COLUMN revision_no INT UNSIGNED NOT NULL DEFAULT 1',
    'organization_id' => 'ADD COLUMN organization_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_salary_org (organization_id), '
        . 'ADD CONSTRAINT fk_payroll_salary_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL',
    'department_id' => 'ADD COLUMN department_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_salary_dept (department_id), '
        . 'ADD CONSTRAINT fk_payroll_salary_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL',
]);

ensureColumns($pdo, 'attendance_schedules', [
    'break_duration_minutes' => 'ADD COLUMN break_duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0',
    'grace_period_minutes' => 'ADD COLUMN grace_period_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0',
    'early_departure_threshold_minutes' => 'ADD COLUMN early_departure_threshold_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0',
    'half_day_hours' => 'ADD COLUMN half_day_hours DECIMAL(4,2) NOT NULL DEFAULT 4',
    'required_working_hours' => 'ADD COLUMN required_working_hours DECIMAL(4,2) NOT NULL DEFAULT 8',
    'overtime_eligible' => 'ADD COLUMN overtime_eligible TINYINT(1) NOT NULL DEFAULT 0',
    'overtime_rate' => 'ADD COLUMN overtime_rate DECIMAL(14,2) NOT NULL DEFAULT 0',
    'overtime_multiplier' => 'ADD COLUMN overtime_multiplier DECIMAL(8,4) NOT NULL DEFAULT 1.5',
]);

ensureColumns($pdo, 'holidays', [
    'category' => "ADD COLUMN category VARCHAR(60) NOT NULL DEFAULT 'Public'",
    'recurring' => 'ADD COLUMN recurring TINYINT(1) NOT NULL DEFAULT 0',
    'organization_id' => 'ADD COLUMN organization_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_holidays_org (organization_id), '
        . 'ADD CONSTRAINT fk_holidays_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE',
    'department_id' => 'ADD COLUMN department_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_holidays_dept (department_id), '
        . 'ADD CONSTRAINT fk_holidays_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE',
    'status' => "ADD COLUMN status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active'",
]);

ensureColumns($pdo, 'payroll_items', [
    'period_id' => 'ADD COLUMN period_id BIGINT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_items_period (period_id), '
        . 'ADD CONSTRAINT fk_payroll_items_period FOREIGN KEY (period_id) REFERENCES payroll_periods(id) ON DELETE SET NULL',
    'organization_id' => 'ADD COLUMN organization_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_items_org (organization_id), '
        . 'ADD CONSTRAINT fk_payroll_items_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL',
    'department_id' => 'ADD COLUMN department_id INT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_items_dept (department_id), '
        . 'ADD CONSTRAINT fk_payroll_items_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL',
    'salary_structure_id' => 'ADD COLUMN salary_structure_id BIGINT UNSIGNED NULL, '
        . 'ADD INDEX idx_payroll_items_salary (salary_structure_id), '
        . 'ADD CONSTRAINT fk_payroll_items_salary FOREIGN KEY (salary_structure_id) REFERENCES payroll_salary_structures(id) ON DELETE SET NULL',
    'status' => "ADD COLUMN status ENUM('Not Generated','Draft','Under Review','Approved','Partially Paid','Paid','On Hold','Cancelled') NOT NULL DEFAULT 'Draft'",
    'attendance_summary_json' => 'ADD COLUMN attendance_summary_json JSON NULL',
    'paid_amount' => 'ADD COLUMN paid_amount DECIMAL(14,2) NOT NULL DEFAULT 0',
    'remaining_amount' => 'ADD COLUMN remaining_amount DECIMAL(14,2) NOT NULL DEFAULT 0',
    'approved_by' => 'ADD COLUMN approved_by INT UNSIGNED NULL, '
        . 'ADD CONSTRAINT fk_payroll_items_approver FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL',
    'approved_at' => 'ADD COLUMN approved_at DATETIME NULL',
    'revision_no' => 'ADD COLUMN revision_no INT UNSIGNED NOT NULL DEFAULT 1',
]);

if (!hasIndex($pdo, 'payroll_items', 'uq_payroll_items_period_person')) {
    $pdo->exec('ALTER TABLE `payroll_items` ADD UNIQUE KEY uq_payroll_items_period_person (period_id, person_id)');
}

// payroll_items.batch_id is legacy; period_id is now the authoritative link.
$batchNullable = $pdo->query(
    "SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='payroll_items' AND COLUMN_NAME='batch_id'"
)->fetchColumn();
if ($batchNullable !== 'YES') {
    $pdo->exec('ALTER TABLE `payroll_items` MODIFY COLUMN batch_id BIGINT UNSIGNED NULL');
}

// 3. Backfill organization linkage for existing rows.
$orgId = (int) ($pdo->query('SELECT id FROM organizations ORDER BY id LIMIT 1')->fetchColumn() ?: 0);
if ($orgId > 0) {
    $pdo->exec('UPDATE departments SET organization_id = ' . $orgId . ' WHERE organization_id IS NULL');
    $pdo->exec('UPDATE people SET organization_id = ' . $orgId . ' WHERE organization_id IS NULL');
}

// 4. Report.
$roles = $pdo->query('SELECT slug FROM roles ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
$tables = [];
foreach ([
    'organizations', 'salary_revisions', 'employee_leave_balances', 'payroll_periods',
    'payroll_earnings', 'payroll_deductions', 'salary_payments', 'employee_salary_advances',
    'employee_loans', 'employee_loan_installments', 'payslip_records',
] as $table) {
    $tables[$table] = (bool) $pdo->query('SHOW TABLES LIKE ' . $pdo->quote($table))->fetchColumn();
}

echo "Migration applied. SQL statements: {$applied}\n";
echo "Organizations: " . $pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn() . "\n";
echo "Roles: " . implode(', ', $roles) . "\n";
echo 'Tables: ' . implode(', ', array_keys(array_filter($tables))) . "\n";
echo 'Missing tables: ' . (array_filter($tables, fn($v) => !$v) ? implode(', ', array_keys(array_filter($tables, fn($v) => !$v))) : 'none') . "\n";
