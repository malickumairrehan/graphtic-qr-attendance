# GraphTick Attendance Management System ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â Website Installation Guide

## Important preservation note

This release rebrands the existing PHP application and adds local static caching. It does not change the MySQL/MariaDB schema, existing attendance data, person records, QR tokens, API contracts, authentication, permissions, or attendance rules.

## What is required

- PHP 8.2 or newer with PDO MySQL, GD, Mbstring, ZIP, DOM, and Fileinfo.
- MySQL 8/MariaDB compatible with the existing `database/schema.sql`.
- Composer dependencies installed from the supplied `composer.json` and `composer.lock`.
- Apache or another PHP-capable web server.
- HTTPS for production login, mobile access, and camera scanning.

## Local XAMPP installation

1. Start Apache and MySQL in XAMPP.
2. Place the project at `C:\xampp\htdocs\seakumb_qr_attendance`.
3. Install Composer dependencies in the project directory.
4. Open `http://localhost/seakumb_qr_attendance/public/setup.php`.
5. Select Local Wi-Fi / LAN, test the database connection, and complete the first administrator setup only for a new installation.
6. Sign in and open System Settings ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ Deployment & Network Configuration.
7. Refresh network configuration, verify the selected address, and save it.
8. Open the generated kiosk URL on a phone connected to the same LAN. Do not use `localhost` on the phone.

The current local kiosk URL is generated from the detected server address and installation path. Do not permanently copy a DHCP address into source code; use a DHCP reservation for a permanent kiosk server when possible.

## Deploying to graphtick.com

`https://graphtick.com` is the requested production URL, not proof that DNS, hosting, TLS, or the application is already configured. Do not overwrite an existing Seakumb Digital homepage or another application at that domain.

Recommended safe deployment options:

- Use a dedicated subdomain such as `attendance.graphtick.com`; or
- Use a dedicated subdirectory only when the hosting server routes that subdirectory to this application's `public` directory.

Coordinate with the hosting provider to:

1. Create the domain/subdomain and point it to the intended deployment.
2. Set the document root to the project's `public` directory when supported.
3. Create a dedicated MySQL/MariaDB database and restricted application user.
4. Upload the application and `vendor` directory, or install Composer dependencies through the provider's terminal.
5. Protect `.env` from public access and set restrictive file permissions.
6. Enable a valid TLS certificate.
7. Open the setup wizard and use the actual HTTPS application URL.
8. Select Online Hosting / Domain and test the database before saving.
9. In System Settings, set Online mode and confirm the generated kiosk URL.

The database hostname may differ from `graphtick.com`. Use the hostname supplied by the hosting control panel. Never put database credentials in a browser URL, JavaScript, QR payload, or kiosk configuration.

## GraphTick branding assets

The active Seakumb Digital mark is `public/assets/seakumb-mark.svg` and is used without distortion for the application logo and icon. Older Graphtick-named image files may remain in the repository for compatibility with previously cached deployments, but they are no longer referenced by the application.`r`n`r`n
The application uses `object-fit: contain`, intrinsic dimensions, maximum dimensions, and overflow-safe containers so the logo is not stretched or clipped in the sidebar, login page, kiosk, settings, or printable cards.

## Kiosk and mobile access

The kiosk remains `public/kiosk.php` and continues using the existing `POST index.php?route=api/kiosk/scan` processing. Authorized application records continue using the existing attendance API. Mobile devices must reach the configured server URL; they must not connect directly to MySQL.

Hosted camera access normally requires HTTPS. Local HTTP can work on a trusted LAN depending on the browser, but a phone must use the server's LAN address rather than `localhost`.

## Offline behavior and limitations

The application includes a versioned service worker, manifest, offline fallback, locally stored logo assets, local pinned Bootstrap/AdminLTE/jQuery/SweetAlert/Chart/QR-scanner assets, and an online/offline indicator.

The service worker caches only public shell assets. It does not cache login responses, authenticated pages, API responses, attendance records, reports, setup secrets, database settings, or private photographs. A hosted installation cannot read or write its remote database while the device has no network connection. The offline page is an availability message, not offline-confirmed attendance.

For genuine offline attendance queueing, the existing API would need an idempotent event contract and explicit server-side synchronization rules. No such contract was introduced in this rebrand, so the existing server-confirmed attendance behavior remains unchanged.

## Verification checklist

- [ ] Open the login page and confirm GraphTick branding and logo.
- [ ] Sign in with each authorized role and confirm permissions.
- [ ] Open a person profile and confirm the stored photo and QR image.
- [ ] Open QR Cards, print one card, and scan it through the existing kiosk.
- [ ] Confirm Time In, Time Out, duplicate prevention, schedules, and reports.
- [ ] Open the kiosk from a second LAN device or the configured hosted domain.
- [ ] Confirm the browser camera permission is granted over the deployment URL.
- [ ] Toggle network connectivity and confirm only the offline indicator/fallback appears; do not treat a queued page as saved attendance.
- [ ] Run `php scripts/diagnose_assets.php` from the project directory.
- [ ] Back up the database and application files before future upgrades.

## Backup and rollback

Before deployment, create an SQL backup through System Settings and copy the application files and protected `.env` to private backup storage. To roll back, restore the previous application files and `.env`, then restore the compatible SQL backup only through the existing administrator restore workflow. Never run a destructive schema reset as part of branding or deployment.

## Common problems

- **Blank page or missing dependency:** run the requirements check and install Composer dependencies.
- **Database access denied:** verify the provider's database hostname, database name, username, password, and permissions.
- **Images or QR codes missing:** verify the public document root, `public/uploads` permissions, and run `scripts/diagnose_assets.php`.
- **Wrong kiosk URL:** open System Settings, refresh network configuration, select the correct mode, verify the URL, and save it. Online mode must use the configured HTTPS domain.
- **Camera blocked:** use HTTPS for hosted deployments, grant camera permission, and avoid opening a hosted kiosk through a private or invalid certificate URL.
- **Offline page appears:** the browser cannot reach the application server. Reconnect to the local LAN or hosted service; server-side attendance cannot be confirmed offline.

## Manual provider tasks

DNS records, document roots, TLS certificates, firewall rules, database accounts, backups outside the public directory, and hosting control-panel access must be completed by the authorized hosting administrator. This project does not attempt to modify external DNS or overwrite the existing Seakumb Digital website.

