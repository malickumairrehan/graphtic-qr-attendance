<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/bootstrap.php';

$settings = [];
foreach (App\Core\Database::fetchAll('SELECT `key`,`value` FROM settings WHERE `key` IN (?,?,?,?)', ['deployment_mode', 'lan_url', 'organization_logo', 'kiosk_access_key']) as $row) {
    $settings[$row['key']] = (string) $row['value'];
}
$mode = $settings['deployment_mode'] ?? 'local';
$base = rtrim((string) config('url'), '/');
$lan = rtrim($settings['lan_url'] ?? '', '/');
$kioskBase = in_array($mode, ['local', 'hybrid'], true) && $lan !== '' ? $lan : $base;
$kioskUrl = $kioskBase . '/kiosk.php';
if (!empty($settings['kiosk_access_key'])) $kioskUrl .= '?key=' . rawurlencode($settings['kiosk_access_key']);

$checkFile = static function (?string $relative): bool {
    return $relative !== null && $relative !== '' && is_file(PUBLIC_PATH . '/' . ltrim($relative, '/'));
};
$people = App\Core\Database::fetchAll('SELECT photo,qr_image FROM people');
$photoTotal = 0;
$photoPresent = 0;
$qrTotal = 0;
$qrPresent = 0;
foreach ($people as $person) {
    if (!empty($person['photo'])) { $photoTotal++; if ($checkFile($person['photo'])) $photoPresent++; }
    if (!empty($person['qr_image'])) { $qrTotal++; if ($checkFile($person['qr_image'])) $qrPresent++; }
}
$logo = $settings['organization_logo'] ?? '';

echo "GraphTick asset and URL diagnostics\n";
echo 'Configured application URL: ' . $base . "\n";
echo 'Current public path: ' . (PHP_SAPI === 'cli' ? rtrim((string) config('url'), '/') : public_url('')) . "\n";
echo 'Deployment mode: ' . $mode . "\n";
echo 'Configured LAN URL: ' . ($lan ?: 'Not set') . "\n";
echo 'Resolved kiosk URL: ' . $kioskUrl . "\n";
echo 'Logo file: ' . ($logo ? ($checkFile($logo) ? 'present' : 'missing') : 'not configured') . "\n";
echo "Profile photos: {$photoPresent}/{$photoTotal} files present\n";
echo "QR images: {$qrPresent}/{$qrTotal} files present\n";
echo 'QR library: ' . (class_exists(Endroid\QrCode\Builder\Builder::class) ? 'available' : 'missing') . "\n";
echo 'Kiosk PHP endpoint: ' . (is_file(PUBLIC_PATH . '/kiosk.php') ? 'present' : 'missing') . "\n";
echo 'GraphTick manifest: ' . (is_file(PUBLIC_PATH . '/manifest.webmanifest') ? 'present' : 'missing') . "\n";
echo 'Offline service worker: ' . (is_file(PUBLIC_PATH . '/sw.js') ? 'present' : 'missing') . "\n";

$localAssets = ['assets/graphtick-logo.png', 'assets/vendor/bootstrap.min.css', 'assets/vendor/adminlte.min.css', 'assets/vendor/jquery.min.js', 'assets/vendor/html5-qrcode.min.js'];
$missingAssets = array_values(array_filter($localAssets, static fn(string $asset): bool => !is_file(PUBLIC_PATH . '/' . $asset)));
echo 'Local shell assets: ' . (count($localAssets) - count($missingAssets)) . '/' . count($localAssets) . " present\n";

if ($photoPresent !== $photoTotal || $qrPresent !== $qrTotal || ($logo !== '' && !$checkFile($logo)) || $missingAssets) exit(1);

