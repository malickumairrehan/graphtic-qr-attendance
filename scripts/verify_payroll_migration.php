<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
echo 'database=' . (App\Core\Database::fetch('SELECT DATABASE() d')['d'] ?? '') . PHP_EOL;
echo 'table_ready=' . (App\Services\PayrollService::tableReady() ? 'yes' : 'no') . PHP_EOL;
foreach (['people','attendance','users','payroll_salary_structures','payroll_leave_types','payroll_batches'] as $table) {
    $row = App\Core\Database::fetch("SELECT COUNT(*) c FROM `{$table}`");
    echo $table . '=' . ($row['c'] ?? 0) . PHP_EOL;
}
$enabled = App\Core\Database::fetch("SELECT value FROM settings WHERE `key`='payroll_enabled' LIMIT 1");
echo 'payroll_enabled=' . ($enabled['value'] ?? '') . PHP_EOL;
