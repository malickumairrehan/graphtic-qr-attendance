# GraphTick Attendance Management System

GraphTick Attendance Management System is a PHP 8.2+ and MySQL/MariaDB web application with QR attendance, a public kiosk, reports, role-based administration and mobile-friendly browser access.

Start with the primary [macOS and iPad kiosk deployment guide](docs/DEPLOYMENT_GUIDE_MACOS_IPAD_KIOSK.md). The complete deployment set is in [docs/deployment](docs/deployment/). The older reference file [README.txt](README.txt) is retained for compatibility.

Useful checks:

- `php scripts/check_requirements.php` - runtime, extensions, dependencies and writable-directory check.
- `php scripts/diagnose_assets.php` - administrator/maintenance check for URLs, logo, photos, QR assets, kiosk and offline shell.

The application uses the existing PDO database architecture. No schema or attendance data changes are included in this deployment/documentation update. Do not upload `.env`, database backups, `.git`, logs or private keys into a public document root.

Private developer attribution is maintained outside the public document root at `private/developer/SEAKUMB_DIGITAL_DEVELOPER_NOTICE.md`; see `private/DEPLOYMENT-EXCLUSIONS.md` for deployment handling.

