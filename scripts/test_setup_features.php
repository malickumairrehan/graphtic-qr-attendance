<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/Services/NetworkService.php';

use App\Services\NetworkService;

$network = NetworkService::detect();
$required = ['hostname', 'interfaces', 'gateway', 'server_port', 'recommended_urls', 'reachable'];
foreach ($required as $key) {
    if (!array_key_exists($key, $network)) throw new RuntimeException("Network detector field missing: {$key}");
}
$privateCheck = NetworkService::checkPublicUrl('http://127.0.0.1');
if (($privateCheck['valid'] ?? true) !== false) throw new RuntimeException('Private URL was accepted by public-domain validation.');
echo "Setup feature checks passed.\n";
echo 'Detected interfaces: ' . count($network['interfaces']) . "\n";
