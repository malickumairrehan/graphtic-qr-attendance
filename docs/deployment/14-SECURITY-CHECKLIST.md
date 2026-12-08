# Security checklist

- Use HTTPS for hosted login, kiosk and API access.
- Use strong, unique administrator passwords and least-privilege database accounts.
- Keep `.env`, backups, private keys, logs, `.git` and development files outside public access.
- Point the document root to `public/` where possible.
- Keep installer/setup operations protected after initialization.
- Preserve CSRF, session, role and server-side authorization checks.
- Do not expose MySQL to the internet or put credentials in frontend code.
- Restrict kiosk exposure to the intended kiosk functions and use existing throttling/access-key controls.
- Back up database and uploaded files regularly; test restoration privately.
- Keep PHP, the web server, Composer dependencies and operating system patched.
- Review attendance and personal-data access, retention and hosting-provider controls.
