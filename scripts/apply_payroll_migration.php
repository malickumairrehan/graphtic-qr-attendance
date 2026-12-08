<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

if (!isset($GLOBALS['config']['db'])) {
    throw new RuntimeException('Database configuration is unavailable.');
}

$pdo = App\Core\Database::connection();
$file = dirname(__DIR__) . '/database/migrations/001_payroll_leave.sql';
$sql = file_get_contents($file);
if ($sql === false) throw new RuntimeException('Migration file could not be read.');

$statements = preg_split('/;\s*(?=\r?\n|$)/', $sql) ?: [];
$count = 0;
foreach ($statements as $statement) {
    $statement = trim($statement);
    if ($statement === '' || str_starts_with($statement, '--')) continue;
    $pdo->exec($statement);
    $count++;
}

$pdo->prepare('INSERT INTO settings (`key`,`value`,group_name) VALUES (?,?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`),group_name=VALUES(group_name)')->execute(['payroll_enabled','1','payroll']);

$tables = [];
foreach (['payroll_salary_structures','payroll_leave_types','payroll_leave_requests','payroll_batches','payroll_items','payroll_adjustments','payroll_audit_events'] as $table) {
    $tables[$table] = (bool) $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table))->fetchColumn();
}
$enabled = $pdo->query("SELECT value FROM settings WHERE `key`='payroll_enabled' LIMIT 1")->fetchColumn();
if (in_array(false, $tables, true) || (string)$enabled !== '1') throw new RuntimeException('Migration verification failed.');

echo "Payroll migration applied successfully. Statements: {$count}\n";
echo "Payroll enabled: {$enabled}\n";
echo "Tables verified: " . count(array_filter($tables)) . "/" . count($tables) . "\n";
