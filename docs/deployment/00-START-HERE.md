# Start here

## What this application is

GraphTick Attendance Management System is a browser-based PHP application. The central PHP server and MySQL/MariaDB database remain the source of truth. Phones, tablets, Windows PCs and Macs use a browser; there is no native macOS application in this repository.

## Choose one deployment

1. **Windows/XAMPP local server** Ã¢â‚¬â€ best for one office or a school on one LAN. Install XAMPP, keep Apache and MySQL on the server computer, and let approved devices open the server's LAN URL.
2. **Online shared hosting** Ã¢â‚¬â€ best when authorised users need access from different locations. Use a domain or, preferably, a dedicated subdomain so an existing Seakumb Digital website is not overwritten.
3. **VPS/cloud server** Ã¢â‚¬â€ best when you control Linux web-server configuration, backups and updates.
4. **macOS browser or local server** Ã¢â‚¬â€ use Safari/Chrome against a hosted or LAN URL. A local Mac server is possible only when PHP extensions, database access and web-server routing are available.

## Before starting

Collect the database host, port, database name, username and password; the intended application URL; an administrator account; and a backup location. Never send database credentials in a URL or put them in browser JavaScript.

## Quick local path

On Windows, install XAMPP from [Apache Friends](https://www.apachefriends.org/), copy the project to `C:\xampp\htdocs\seakumb_qr_attendance`, start Apache and MySQL, then open `http://localhost/seakumb_qr_attendance/public/setup.php` or the existing login URL. Use the setup wizard only for a new/unconfigured installation. Do not reset an already populated database.

## Quick hosted path

Point a domain/subdomain document root to the repository's `public` directory where the provider permits it. Upload the runtime files listed in [the file inventory](DEPLOYMENT-FILE-INVENTORY.md), create a restricted database, configure `.env` outside the public directory, enable HTTPS, then run the preflight and test the login, kiosk, QR and reports.

## Success checklist

- PHP 8.2+ and required extensions are available.
- Composer dependencies are installed or the verified `vendor/` directory is uploaded.
- The application connects to the intended existing database.
- Login, profile photographs, QR cards, Time In/Time Out, reports and kiosk work.
- The kiosk URL uses the configured local endpoint or hosted HTTPS domain.
- HTTPS, backups and administrator credentials are ready before public use.

Continue with [system requirements](01-SYSTEM-REQUIREMENTS.md) and then the guide for your platform.

