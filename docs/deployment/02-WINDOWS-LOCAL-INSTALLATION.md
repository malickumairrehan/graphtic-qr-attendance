# Windows/XAMPP local installation

## Install and prepare

1. In a browser, download XAMPP from [Apache Friends](https://www.apachefriends.org/) and install Apache, PHP and MySQL.
2. In File Explorer, copy the repository to `C:\xampp\htdocs\seakumb_qr_attendance`. Do not replace an existing production folder without a backup.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open PowerShell in the project folder. This command checks PHP and extensions:

```powershell
php scripts/check_requirements.php
```

Expected result: all required checks are ready. If PHP is not found, select the XAMPP PHP executable or add `C:\xampp\php` to the Windows PATH, then reopen PowerShell.

## Dependencies and database

If `vendor/` is absent, install Composer from [getcomposer.org](https://getcomposer.org/download/) and run in PowerShell:

```powershell
composer install --no-dev --optimize-autoloader
```

Expected result: `vendor/autoload.php` exists. If Composer reports a PHP-version error, use PHP 8.2+; do not bypass the requirement by changing `composer.json`.

Create or select the intended database in phpMyAdmin. For a new empty database, use the existing installer/schema procedure. For an existing database, back it up first and do not import `database/schema.sql` over it.

## Configure and test

Copy `.env.example` to `.env` only when a configuration file is not already present. Set the existing DB values and the real application URL. Keep `.env` private. Then open:

`http://localhost/seakumb_qr_attendance/public/setup.php`

Complete setup only for a new/unconfigured installation. Existing installations should use the normal login route. Test login, people/photos, QR profile and ID card, kiosk, Time In, Time Out, exports and backup screens.

For LAN access, use the server computer's detected LAN URL, not `localhost` on the phone. Reserve the server address in the router for a permanent kiosk. Camera access from phones normally requires HTTPS; local HTTP is suitable for non-camera checks only.
