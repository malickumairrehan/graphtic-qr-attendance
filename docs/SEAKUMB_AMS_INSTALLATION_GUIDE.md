# GraphTick Attendance Management System

## Installation and deployment guide

GraphTick Attendance Management System is a PHP/MySQL QR attendance application published by Seakumb Digital. Each customer installation uses its own application files, environment configuration, and database. The application supports local XAMPP/LAN deployment and customer-owned hosting.

## 1. System requirements

- PHP 8.2 or newer.
- MySQL/MariaDB compatible with PDO MySQL, InnoDB, `utf8mb4`, and JSON columns. MySQL 8.0+ or a compatible MariaDB release is recommended.
- PHP extensions: PDO, PDO MySQL, GD, Mbstring, ZIP, DOM, Fileinfo, and JSON.
- Composer dependencies installed from `composer.json`.
- Apache or another PHP-capable web server with URL rewriting/routing support as required by the host.
- A modern browser. Camera scanning requires HTTPS on hosted/non-localhost deployments.
- Writable `public/uploads`, `public/backups`, and `storage/logs` directories.

The current application does not require Node.js. Composer dependencies include QR generation, PDF generation, and spreadsheet export libraries.

## 2. First launch and setup wizard

Open the application root URL. If the server has no `.env` file, the server redirects to `public/setup.php` and displays:

- **Use Local Setup** for this computer or an office network server.
- **Configure My Hosting** for a customer domain and hosting database.

The `.env` file is the server-side configuration marker. Browser local storage is not used to decide whether the system is installed. If `.env` exists but the database is temporarily unavailable, the application shows a database connection error and does not restart setup.

Direct setup URL: `http://localhost/seakumb_qr_attendance/public/setup.php`.

## 3. Local XAMPP installation

1. Install XAMPP with Apache, MySQL, PHP, and required PHP extensions.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Place the project at:

   `C:\xampp\htdocs\seakumb_qr_attendance`

4. Confirm Composer dependencies exist in `vendor/`. If needed, run from PowerShell:

   `cd C:\xampp\htdocs\seakumb_qr_attendance`

   `composer install --no-dev --optimize-autoloader`

5. Open:

   `http://localhost/seakumb_qr_attendance/public/`

6. Choose **Use Local Setup**.
7. Enter the actual MySQL values. Common XAMPP examples are host `127.0.0.1`, port `3306`, user `root`, and an empty password, but credentials vary by installation.
8. Use an application URL reachable by the intended clients. For this installation the example is:

   `http://localhost/seakumb_qr_attendance/public`

9. Select **Test Connection**. This checks the server connection without creating or deleting records.
10. Enter the first Super Administrator name, username, email, and password, then select **Save Configuration & Install**.
11. The installer creates the database only when permitted, imports the existing `database/schema.sql` using `CREATE TABLE IF NOT EXISTS`, creates the first administrator when the database has no users, and writes the protected `.env` file.
12. Select **Open Login** and sign in.

The installer does not drop, truncate, reset, or overwrite existing tables. If an existing database already contains users, it does not create a second first administrator.

## 4. Customer-owned hosting

1. Create a domain or subdomain and enable HTTPS.
2. Create a MySQL/MariaDB database and a dedicated database user in the hosting control panel. Grant only the permissions required by the application.
3. Upload the project files securely. Where supported, configure the web-server document root to the project `public` directory. If the project is installed in a subdirectory, keep that subdirectory in the application URL.
4. Install Composer dependencies through SSH when available:

   `composer install --no-dev --optimize-autoloader`

   If SSH/Composer is unavailable, build `vendor/` on a compatible deployment machine and upload it according to the host's policy.
5. Open the hosted application URL and choose **Configure My Hosting**.
6. Enter the website URL and the database hostname, port, database name, username, and password supplied by the hosting control panel. The database hostname may differ from the website domain.
7. Select **Test Connection**, then save and install.
8. Create the first Super Administrator and sign in.

The installer writes `.env` above the `public` directory in the supplied project layout. If the hosting provider prevents safe configuration-file writes, create `.env` manually from `.env.example`, restrict its permissions, and do not place database credentials in browser code or query strings.

## 5. Website, API, and kiosk URLs

The current application uses the configured `APP_URL` and route query parameters. It does not require a separate browser-to-database connection or a second API host.

Examples for this installation:

- Login: `http://localhost/seakumb_qr_attendance/public/index.php?route=login`
- Setup wizard: `http://localhost/seakumb_qr_attendance/public/setup.php`
- Public kiosk: `http://localhost/seakumb_qr_attendance/public/kiosk.php`
- Protected attendance records API: `GET index.php?route=api/attendance/records`
- Authenticated QR scan API: `POST index.php?route=api/attendance/scan`
- Public kiosk scan API: `POST index.php?route=api/kiosk/scan`

The records endpoint requires an authenticated application session and applies the user's permitted filters and pagination. The authenticated scan endpoint requires the existing CSRF token and application session. The kiosk scan endpoint requires the kiosk session/optional access key and CSRF token; it does not expose database credentials.

`localhost` means the device on which the browser is running. A phone connecting to a computer on a LAN must use the computer's reachable LAN address, such as `https://192.168.100.159/...`, and the web server/firewall must allow the connection.

## 6. Website and kiosk settings

After login, a Super Administrator or Developer can open **System Settings**. The protected **Website & Connection Configuration** panel shows:

- Current application URL.
- Local or Hosted classification.
- HTTPS status.
- Existing attendance records API endpoint.

The **Website & Kiosk Configuration** panel provides:

- Kiosk enable/disable.
- Kiosk display title.
- Scanner location.
- Automatic camera start.
- Confirmation duration.
- Optional kiosk access key.
- Generated kiosk URL.
- Copy, open, and test kiosk controls.

The generated URL uses the configured application URL and the actual `public/kiosk.php` route. If an access key is configured, the complete URL includes the key. Keep that URL private.

On the attendance device, open the generated URL, grant camera permission, and test a QR card. Hosted camera access normally requires HTTPS; a browser may block camera access on ordinary HTTP or an untrusted certificate.

## 7. Mobile connectivity and synchronization

Authorized mobile browsers use the same authenticated PHP application and central MySQL database. A record scanned on Device A becomes available to Device B when Device B refreshes the protected Attendance Logs page. The page also polls the records endpoint periodically. Mobile clients never connect directly to MySQL.

For public QR kiosk use, the kiosk browser sends the QR token to `POST index.php?route=api/kiosk/scan`. The existing server-side attendance service validates the token, schedule, timezone, duplicate state, Time In/Time Out state, and permissions/rules before writing attendance.

## 8. Security checklist

- Use HTTPS for hosted deployments and mobile camera access.
- Use a strong, unique Super Administrator password.
- Use a dedicated database user instead of a broad production account where hosting permits.
- Keep `.env` outside the public document root and apply restrictive permissions.
- Keep `APP_DEBUG=false` in production.
- Do not put database credentials in URLs, JavaScript, kiosk pages, QR payloads, or mobile storage.
- Protect the installer after setup. The application does not automatically reset an installed system.
- Protect backup files from public downloads; move them outside the public directory or enforce server access rules.
- Restrict database and web-server firewall access to required networks.
- Protect attendance and personal data according to applicable organizational requirements.

## 9. Backup and recovery

System Settings provides Super Administrator-only SQL backup creation, download, and restore. The current application stores generated backups under `public/backups`; for production, copy backups to protected storage outside the public document root and restrict access.

Before restoring:

1. Take an independent backup of the current database.
2. Confirm the backup belongs to this application and a compatible schema version.
3. Use the protected System Settings restore action.
4. Confirm login, people, schedules, QR records, attendance logs, and reports after restoration.

Never use a destructive SQL reset as a troubleshooting step.

## 10. Troubleshooting

- **Database connection failure:** confirm MySQL/MariaDB is running, then verify host, port, database name, user, password, firewall, and hosting permissions.
- **Database hostname invalid:** the database host may not be the same as the website domain; obtain it from the hosting panel.
- **Missing PDO MySQL:** enable `pdo_mysql` in the active PHP configuration and restart Apache/PHP.
- **Composer error:** confirm PHP 8.2+ is active and run `composer install --no-dev --optimize-autoloader`.
- **Blank page or PHP error:** ensure production debug is disabled, inspect the server error log and `storage/logs`, and verify all required extensions.
- **404/routing problem:** confirm the URL includes the `/public` path when the document root is not already pointed at `public`.
- **Wrong application URL:** correct `APP_URL` in `.env`, then reload the application. Do not use `localhost` from a different mobile device.
- **Kiosk cannot connect:** open the generated URL from the same network, test the server firewall, and verify HTTPS/certificate trust.
- **Camera permission denied:** allow camera permission for the exact HTTPS origin, reload the page, and use a supported modern browser.
- **QR rejected:** verify the person is active, the QR has not been replaced, a schedule is assigned for the current day, and the scan is within the configured window.
- **Mobile device cannot reach server:** use the server's LAN/public hostname, not `localhost`; verify routing, firewall, HTTPS, and DNS.

## 11. Post-installation checklist

- [ ] Super Administrator login works.
- [ ] Administrator, Developer, and Staff/Operator permissions are correct.
- [ ] People, categories, departments, and schedules can be managed.
- [ ] QR generation and printing work.
- [ ] QR Time In works.
- [ ] QR Time Out works.
- [ ] Duplicate scans are rejected correctly.
- [ ] Kiosk URL opens on the attendance device.
- [ ] Camera permission and QR scanning work over the deployment URL.
- [ ] Attendance Logs refresh from the server on a second authorized device.
- [ ] Reports and CSV/PDF/XLSX exports work.
- [ ] Backup creation and protected restoration have been reviewed.

## 12. Deployment limitations

The hosting provider must permit PHP 8.2+, PDO MySQL, the required extensions, Composer dependencies or vendor deployment, safe `.env` storage, writable upload/log directories, and database connectivity from PHP. Shared hosting may block database creation, remote database access, custom ports, scheduled jobs, or public HTTPS certificates. In those cases create the database through the hosting panel and provide its exact hostname and credentials to the setup wizard.

Advanced offline synchronization, device registration, and ZKTeco integration are not part of this installation wizard and require separate, reviewed implementation work.


