<?php
declare(strict_types=1);

$checks = [
    'PHP 8.2 or newer' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'PDO extension' => extension_loaded('pdo'),
    'PDO MySQL extension' => extension_loaded('pdo_mysql'),
    'GD extension' => extension_loaded('gd'),
    'Mbstring extension' => extension_loaded('mbstring'),
    'ZIP extension' => extension_loaded('zip'),
    'DOM extension' => extension_loaded('dom'),
    'Fileinfo extension' => extension_loaded('fileinfo'),
    'Composer dependencies' => is_file(dirname(__DIR__) . '/vendor/autoload.php'),
    'public/uploads writable' => is_writable(dirname(__DIR__) . '/public/uploads'),
    'public/backups writable' => is_writable(dirname(__DIR__) . '/public/backups'),
    'storage/logs writable' => is_writable(dirname(__DIR__) . '/storage/logs'),
];

$privateNotice = dirname(__DIR__) . '/private/developer/SEAKUMB_DIGITAL_DEVELOPER_NOTICE.md';
$privateNoticeHash = dirname(__DIR__) . '/private/developer/SEAKUMB_DIGITAL_DEVELOPER_NOTICE.sha256';

$failed = false;
echo "GraphTick Attendance Management System - Requirements Check\n" . str_repeat('=', 50) . "\n";
foreach ($checks as $name => $ok) {
    printf("[%s] %s\n", $ok ? 'OK' : 'FAIL', $name);
    $failed = $failed || !$ok;
}
echo str_repeat('-', 50) . "\n";
echo $failed ? "One or more requirements are missing.\n" : "All requirements are available.\n";

if (!is_file($privateNotice)) {
    fwrite(STDERR, "[WARN] Private Seakumb Digital developer notice is missing: private/developer/SEAKUMB_DIGITAL_DEVELOPER_NOTICE.md\n");
} elseif (is_file($privateNoticeHash)) {
    $expected = strtolower(trim((string) file_get_contents($privateNoticeHash)));
    $actual = strtolower((string) hash_file('sha256', $privateNotice));
    if ($expected !== '' && !hash_equals($expected, $actual)) {
        fwrite(STDERR, "[WARN] Private developer notice checksum differs; review before restoring or deploying.\n");
    } else {
        echo "[OK] Private developer notice checksum\n";
    }
} else {
    fwrite(STDERR, "[WARN] Private developer notice checksum file is missing; generate it after an approved notice change.\n");
}
exit($failed ? 1 : 0);

