# Seakumb Digital Smart Setup and Deployment Guide

## Supported modes

- **Local Wi-Fi / LAN:** the PHP server and kiosk devices share the same private network.
- **Online Hosting / Domain:** one HTTPS installation is reachable through a public domain or subdomain.
- **Hybrid:** the central hosted installation remains the source of truth while local kiosk browsers connect to its HTTPS URL.

The first-run wizard is `public/setup.php`. It uses the server-side `.env` presence as the installation boundary. It never uses browser storage as the authoritative installation state.

## Local LAN setup

1. Start Apache and MySQL/MariaDB on the server computer.
2. Open `http://localhost/seakumb_qr_attendance/public/` on that computer.
3. Select **Local Wi-Fi / LAN**.
4. Select **Detect Network Settings**. The detector reports the PHP server hostname, private IPv4 interfaces, gateway when the operating system exposes it, listening port, reachability, and recommended LAN URL(s).
5. Choose the appropriate interface when more than one is shown. The detector is read-only: it does not scan other devices, change Wi-Fi, reserve DHCP, open ports, or change a firewall.
6. Continue to the database configuration page and test the connection before installation.
7. Use the recommended LAN URL on authorized phones. Do not use `localhost` on a phone because it means the phone itself.

For a permanent kiosk server, create a DHCP reservation in the router or assign a documented static address. A DHCP address can change; the application does not silently change a live production endpoint.

## Online hosting and subdomains

Create the domain/subdomain, web hosting, HTTPS certificate, and MySQL/MariaDB database separately. The wizard can validate syntax, public DNS resolution, and a TCP/TLS connection, but it cannot change DNS, hosting control panels, certificates, or firewall settings.

Suggested test subdomain:

`https://graphtick.com`

For this domain, the administrator must:

1. Create the subdomain in the hosting control panel.
2. Point its DNS A/AAAA or CNAME record to the intended deployment.
3. Configure the document root to the application's `public` directory where supported.
4. Issue and activate an HTTPS certificate.
5. Create a dedicated MySQL/MariaDB database and restricted application user.
6. Select **Online Hosting / Domain** in the wizard and run the domain check.
7. Enter the actual database hostname; it may differ from the website hostname.
8. Test the database and required tables before initializing the installation.

A DNS pass does not prove that the website, PHP application, API, certificate, or database is working.

## Database and environment

The wizard uses the existing PDO architecture and writes the supported environment keys: `APP_URL`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS`. Passwords remain server-side and are not returned to browser JavaScript or APIs.

The database compatibility check is read-only. It checks the required tables (`roles`, `users`, `people`, `attendance`, `qr_codes`, and `settings`) before initialization. Existing data is not dropped, truncated, or overwritten. The existing schema and attendance uniqueness rules are preserved.

## Kiosk and mobile access

After installation, a Super Administrator or Developer opens **System Settings**. The deployment panel supports Local, Online, and Hybrid mode, test/production labeling, kiosk identifier, detected network interface, and last verified LAN URL. **Refresh Network Configuration** calls the protected `GET index.php?route=api/network/detect` endpoint and updates the kiosk URL preview. Save only a verified result. The protected **Website Domain & Database Configuration** form can test and apply a new application URL, database host, port, name, username, and password; it rejects incompatible databases and leaves the existing `.env` unchanged when validation fails.

The generated public kiosk uses the actual `public/kiosk.php` route. QR scans are sent to the existing `POST index.php?route=api/kiosk/scan` endpoint. Authorized attendance logs use `GET index.php?route=api/attendance/records`. Mobile devices never connect directly to MySQL.

Hosted camera access normally requires HTTPS. For a LAN kiosk, use the server's reachable LAN hostname/IP and ensure the browser trusts the certificate. Do not expose MySQL to the internet.

## Verification checklist

- [ ] DNS resolves to the intended public deployment.
- [ ] HTTPS certificate is valid for the configured hostname.
- [ ] Login page loads through the canonical URL.
- [ ] Database test succeeds and required tables are compatible.
- [ ] Super Administrator login works.
- [ ] Kiosk URL opens and camera permission is granted.
- [ ] QR Time In, Time Out, duplicate prevention, schedules, reports, and exports work.
- [ ] A second authorized device can retrieve the same attendance records.
- [ ] Backup creation and recovery procedures are documented.

## Rollback

Before changing a live endpoint or database, copy `.env` to protected backup storage and create a database backup. If validation fails, restore the previous `.env` and keep the previous working endpoint. Do not use the installer to reset an installed database.

