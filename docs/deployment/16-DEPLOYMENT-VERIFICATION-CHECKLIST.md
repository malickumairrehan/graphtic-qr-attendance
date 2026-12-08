# Deployment verification checklist

## Runtime and configuration

- [ ] PHP 8.2+ and all required extensions pass `scripts/check_requirements.php`.
- [ ] Composer dependencies are installed and `vendor/autoload.php` exists.
- [ ] `.env` is private and contains the intended database and application URL.
- [ ] The document root is `public/` or the provider's compatible subdirectory routing is verified.

## Application

- [ ] Login and every role's permissions work.
- [ ] Existing people, photographs, QR identifiers, schedules and records are present.
- [ ] Profile/ID card QR codes display, print and scan to the same person.
- [ ] Time In, Time Out, duplicate prevention, reports and exports work.
- [ ] Unauthorized API requests are rejected.

## Network and kiosk

- [ ] Local mode uses a validated LAN endpoint, not `localhost` on a phone or a stale IP.
- [ ] Hosted mode uses the configured HTTPS domain and correct installation path.
- [ ] Kiosk camera permission and a real scan were tested.
- [ ] Another authorized device can retrieve the new attendance record.
- [ ] Offline status is clear and no unsent scan is reported as saved.

## Operations

- [ ] Database and application backups can be located outside public access.
- [ ] Restore procedure and rollback owner are known.
- [ ] No live deployment, DNS, certificate or provider action is claimed until actually verified.
