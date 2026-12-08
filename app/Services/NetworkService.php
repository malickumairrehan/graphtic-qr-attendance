<?php
declare(strict_types=1);

namespace App\Services;

final class NetworkService
{
    public static function detect(): array
    {
        $hostname = gethostname() ?: 'unknown-host';
        $addresses = [];
        $serverAddress = trim((string) ($_SERVER['SERVER_ADDR'] ?? ''));
        if (self::isPrivateIpv4($serverAddress)) $addresses[$serverAddress] = 'Web server address';

        $resolved = gethostbynamel($hostname) ?: [];
        foreach ($resolved as $address) {
            if (self::isPrivateIpv4($address)) $addresses[$address] = 'Detected interface';
        }

        $gateway = null;
        $interfaces = [];
        if (PHP_OS_FAMILY === 'Windows' && function_exists('shell_exec')) {
            $output = @shell_exec('ipconfig /all 2>NUL');
            if (is_string($output)) {
                $currentInterface = null;
                foreach (preg_split('/\r\n|\n|\r/', $output) as $line) {
                    if (preg_match('/adapter\s+(.+):\s*$/i', trim($line), $match)) $currentInterface = trim($match[1]);
                    if (preg_match('/IPv4 Address[^:]*:\s*([0-9.]+)/i', $line, $match) && self::isPrivateIpv4($match[1])) {
                        $interfaces[$match[1]] = $currentInterface ?: 'Detected interface';
                        $addresses[$match[1]] = $currentInterface ?: 'Detected interface';
                    }
                    if (!$gateway && preg_match('/Default Gateway[^:]*:\s*([0-9.]+)/i', $line, $match) && self::isPrivateIpv4($match[1])) $gateway = $match[1];
                }
            }
        }

        if (!$interfaces) foreach ($addresses as $address => $label) $interfaces[$address] = $label;
        $port = (int) ($_SERVER['SERVER_PORT'] ?? (strtolower((string) ($_SERVER['REQUEST_SCHEME'] ?? '')) === 'https' ? 443 : 80));
        if ($port < 1 || $port > 65535) $port = 80;
        $scheme = strtolower((string) ($_SERVER['REQUEST_SCHEME'] ?? '')) === 'https' ? 'https' : 'http';
        $basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/.');
        $recommended = [];
        foreach (array_keys($interfaces) as $address) {
            $suffix = ($scheme === 'http' && $port === 80) || ($scheme === 'https' && $port === 443) ? '' : ':' . $port;
            $recommended[] = $scheme . '://' . $address . $suffix . ($basePath ? $basePath : '');
        }
        $reachable = false;
        $probeAddress = $serverAddress ?: (array_key_first($interfaces) ?: '');
        if ($probeAddress && $port) {
            $socket = @fsockopen($probeAddress, $port, $errno, $errstr, 1.5);
            $reachable = is_resource($socket);
            if (is_resource($socket)) fclose($socket);
        }
        return [
            'hostname' => $hostname,
            'interfaces' => array_map(static fn(string $address, string $label): array => ['address' => $address, 'label' => $label], array_keys($interfaces), array_values($interfaces)),
            'gateway' => $gateway,
            'server_address' => $serverAddress,
            'server_port' => $port,
            'scheme' => $scheme,
            'reachable' => $reachable,
            'recommended_urls' => $recommended,
            'checked_at' => date(DATE_ATOM),
            'limitations' => 'Browser clients cannot enumerate Wi-Fi adapters. This result describes the PHP web server and does not scan the local network.',
        ];
    }

    public static function checkPublicUrl(string $url): array
    {
        $parts = parse_url(trim($url));
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        $port = (int) ($parts['port'] ?? ($scheme === 'https' ? 443 : 80));
        if (!in_array($scheme, ['http', 'https'], true) || $host === '' || !empty($parts['user']) || !empty($parts['pass']) || !in_array($port, [80, 443], true)) {
            return ['valid' => false, 'message' => 'Enter an HTTP or HTTPS hostname using port 80 or 443 without credentials.'];
        }
        if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && !self::isPublicIpv4($host)) return ['valid' => false, 'message' => 'Public domain checks do not accept private, loopback, or reserved addresses.'];
        $addresses = gethostbynamel($host) ?: [];
        $publicAddresses = array_values(array_filter($addresses, static fn(string $address): bool => self::isPublicIpv4($address)));
        if (!$publicAddresses) return ['valid' => true, 'dns' => false, 'reachable' => false, 'tls' => false, 'message' => 'DNS did not resolve this public hostname to a public IPv4 address.'];
        $transport = $scheme === 'https' ? 'ssl' : 'tcp';
        $context = stream_context_create(['ssl' => ['peer_name' => $host, 'verify_peer' => false, 'verify_peer_name' => false, 'SNI_enabled' => true]]);
        $socket = @stream_socket_client($transport . '://' . $publicAddresses[0] . ':' . $port, $errno, $errstr, 3, STREAM_CLIENT_CONNECT, $context);
        $reachable = is_resource($socket);
        if ($reachable) fclose($socket);
        return ['valid' => true, 'dns' => true, 'resolved_addresses' => $publicAddresses, 'reachable' => $reachable, 'tls' => $scheme === 'https' ? $reachable : null, 'message' => $reachable ? 'DNS and network reachability check passed. Application health and database connectivity still require separate checks.' : 'DNS resolved, but the web server did not accept a connection on the expected port.'];
    }

    private static function isPrivateIpv4(string $address): bool
    {
        if (!filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) return false;
        $octets = array_map('intval', explode('.', $address));
        return $octets[0] === 10 || ($octets[0] === 172 && $octets[1] >= 16 && $octets[1] <= 31) || ($octets[0] === 192 && $octets[1] === 168);
    }

    private static function isPublicIpv4(string $address): bool
    {
        return filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }
}
