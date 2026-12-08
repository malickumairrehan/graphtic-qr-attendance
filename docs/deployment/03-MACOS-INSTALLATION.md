# macOS compatibility and installation

The application is browser-based and does not require a native `.app` or `.dmg`. The recommended Mac setup is Safari or Chrome connecting to a hosted HTTPS URL or to a Windows/Linux LAN server.

## Browser use

Open the configured application URL in a supported current Safari or Chrome release. Permit camera access only on the kiosk page when scanning. Test login, forms, photos, QR cards, printing, exports and kiosk access. Do not claim support for an untested macOS release.

## Local Mac server (optional)

Install PHP 8.2+, required extensions, and MySQL/MariaDB using the official installers or [Homebrew](https://brew.sh/). The exact PHP extension availability depends on the selected package. In Terminal, from the project folder, run:

```sh
php -v
php scripts/check_requirements.php
php -S 127.0.0.1:8080 -t public
```

Expected result: the preflight passes and the development server listens on port 8080. This server is for development/testing; use Apache or Nginx for production. For LAN testing, bind only to an intentionally approved interface/port and configure the firewall deliberately; do not expose MySQL to the network.

The current network detector has platform-specific limitations outside Windows. On macOS, select and validate the LAN URL manually through the administrator settings when automatic detection cannot identify the interface.

## Mac kiosk

Open the configured kiosk URL in Safari/Chrome, enable camera permission for that site, and use full-screen mode if desired. Reopen the same URL after a browser failure. No invasive startup scripts or security bypasses are included.
