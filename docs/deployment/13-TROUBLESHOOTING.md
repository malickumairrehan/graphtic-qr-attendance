# Troubleshooting

- **Database access denied:** check DB host/port/name/user/password in protected `.env`; verify PDO MySQL and the hosting user privileges. Do not use root in production.
- **Composer/PHP version error:** use PHP 8.2+ and install the locked dependencies; do not edit the requirement to hide the mismatch.
- **404 or wrong assets:** point the domain root to `public/`, preserve the installation subdirectory, and confirm the configured application URL.
- **Images missing:** run `php scripts/diagnose_assets.php`, check existing upload paths and PHP/web-server permissions, and do not rename stored files.
- **QR missing:** confirm `vendor/autoload.php`, Endroid QR dependency, the profile/ID-card route and browser network response.
- **Kiosk redirects to an old IP:** refresh/validate the protected network settings and clear browser cache. Do not hardcode a new IP.
- **Camera unavailable:** use HTTPS or localhost, allow the browser camera permission for the exact host, then reload the kiosk.
- **Phone cannot connect:** use the server LAN address, not `localhost`; check Wi-Fi isolation, firewall and Apache/PHP listening address.
- **CSRF mismatch:** reload the page, use one current browser session, verify the same origin/scheme, and avoid mixing stale HTTP and HTTPS tabs.
- **Offline hosted kiosk:** a cached shell cannot reach a remote database. Restore connectivity before expecting a scan to be confirmed.
