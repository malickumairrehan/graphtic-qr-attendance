# System requirements

These requirements come from `composer.json`, the installer checks and the current application code.

## Runtime

- PHP 8.2 or newer.
- PDO and PDO MySQL.
- GD, mbstring, ZIP, DOM/XML, JSON and Fileinfo.
- Composer dependencies: Endroid QR Code 6, Dompdf 3.1 and PhpSpreadsheet 4/5, plus their locked dependencies.
- MySQL 8.0+ or compatible MariaDB.
- Apache or Nginx configured to serve `public/`; PHP's built-in server is suitable for development only.
- A current Chrome, Edge, Firefox or Safari browser. Camera scanning requires a secure context: HTTPS, or localhost for local testing.

## Writable locations

The installer and diagnostics check the existing application storage/upload locations. Keep them writable by the PHP process but not broadly writable by the public web user. Do not make the entire repository writable.

## Official downloads

Install only what your chosen deployment does not already provide:

- [PHP](https://www.php.net/downloads.php)
- [Composer](https://getcomposer.org/download/)
- [XAMPP](https://www.apachefriends.org/)
- [MySQL](https://dev.mysql.com/downloads/) or [MariaDB](https://mariadb.org/download/)
- [Git](https://git-scm.com/downloads), optional
- [Homebrew](https://brew.sh/), optional for macOS

Expected result: `php -v` reports 8.2+ and `php scripts/check_requirements.php` reports all required checks ready. If a check fails, enable the named PHP extension in the active `php.ini`, restart Apache/PHP-FPM, and run the check again.
