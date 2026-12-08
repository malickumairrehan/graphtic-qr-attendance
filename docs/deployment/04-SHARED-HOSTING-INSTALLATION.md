# Shared hosting / cPanel installation

Provider features differ. These steps apply only where the provider supplies PHP 8.2+, PDO MySQL, required extensions, Composer or a way to upload verified dependencies, and HTTPS.

1. Back up the existing website and database. If `graphtick.com` already has a homepage, choose a dedicated subdomain such as `attendance.example.com` or a subdirectory; do not replace the homepage.
2. Create a MySQL/MariaDB database and a dedicated user in the hosting panel. Grant only the permissions required by this application.
3. Upload application source outside the public document root when possible. Set the domain/subdomain document root to the repository `public` directory.
4. Upload `vendor/` produced by a verified Composer install, or run `composer install --no-dev --optimize-autoloader` over SSH if supported.
5. Create `.env` outside the public root where possible and set the existing keys from `.env.example`. Never place database passwords in HTML or JavaScript.
6. Enable the provider's HTTPS certificate and configure the canonical HTTPS application URL.
7. Open `setup.php` only for an unconfigured installation. Do not run initialization against a populated database without a backup and schema review.
8. Run `php scripts/check_requirements.php` and `php scripts/diagnose_assets.php` through SSH, or use the provider's equivalent PHP task. Remove/disable diagnostic access if your policy requires it.

If the provider cannot set the document root to `public`, use its documented subdirectory routing carefully; preserve the existing public entry points and verify asset URLs. If PHP extensions or Composer dependencies are unavailable, choose another provider rather than weakening the requirements.
