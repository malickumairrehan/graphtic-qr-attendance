# VPS/cloud installation

These are deployment instructions, not a claim that a VPS has been configured. Use a supported Linux distribution and a provider-managed firewall.

1. Install Apache or Nginx, PHP 8.2+ with PDO MySQL, GD, mbstring, ZIP, DOM/XML, JSON and Fileinfo, Composer, and MySQL/MariaDB client tools from the distribution's supported repositories.
2. Create a non-root application user and place the repository in a private application directory. Point the web-server document root to its `public` directory.
3. Create a local database and restricted database account. Bind MySQL to localhost/private network only; do not expose port 3306 publicly.
4. Run `composer install --no-dev --optimize-autoloader` as the application user. Set ownership and permissions so PHP can write only the existing required storage/upload directories.
5. Create a protected `.env` with the real HTTPS URL and database values. Do not commit it.
6. Configure the web server's PHP handler and HTTPS certificate. For Nginx, preserve query-string routes and pass PHP requests to PHP-FPM; for Apache, enable the existing public-directory routing supported by the host.
7. Run the preflight, asset diagnostic and manual workflow checks. Configure process restart/monitoring according to the chosen distribution.

Use [Certbot](https://certbot.eff.org/) only after DNS points to the VPS and the provider permits it. Do not invent an IP address or DNS record. Keep a provider snapshot plus independent database/application backups.
